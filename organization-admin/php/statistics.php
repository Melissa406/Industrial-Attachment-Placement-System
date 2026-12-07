<?php
session_start();

require_once __DIR__ . '/../../student/php/db.php';

if (!isset($_SESSION['institution_id'])) {
  header('location: ../html/login.html');
  exit();
}
$institution_id = $_SESSION['institution_id'];

try {
  $sql = " SELECT
            COUNT(*) AS total_applications,
            COUNT(*) FILTER(WHERE oa.application_status = 'pending') AS pending_applications,
            COUNT(*) FILTER(WHERE oa.application_status = 'approved') AS approved_applications,
            COUNT(*) FILTER(WHERE oa.application_status = 'rejected') AS rejected_applications
          FROM organization_application oa
          INNER JOIN application_rounds ar
          ON oa.round_id = ar.round_id
          WHERE oa.institution_id = :institution_id
          AND ar.round_id = (
            SELECT MAX(ar2.round_id)
            FROM application_rounds ar2
            WHERE ar2.registration_number = ar.registration_number
          )";

  $statement = $pdo->prepare($sql);

  $statement->execute([
    ':institution_id' => $institution_id
  ]);

  $statistics = $statement->fetch(PDO::FETCH_ASSOC);


  $capacitySql = "SELECT 
                    maximum_capacity,
                    occupied_capacity,
                    (maximum_capacity - occupied_capacity) AS available_capacity
                  FROM institutions
                  WHERE institution_id = :institution_id";
  $capacityStatement = $pdo->prepare($capacitySql);

  $capacityStatement->execute([
    ':institution_id' => $institution_id
  ]);

  $capacity = $capacityStatement->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  error_log('Database Error: ' . $e->getMessage());
  die('Unable to retrieve dashboard statistics');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Statistics</title>
  <link rel="stylesheet" href="../../styles/project.css" type="text/css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>
  <div class="home-welcome" id="welcome-message">
    <h2>Welcome Back, Admin</h2>
    <p>Manage student applications and monitor your organization's placement activities.</p>
  </div>

  <section class="statistics-section">

    <div class="section-heading">
      <div>
        <h2>Dashboard Overview</h2>
        <p>Summary of your attachment applications</p>
      </div>
    </div>


    <div class="statistics-container">

      <div class="stat-card total">

        <div class="stat-top">
          <div class="stat-icon">
            <i class="fa-solid fa-users"></i>
          </div>

          <span class="stat-label">Applications</span>
        </div>

        <div class="stat-info">
          <h3>Total Applications</h3>

          <p>
            <?= $statistics['total_applications'] ?? 0 ?>
          </p>
        </div>

      </div>


      <div class="stat-card pending">

        <div class="stat-top">
          <div class="stat-icon">
            <i class="fa-solid fa-clock"></i>
          </div>

          <span class="stat-label">Awaiting Review</span>
        </div>

        <div class="stat-info">
          <h3>Pending Applications</h3>

          <p>
            <?= $statistics['pending_applications'] ?? 0 ?>
          </p>
        </div>

      </div>


      <div class="stat-card approved">

        <div class="stat-top">
          <div class="stat-icon">
            <i class="fa-solid fa-circle-check"></i>
          </div>

          <span class="stat-label">Successful</span>
        </div>

        <div class="stat-info">
          <h3>Approved Applications</h3>

          <p>
            <?= $statistics['approved_applications'] ?? 0 ?>
          </p>
        </div>

      </div>


      <div class="stat-card rejected">

        <div class="stat-top">
          <div class="stat-icon">
            <i class="fa-solid fa-circle-xmark"></i>
          </div>

          <span class="stat-label">Declined</span>
        </div>

        <div class="stat-info">
          <h3>Rejected Applications</h3>

          <p>
            <?= $statistics['rejected_applications'] ?? 0 ?>
          </p>
        </div>

      </div>


      <div class="stat-card capacity">

        <div class="stat-top">
          <div class="stat-icon">
            <i class="fa-solid fa-building-circle-check"></i>
          </div>

          <span class="stat-label">Available Slots</span>
        </div>

        <div class="stat-info">
          <h3>Available Positions</h3>

          <p>
            <?= $capacity['available_capacity'] ?? 0 ?>
          </p>
        </div>

      </div>

    </div>

  </section>
</body>

</html>
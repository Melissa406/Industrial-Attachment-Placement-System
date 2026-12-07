<?php
require_once 'applications.php';

if (!isset($_SESSION['username']) || empty($_SESSION['username']) || !isset($_SESSION['first_name']) || !isset($_SESSION['surname'])) {
  header('location: ../html/login.html');
  exit();
}

$firstName = $_SESSION['first_name'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Overview</title>
  <link rel="stylesheet" href="../../styles/analytics.css" type="text/css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>
  <main class="dashboard-overview">

    <div class="overview-heading">
      <div>
        <h2>Welcome Back,
          <?php echo htmlspecialchars($firstName); ?>
        </h2>

        <p>Monitor and manage students, applications and organizations</p>
      </div>
    </div>

    <div class="cards">

      <div class="card company-card">

        <div class="card-top">
          <div class="card-icon">🏢</div>
          <span class="card-label">Companies</span>
        </div>

        <h3>Total Registered Companies</h3>
        <p>
          <?php echo $TotalCompanies ?? 0; ?>
        </p>
      </div>

      <div class="card application-card">

        <div class="card-top">
          <div class="card-icon">📄</div>
          <span class="card-label">Applications</span>
        </div>

        <h3>Total Attachment Applications</h3>
        <p>
          <?php echo $TotalApplications ?? 0; ?>
        </p>
      </div>

      <div class="card student-card">

        <div class="card-top">
          <div class="card-icon">👥</div>
          <span class="card-label">Students</span>
        </div>

        <h3>Total students</h3>
        <p>
          <?php echo $TotalStudents ?? 0 ?>
        </p>
      </div>

      <div class="card approved-card">

        <div class="card-top">
          <div class="card-icon">✅</div>
          <span class="card-label">Approved</span>
        </div>

        <h3>Total Approved Applications</h3>
        <p>
          <?php echo $ApprovedApplications ?? 0 ?>
        </p>
      </div>

      <div class="card pending-card">

        <div class="card-top">
          <div class="card-icon">⏳</div>
          <span class="card-label">Pending</span>
        </div>

        <h3>Total Pending Applications</h3>
        <p>
          <?php echo $PendingApplications ?? 0 ?>
        </p>
      </div>

      <div class="card capacity-card">

        <div class="card-top">
          <div class="card-icon">📊</div>
          <span class="card-label">Capacity</span>
        </div>

        <h3>Available Capacity</h3>
        <p>
          <?php echo $TotalCapacity ?? 0; ?>
        </p>
      </div>

    </div>
  </main>

</body>

</html>
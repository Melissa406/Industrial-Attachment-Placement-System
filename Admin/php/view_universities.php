<?php
session_start();

if (!isset($_SESSION['username'])) {
  header("Location: ../html/login.html");
  exit();
}

require_once __DIR__ . '/../../student/php/db.php';

try {

  $sql = "SELECT
                u.university_id,
                u.university_name,

                COUNT(DISTINCT a.registration_number) AS total_students,

                COUNT(a.registration_number) AS total_applications,

                COUNT(a.registration_number) FILTER (
                    WHERE LOWER(TRIM(a.application_status)) = 'approved'
                ) AS approved_applications,

                COUNT(a.registration_number) FILTER (
                    WHERE LOWER(TRIM(a.application_status)) = 'pending'
                ) AS pending_applications

            FROM universities u

            LEFT JOIN applications a
                ON a.institution_name = u.university_name

            GROUP BY
                u.university_id,
                u.university_name

            ORDER BY u.university_name ASC";

  $statement = $pdo->prepare($sql);
  $statement->execute();

  $universities = $statement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {

  error_log("University retrieval error: " . $e->getMessage());

  $error = "Unable to retrieve university records.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Universities</title>
  <link rel="stylesheet" href="../../styles/university.css" type="text/css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <div class="container">

    <h2 class="university-heading">Registered Universities</h2>

    <input
      type="text"
      id="universitySearch"
      class="search-box"
      placeholder="Search university...">

    <?php if (isset($error)): ?>

      <p class="error-message">
        <?= htmlspecialchars($error) ?>
      </p>

    <?php else: ?>

      <div class="table-container">

        <table id="universityTable">

          <thead>
            <tr>
              <th>University ID</th>
              <th>University Name</th>
              <th>Total Students</th>
              <th>Total Applications</th>
              <th>Approved</th>
              <th>Pending</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody>

            <?php if (!empty($universities)): ?>

              <?php foreach ($universities as $university): ?>

                <tr>

                  <td>
                    <?= htmlspecialchars($university['university_id']) ?>
                  </td>

                  <td>
                    <?= htmlspecialchars($university['university_name']) ?>
                  </td>

                  <td>
                    <?= htmlspecialchars($university['total_students']) ?>
                  </td>

                  <td>
                    <?= htmlspecialchars($university['total_applications']) ?>
                  </td>

                  <td>
                    <?= htmlspecialchars($university['approved_applications']) ?>
                  </td>

                  <td>
                    <?= htmlspecialchars($university['pending_applications']) ?>
                  </td>

                  <td>
                    <a
                      href="students.php?university_id=<?= urlencode($university['university_id']) ?>"
                      class="view-btn">
                      View Students
                    </a>
                  </td>

                </tr>

              <?php endforeach; ?>

            <?php else: ?>

              <tr>
                <td colspan="7" class="empty-message">
                  No universities have been registered yet.
                </td>
              </tr>

            <?php endif; ?>

          </tbody>

        </table>

      </div>

    <?php endif; ?>

  </div>

  <script type="module" src="../../scripts/students.js"></script>

</body>

</html>
<?php
session_start();

require_once __DIR__ . '/../../student/php/db.php';

if (!isset($_SESSION['institution_id'])) {
  header('Location: ../html/login.html');
  exit();
}

$institution_id = $_SESSION['institution_id'];

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? 'all';

$allowedStatuses = ['all', 'pending', 'approved', 'rejected'];

if (!in_array($status, $allowedStatuses, true)) {
  $status = 'all';
}

try {
  $sql = 'SELECT
             a.registration_number,
             a.first_name,
             a.middle_name,
             a.surname,
             a.email, 
             a.phone, 
             a.institution_name,
             a.course_name,
             a.year_of_study,
             o.application_status,
             o.round_id
          FROM applications a
          INNER JOIN organization_application o
          ON a.registration_number = o.registration_number
          WHERE o.institution_id = :institution_id
          AND o.round_id = (
            SELECT MAX(ar.round_id)
            FROM application_rounds ar
            WHERE ar.registration_number = a.registration_number
          )';

  $parameters = [
    ':institution_id' => $institution_id
  ];

  if ($search !== '') {
    $sql .= '
         AND(
           a.registration_number ILIKE :search1
           OR a.first_name ILIKE :search2
           OR a.middle_name ILIKE :search3
           OR a.surname ILIKE :search4
           OR a.email ILIKE :search5
         )';

    $searchValues = '%' . $search . '%';

    $parameters[':search1'] = $searchValues;
    $parameters[':search2'] = $searchValues;
    $parameters[':search3'] = $searchValues;
    $parameters[':search4'] = $searchValues;
    $parameters[':search5'] = $searchValues;
  }

  if ($status != 'all') {
    $sql .= '
         AND o.application_status = :status
       ';

    $parameters[':status'] = $status;
  }

  $sql .= ' ORDER BY a.registration_number DESC';

  $statement = $pdo->prepare($sql);

  $statement->execute($parameters);

  $applications = $statement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  error_log('Database error: ' . $e->getMessage());

  $error = "Unable to retrieve student applications.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Applications</title>
  <link rel="stylesheet" href="../../styles/organization.css" type="text/css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <div class="applications-container">

    <div class="page-header">
      <div>
        <h1>Manage Applications</h1>
        <p>Review and manage student attachment applications.</p>
      </div>
    </div>

    <form method="GET" class="filter-container">

      <div class="search-box">
        <input
          type="text"
          name="search"
          placeholder="Search by name, registration number or email..."
          value="<?= htmlspecialchars($search) ?>">
      </div>

      <div class="filter-box">

        <select name="status">

          <?php foreach ($allowedStatuses as $option): ?>

            <option
              value="<?= htmlspecialchars($option) ?>"
              <?= $status === $option ? 'selected' : '' ?>>
              <?= htmlspecialchars($option) ?>
            </option>

          <?php endforeach; ?>

        </select>

      </div>

      <button type="submit" class="search-btn">
        Search
      </button>

      <a href="manage_applications.php" class="clear-btn">
        Clear
      </a>

    </form>

    <div class="table-container">

      <table>

        <thead>
          <tr>
            <th>Registration No.</th>
            <th>Student Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>University
            <th>Course</th>
            <th>Year of Study</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>

          <?php if (isset($error)): ?>

            <tr>
              <td colspan="8" class="empty-message">
                <?= htmlspecialchars($error) ?>
              </td>
            </tr>

          <?php elseif (empty($applications)): ?>

            <tr>
              <td colspan="8" class="empty-message">
                No applications found.
              </td>
            </tr>

          <?php else: ?>

            <?php foreach ($applications as $application): ?>

              <?php
              $studentName = trim(
                $application['first_name'] . ' ' .
                  ($application['middle_name'] ?? '') . ' ' .
                  $application['surname']
              );

              $applicationStatus = $application['application_status'];
              $statusClass = strtolower($applicationStatus);
              ?>

              <tr>

                <td>
                  <?= htmlspecialchars($application['registration_number']) ?>
                </td>

                <td>
                  <?= htmlspecialchars($studentName) ?>
                </td>

                <td>
                  <?= htmlspecialchars($application['email']) ?>
                </td>

                <td>
                  <?= htmlspecialchars($application['phone']) ?>
                </td>

                <td>
                  <?= htmlspecialchars($application['institution_name']) ?>
                </td>

                <td>
                  <?= htmlspecialchars($application['course_name']) ?>
                </td>

                <td>
                  <?= htmlspecialchars($application['year_of_study']) ?>
                </td>

                <td>
                  <span class="status <?= htmlspecialchars($statusClass) ?>">
                    <?= htmlspecialchars($applicationStatus) ?>
                  </span>
                </td>

                <td>
                  <a href="view_applications.php?registration_number=<?= urlencode($application['registration_number']); ?>" class="view-button">
                    View
                  </a>
                </td>

              </tr>

            <?php endforeach; ?>

          <?php endif; ?>

        </tbody>

      </table>

    </div>

    <div class="results-count">
      Showing <?= count($applications ?? []) ?> application(s)
    </div>

  </div>

</body>

</html>
<?php
session_start();

if (!isset($_SESSION['username'])) {
  header('location: ../html/login.html');
  exit();
}

require_once __DIR__ . '/../../student/php/db.php';

$search = trim($_GET['search'] ?? '');
$university = $_GET['university'] ?? '';
$organization = $_GET['organization'] ?? '';
$appStatus = $_GET['status'] ?? '';


$sql = "
    SELECT
        a.registration_number,
        a.first_name,
        a.surname,
        a.email,
        a.phone,
        a.institution_name,
        STRING_AGG(DISTINCT i.name, ', ') AS organization_name,
        a.course_name,
        a.year_of_study,
        a.submitted_at,
        STRING_AGG(DISTINCT o.application_status, ', ') AS application_status
    FROM applications a
    INNER JOIN organization_application o
    ON a.registration_number = o.registration_number
    INNER JOIN institutions i
        ON o.institution_id = i.institution_id
    WHERE(
            a.registration_number ILIKE ?
            OR a.first_name ILIKE ?
            OR a.middle_name ILIKE ?
            OR a.surname ILIKE ?
        )
";

$params = [
  "%$search%",
  "%$search%",
  "%$search%",
  "%$search%"
];

if ($university !== '') {
  $sql .= " AND a.institution_name = :university";
  $params[] = $university;
}

if ($organization !== '') {
  $sql .= " AND EXISTS (
              SELECT 1
              FROM organization_application org_filter
              WHERE org_filter.registration_number = a.registration_number
              AND org_filter.institution_id = ?
        )";

  $params[] = $organization;
}

if ($appStatus !== '') {
  $sql .= " AND Exists(SELECT 1
              FROM organization_application status_filter
              WHERE status_filter.registration_number = a.registration_number
              AND status_filter.application_status = ?)";
  $params[] = $appStatus;
}

$sql .= "GROUP BY
            a.registration_number,
            a.first_name,
            a.surname,
            a.email,
            a.phone,
            a.institution_name,
            a.course_name,
            a.year_of_study,
            a.submitted_at";

$sql .= " ORDER BY a.submitted_at DESC";

$statement = $pdo->prepare($sql);
$statement->execute($params);

$applications = $statement->fetchAll(PDO::FETCH_ASSOC);

$universityQuery = "
    SELECT DISTINCT institution_name
    FROM applications
    ORDER BY institution_name
";
$universities = $pdo->query($universityQuery)->fetchAll(PDO::FETCH_COLUMN);

$organizationQuery = "
    SELECT institution_id, name
    FROM institutions
    ORDER BY name
";
$organizations = $pdo->query($organizationQuery)->fetchAll(PDO::FETCH_ASSOC);

$studentNumber = 1;

$totalApplications = count($applications);

$pendingApplications = 0;
$approvedApplications = 0;
$rejectedApplications = 0;

foreach ($applications as $application) {
  $status = strtolower(trim($application['application_status']));

  if ($status === 'pending') {
    $pendingApplications++;
  } elseif ($status === 'approved') {
    $approvedApplications++;
  } elseif ($status === 'rejected') {
    $rejectedApplications++;
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Management</title>
  <link rel="stylesheet" href="../../styles/application.css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <div class="application-container">

    <h2>Application Management</h2>

    <p>Monitor student attachment applications and their current status.</p>

    <div class="application-stats">

      <div class="stat-card">
        <h3>Total Applications</h3>
        <p><?= $totalApplications ?></p>
      </div>

      <div class="stat-card">
        <h3>Pending Applications</h3>
        <p><?= $pendingApplications ?></p>
      </div>

      <div class="stat-card">
        <h3>Approved Applications</h3>
        <p><?= $approvedApplications ?></p>
      </div>

      <div class="stat-card">
        <h3>Rejected Applications</h3>
        <p><?= $rejectedApplications ?></p>
      </div>

    </div>

    <form method="GET" class="application-filters">

      <input
        type="text"
        name="search"
        placeholder="Search registration number or student name"
        value="<?= htmlspecialchars($search) ?>">

      <select name="university">
        <option value="">All Universities</option>

        <?php foreach ($universities as $uni): ?>
          <option value="<?= htmlspecialchars($uni) ?>"
            <?= $university === $uni ? 'selected' : '' ?>>
            <?= htmlspecialchars($uni) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <select name="organization">
        <option value="">All Organizations</option>

        <?php foreach ($organizations as $org): ?>
          <option value="<?= htmlspecialchars($org['institution_id']) ?>"
            <?= $organization === $org['institution_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($org['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <select name="status">
        <option value="">All Statuses</option>
        <option value="pending" <?= $appStatus === 'pending' ? 'selected' : '' ?>>Pending</option>
        <option value="approved" <?= $appStatus === 'approved' ? 'selected' : '' ?>>Approved</option>
        <option value="rejected" <?= $appStatus === 'rejected' ? 'selected' : '' ?>>Rejected</option>
      </select>

      <button type="submit">Apply Filters</button>

      <a href="application_management.php">Clear Filters</a>

    </form>


    <div class="application-table-container">

      <table>
        <thead>
          <tr>
            <th>Rank</th>
            <th>Registration Number</th>
            <th>Student Name</th>
            <th>University</th>
            <th>Organizations</th>
            <th>Course</th>
            <th>Year of Study</th>
            <th>Date Submitted</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>

          <?php if (count($applications) > 0): ?>

            <?php foreach ($applications as $application): ?>

              <tr>
                <td>
                  <?= $studentNumber++ ?></td>
                <td>
                  <?= htmlspecialchars($application['registration_number']) ?>
                </td>

                <td>
                  <?= htmlspecialchars(
                    $application['first_name'] . ' '  .
                      $application['surname']
                  ) ?>
                </td>

                <td>
                  <?= htmlspecialchars($application['institution_name']) ?>
                </td>

                <td>
                  <?= htmlspecialchars($application['organization_name']) ?>
                </td>

                <td>
                  <?= htmlspecialchars($application['course_name'] ?? '') ?>
                </td>

                <td>
                  <?= htmlspecialchars($application['year_of_study']) ?>
                </td>

                <td>
                  <?= htmlspecialchars(
                    date('d M Y', strtotime($application['submitted_at']))
                  ) ?>
                </td>

                <td>
                  <?= htmlspecialchars($application['application_status']) ?>
                </td>

                <td>
                  <a href="application_details.php?registration_number=<?= urlencode($application['registration_number']) ?>"
                    class="view-details">
                    View
                  </a>
                </td>
              </tr>

            <?php endforeach; ?>

          <?php else: ?>

            <tr>
              <td colspan="8">No applications have been submitted yet.</td>
            </tr>

          <?php endif; ?>

        </tbody>
      </table>

    </div>

  </div>

</body>

</html>
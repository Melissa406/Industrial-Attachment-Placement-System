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

$allowedStatuses = ['all', 'approved', 'rejected'];

if (!in_array($status, $allowedStatuses, true)) {
  $status = 'all';
}

$error = '';
$decisions = [];

try {

  $sql = "SELECT
                a.registration_number,
                a.first_name,
                a.middle_name,
                a.surname,
                a.email,
                a.course_name,
                a.department,
                o.application_status,
                o.reviewed_at,
                o.decision_reason
            FROM applications a
            INNER JOIN organization_application o
            ON a.registration_number = o.registration_number
            WHERE o.institution_id = :institution_id
            AND LOWER(o.application_status)
                IN ('approved', 'rejected')";

  $parameters = [
    ':institution_id' => $institution_id
  ];

  if ($search !== '') {

    $sql .= "
            AND (
                a.registration_number ILIKE :search1
                OR a.first_name ILIKE :search2
                OR a.surname ILIKE :search3
                OR a.email ILIKE :search4
                OR a.course_name ILIKE :search5
            )";

    $searchValue = '%' . $search . '%';
    $parameters[':search1'] = $searchValue;
    $parameters[':search2'] = $searchValue;
    $parameters[':search3'] = $searchValue;
    $parameters[':search4'] = $searchValue;
    $parameters[':search5'] = $searchValue;
  }

  if ($status !== 'all') {

    $sql .= "
            AND LOWER(o.application_status) = :status";

    $parameters[':status'] = $status;
  }

  $sql .= "
        ORDER BY o.reviewed_at DESC NULLS LAST";

  $statement = $pdo->prepare($sql);

  $statement->execute($parameters);

  $decisions = $statement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {

  error_log('Decision history error: ' . $e->getMessage());

  $error = "Unable to retrieve application decision history.";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Decision History</title>
  <link rel="stylesheet" href="../../styles/project.css">
  <link rel="stylesheet" href="../../styles/wefonts/fontawesome-free-7.3.1-web/fontawesome-free-7.3.1-web/css/all.min.css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <main class="decision-history-container">

    <div class="decision-header">

      <div>
        <h2>Application Decision History</h2>

        <p>
          Review previously approved and rejected
          student applications.
        </p>
      </div>

    </div>

    <form method="GET" class="decision-filters">

      <input
        type="search"
        name="search"
        placeholder="Search by student name, registration number..."
        value="<?= htmlspecialchars($search) ?>">

      <select name="status">

        <option value="all"
          <?= $status === 'all' ? 'selected' : '' ?>>
          All Decisions
        </option>

        <option value="approved"
          <?= $status === 'approved' ? 'selected' : '' ?>>
          Approved
        </option>

        <option value="rejected"
          <?= $status === 'rejected' ? 'selected' : '' ?>>
          Rejected
        </option>

      </select>

      <button type="submit">
        Search
      </button>

      <a href="application_decision_history.php"
        class="clear-filter">
        Clear
      </a>

    </form>

    <?php if ($error): ?>

      <div class="history-error">
        <?= htmlspecialchars($error) ?>
      </div>

    <?php endif; ?>

    <div class="history-table-container">

      <table class="history-table">

        <thead>

          <tr>
            <th>Registration No.</th>
            <th>Student Name</th>
            <th>Course</th>
            <th>Department</th>
            <th>Decision</th>
            <th>Decision Date</th>
            <th>Reason</th>
          </tr>

        </thead>

        <tbody>

          <?php if (!empty($decisions)): ?>

            <?php foreach ($decisions as $decision): ?>

              <tr>

                <td>
                  <?= htmlspecialchars(
                    $decision['registration_number']
                  ) ?>
                </td>

                <td>
                  <?= htmlspecialchars(
                    trim(
                      $decision['first_name'] . ' ' .
                        $decision['middle_name'] . ' ' .
                        $decision['surname']
                    )
                  ) ?>
                </td>

                <td>
                  <?= htmlspecialchars(
                    $decision['course_name']
                  ) ?>
                </td>

                <td>
                  <?= htmlspecialchars(
                    $decision['department']
                  ) ?>
                </td>

                <td>

                  <span class="decision-status
                                        <?= strtolower($decision['application_status']) ?>">

                    <?= htmlspecialchars(
                      ucfirst($decision['application_status'])
                    ) ?>

                  </span>

                </td>

                <td>
                  <?= $decision['reviewed_at']
                    ? htmlspecialchars(
                      date(
                        'd M Y, h:i A',
                        strtotime($decision['reviewed_at'])
                      )
                    )
                    : 'Not recorded' ?>
                </td>

                <td>
                  <?= htmlspecialchars(
                    $decision['decision_reason'] ?: 'N/A'
                  ) ?>
                </td>

              </tr>

            <?php endforeach; ?>

          <?php else: ?>

            <tr>

              <td colspan="7" class="empty-history">

                No application decisions found.

              </td>

            </tr>

          <?php endif; ?>

        </tbody>

      </table>

    </div>


    <div class="history-footer">

      Showing <?= count($decisions) ?> application decisions

    </div>

  </main>

</body>

</html>
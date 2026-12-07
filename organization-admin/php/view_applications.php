<?php
session_start();

require_once __DIR__ . '/../../student/php/db.php';

if (!isset($_SESSION['institution_id'])) {
  header('Location: ../html/login.html');
  exit();
}

$institution_id = $_SESSION['institution_id'];
$registrationNumber = $_GET['registration_number'];

if (empty($registrationNumber)) {
  die("Invalid application reference.");
}

$roundSql = "SELECT MAX(round_id)
            FROM organization_application
            WHERE registration_number = :registration_number
            AND institution_id = :institution_id
";

$roundStatement = $pdo->prepare($roundSql);

$roundStatement->execute([
  ':registration_number' => $registrationNumber,
  ':institution_id' => $institution_id
]);

$latestRoundId = $roundStatement->fetchColumn();

if (!$latestRoundId) {
  die("Application round not found.");
}

if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$success = '';

if (isset($_SESSION['flash_message'])) {
  $success = $_SESSION['flash_message'];
  unset($_SESSION['flash_message']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $submittedToken = $_POST['csrf_token'] ?? '';

  if (!hash_equals($_SESSION['csrf_token'], $submittedToken)) {
    $error = "Invalid request. Please try again.";
  } else {

    $action = $_POST['action'] ?? '';
    $reason = trim($_POST['decision_reason'] ?? '');

    if (!in_array($action, ['approve', 'reject'], true)) {
      $error = "Invalid application decision.";
    } elseif ($action === 'reject' && $reason === '') {
      $error = "Please provide a reason for rejecting the application.";
    } else {

      $newStatus = ($action === 'approve') ? 'approved' : 'rejected';

      try {
        $updateSql = "UPDATE organization_application
                      SET application_status = :new_status,
                             reviewed_at = CURRENT_TIMESTAMP,
                              decision_reason = :decision_reason
                      WHERE registration_number = :registration_number
                      AND institution_id = :institution_id
                      AND round_id = :round_id
                      AND LOWER(application_status) = 'pending'";

        $updateStatement = $pdo->prepare($updateSql);

        $updateStatement->execute([
          ':new_status' => $newStatus,
          ':decision_reason' => ($action === 'reject') ? $reason : null,
          ':registration_number' => $registrationNumber,
          ':institution_id' => $institution_id,
          ':round_id' => $latestRoundId
        ]);

        if ($updateStatement->rowCount() > 0) {

          $_SESSION['flash_message'] =
            "Application successfully " . strtolower($newStatus) . ".";

          header(
            'Location: view_applications.php?registration_number=' .
              urlencode($registrationNumber)
          );
          exit();
        } else {
          $error = "This application could not be updated. It may already have been reviewed or may not belong to your organization.";
        }
      } catch (PDOException $e) {
        error_log('Application decision error: ' . $e->getMessage());
        $error = "Unable to process the application decision.";
      }
    }
  }
}


try {
  $sql = 'SELECT a.*, 
                 s.skill_name,
                 o.application_status,
                 o.reviewed_at,
                 o.decision_reason,
                 o.round_id
          FROM applications a
          LEFT JOIN applicant_skills s
          ON a.registration_number = s.registration_number
          INNER JOIN organization_application o
          ON a.registration_number = o.registration_number
          WHERE a.registration_number = :registration_number
          AND o.institution_id = :institution_id
          AND o.round_id = :round_id';

  $statement = $pdo->prepare($sql);

  $statement->execute([
    ':registration_number' => $registrationNumber,
    ':institution_id' => $institution_id,
    ':round_id' => $latestRoundId
  ]);

  $applications = $statement->fetchAll(PDO::FETCH_ASSOC);

  if (!$applications) {
    http_response_code(404);
    die("Application not found.");
  }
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
  <title>Application Details</title>
  <link rel="stylesheet" href="../../styles/application.css" type="text/css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <div class="application-details-container">

    <h2>Application Details</h2>

    <h3>Student Information</h3>

    <?php
    $application = $applications[0];
    ?>

    <p><strong>Registration Number:</strong>
      <?= htmlspecialchars($application['registration_number']) ?></p>

    <p><strong>Full Name:</strong>
      <?= htmlspecialchars(
        $application['first_name'] . ' ' .
          $application['middle_name'] . ' ' .
          $application['surname']
      ) ?></p>

    <p><strong>Email:</strong>
      <?= htmlspecialchars($application['email']) ?></p>

    <p><strong>Phone:</strong>
      <?= htmlspecialchars($application['phone']) ?></p>

    <h3>University Information</h3>

    <p><strong>University:</strong>
      <?= htmlspecialchars($application['institution_name']) ?></p>

    <p><strong>Department:</strong>
      <?= htmlspecialchars($application['department']) ?></p>

    <p><strong>Course:</strong>
      <?= htmlspecialchars($application['course_name'] ?? '') ?></p>

    <p><strong>Year of Study:</strong>
      <?= htmlspecialchars($application['year_of_study']) ?></p>

    <p><strong>Technical SKills:</strong>
      <?= htmlspecialchars(implode(', ', array_column($applications, 'skill_name'))) ?>
    </p>

    <h3>Attachment Preferences</h3>

    <p><strong>Duration:</strong>
      <?= htmlspecialchars($application['attachment_duration']) ?></p>

    <p><strong>Work Arrangement:</strong>
      <?= htmlspecialchars($application['preferred_work_arrangement']) ?></p>

    <p><strong>Proficiency Level:</strong>
      <?= htmlspecialchars($application['proficiency_level']) ?></p>

    <p><strong>Preferred Role:</strong>
      <?= htmlspecialchars($application['preferred_attachment_role']) ?></p>

    <h3>Application Status</h3>

    <p><?= htmlspecialchars($application['application_status']) ?></p>
    <p>
      <strong>Application Status:</strong>
      <span class="status-badge status-<?= strtolower(htmlspecialchars($application['application_status'])) ?>">
        <?= htmlspecialchars($application['application_status']) ?>
      </span>
    </p>

    <p><strong>Submitted At:</strong>
      <?= htmlspecialchars(date(
        'd M Y, h:i A',
        strtotime($application['submitted_at'])
      )) ?></p>

    <h3>Submitted Documents</h3>

    <p>
      <strong>CV:</strong>
      <a href="../../private_uploads/<?= htmlspecialchars($application['cv_path']) ?>"
        target="_blank" rel="noopener">
        View CV
      </a>
    </p>

    <p>
      <strong>Attachment Letter:</strong>
      <a href="../../private_uploads/<?= htmlspecialchars($application['attachment_letter_path']) ?>"
        target="_blank" rel="noopener">
        View Attachment Letter
      </a>
    </p>

    <a href="manage_applications.php" class="back-button">
      Back to Applications
    </a>

    <h3>Application Decision</h3>

    <?php if ($success): ?>
      <p class="success-message">
        <?= htmlspecialchars($success) ?>
      </p>
    <?php endif; ?>

    <?php if ($error): ?>
      <p class="error-message">
        <?= htmlspecialchars($error) ?>
      </p>
    <?php endif; ?>

    <?php if (strtolower($application['application_status']) === 'pending'): ?>

      <form method="POST" action="">

        <input
          type="hidden"
          name="csrf_token"
          value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <button
          type="submit"
          name="action"
          value="approve"
          class="approve-btn"
          onclick="return confirm('Are you sure you want to approve this application?');">

          Approve Application

        </button>

      </form>

      <form method="POST" action="">

        <input
          type="hidden"
          name="csrf_token"
          value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label for="decision_reason">
          Reason for Rejection
        </label>

        <textarea
          name="decision_reason"
          id="decision_reason"
          rows="4"
          placeholder="Enter the reason for rejecting this application..."
          required></textarea>

        <button
          type="submit"
          name="action"
          value="reject"
          class="reject-btn"
          onclick="return confirm('Are you sure you want to reject this application?');">

          Reject Application

        </button>

      </form>

    <?php else: ?>

      <p>
        This application has already been
        <strong>
          <?= htmlspecialchars($application['application_status']) ?>
        </strong>.
      </p>

      <?php if (!empty($application['decision_reason'])): ?>
        <p>
          <strong>Decision Reason:</strong>
          <?= htmlspecialchars($application['decision_reason']) ?>
        </p>
      <?php endif; ?>

      <?php if (!empty($application['reviewed_at'])): ?>
        <p>
          <strong>Reviewed At:</strong>
          <?= htmlspecialchars($application['reviewed_at']) ?>
        </p>
      <?php endif; ?>

    <?php endif; ?>

  </div>

</body>

</html>
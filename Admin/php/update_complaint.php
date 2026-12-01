<?php
session_start();

require_once __DIR__ . '/../../student/php/db.php';

if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
  header('Location: ../html/login.html');
  exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: manage_complaints.php');
  exit();
}

$adminUsername = $_SESSION['username'];

$complaintId = filter_input(INPUT_POST, 'complaint_id', FILTER_VALIDATE_INT);
$status = trim($_POST['status'] ?? '');
$feedback = trim($_POST['admin_feedback'] ?? '');

$allowedStatuses = ['Pending', 'In Progress', 'Resolved'];

if (
  !$complaintId ||
  !in_array($status, $allowedStatuses, true)
) {
  header('Location: manage_complaints.php?status=error');
  exit();
}

try {
  $pdo->beginTransaction();

  $checkStmt = $pdo->prepare("
        SELECT admin_feedback
        FROM complaints
        WHERE complaint_id = :complaint_id
        AND assigned_admin_username = :admin
        AND recipient_type = 'System Admin'
        FOR UPDATE
    ");

  $checkStmt->execute([
    ':complaint_id' => $complaintId,
    ':admin' => $adminUsername
  ]);

  $existingComplaint = $checkStmt->fetch(PDO::FETCH_ASSOC);

  if (!$existingComplaint) {
    $pdo->rollBack();
    header('Location: manage_complaints.php?status=error');
    exit();
  }

  $oldFeedback = trim($existingComplaint['admin_feedback'] ?? '');

  $newFeedbackProvided = (
    $feedback !== '' &&
    $feedback !== $oldFeedback
  );

  $stmt = $pdo->prepare("
        UPDATE complaints
        SET
            status = :status,
            admin_feedback = :feedback,
            updated_at = CURRENT_TIMESTAMP,
            resolved_at = CASE
                WHEN :resolved_status = 'Resolved'
                THEN CURRENT_TIMESTAMP
                ELSE NULL
            END
        WHERE complaint_id = :complaint_id
          AND assigned_admin_username = :admin
    ");

  $stmt->execute([
    ':status' => $status,
    ':feedback' => $feedback,
    ':resolved_status' => $status,
    ':complaint_id' => $complaintId,
    ':admin' => $adminUsername
  ]);

  $pdo->commit();

  if ($stmt->rowCount() > 0) {
    header('Location: manage_complaints.php?status=updated');
  } else {
    header('Location: manage_complaints.php?status=error');
  }

  exit();
} catch (PDOException $e) {
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }

  error_log("Complaint update error: " . $e->getMessage());
  header('Location: manage_complaints.php?status=error');
  exit();
}

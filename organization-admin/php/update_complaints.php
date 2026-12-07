<?php

$allowedOrigin = "https://melissa406.github.io";

if (
    isset($_SERVER['HTTP_ORIGIN']) &&
    $_SERVER['HTTP_ORIGIN'] === $allowedOrigin
) {
    header("Access-Control-Allow-Origin: $allowedOrigin");
    header("Access-Control-Allow-Credentials: true");
}

header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'None'
]);

session_start();

require_once __DIR__ . '/../../student/php/db.php';

if (!isset($_SESSION['institution_id'])) {
  header('Location: ../html/login.html');
  exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: manage_complaints.php');
  exit();
}

$institutionId = $_SESSION['institution_id'];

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
        AND institution_id = :institution_id
        AND recipient_type = 'Organization Admin'
        FOR UPDATE
    ");

  $checkStmt->execute([
    ':complaint_id' => $complaintId,
    ':institution_id' => $institutionId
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
          AND institution_id = :institution_id
          AND recipient_type = 'Organization Admin'
    ");

  $stmt->execute([
    ':status' => $status,
    ':feedback' => $feedback,
    ':resolved_status' => $status,
    ':complaint_id' => $complaintId,
    ':institution_id' => $institutionId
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

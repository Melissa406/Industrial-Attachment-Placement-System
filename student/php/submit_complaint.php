<?php
session_start();

if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
  header('Location: ../html/login.html');
  exit();
}

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: complaints.php');
  exit();
}

$username = $_SESSION['username'];

$title = trim($_POST['complaint_title'] ?? '');
$category = trim($_POST['complaint_category'] ?? '');
$description = trim($_POST['complaint_description'] ?? '');
$recipientType = trim($_POST['recipient_type'] ?? '');

$allowedCategories = [
  'Technical Issue',
  'Account/Login Issue',
  'Application Issue',
  'Institution/Placement Issue',
  'Other'
];

$allowedRecipients = [
  'System Admin',
  'Organization Admin'
];

if (
  empty($title) ||
  empty($description) ||
  !in_array($category, $allowedCategories, true) ||
  !in_array($recipientType, $allowedRecipients, true)
) {
  header('Location: complaints.php?status=invalid');
  exit();
}

try {
  $pdo->beginTransaction();

  $assignedAdmin = null;
  $institutionId = null;

  if ($recipientType === 'System Admin') {

    $adminLock = $pdo->query("
        SELECT username
        FROM system_admin
        ORDER BY username
        FOR UPDATE
    ");

    $admins = $adminLock->fetchAll(PDO::FETCH_COLUMN);

    if (empty($admins)) {
      throw new Exception("No administrators are available.");
    }


    $allocationQuery = "
        SELECT
            a.username,
            COUNT(c.complaint_id) AS total_complaints

        FROM system_admin a

        LEFT JOIN complaints c
            ON a.username = c.assigned_admin_username
            AND c.status IN ('Pending', 'In Progress')

        GROUP BY a.username

        ORDER BY total_complaints ASC, a.username ASC

        LIMIT 1
    ";

    $stmt = $pdo->query($allocationQuery);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$admin) {
      throw new Exception("Administrator allocation failed.");
    }

    $assignedAdmin = $admin['username'];
  }

  if ($recipientType === 'Organization Admin') {
    $stmt = $pdo->prepare("
            SELECT o.institution_id
            FROM applications a
            INNER JOIN organization_application o
              ON a.registration_number = o. registration_number
            WHERE a.email = :username
            AND o.institution_id IS NOT NULL
            ORDER BY a.submitted_at DESC
            LIMIT 1
        ");

    $stmt->execute([
      ':username' => $username
    ]);

    $application = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$application) {
      throw new Exception(
        "You do not have an attachment application linked to an organization."
      );
    }

    $institutionId = $application['institution_id'];

    $assignedAdmin = null;
  }

  $insertComplaint = $pdo->prepare("
        INSERT INTO complaints (
            username,
            complaint_title,
            complaint_category,
            complaint_description,
            assigned_admin_username,
            recipient_type,
            institution_id
        )
        VALUES (
            :username,
            :title,
            :category,
            :description,
            :admin,
            :recipient_type,
            :institution_id
        )
    ");

  $insertComplaint->execute([
    ':username' => $username,
    ':title' => $title,
    ':category' => $category,
    ':description' => $description,
    ':admin' => $assignedAdmin,
    ':recipient_type' => $recipientType,
    ':institution_id' => $institutionId
  ]);
  $pdo->commit();

  header('Location: complaints.php?status=success');
  exit();
} catch (Throwable $e) {

  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }

  error_log("Complaint submission error: " . $e->getMessage());

  if (
    strpos(
      $e->getMessage(),
      'attachment application linked'
    ) !== false
  ) {
    header('Location: complaints.php?status=no_organization');
    exit();
  }

  header('Location: complaints.php?status=error');
  exit();
}

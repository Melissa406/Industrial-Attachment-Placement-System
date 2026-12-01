
<?php

session_start();

header('Content-Type: application/json');

require_once __DIR__ . '/../../student/php/db.php';

if (!isset($_SESSION['username'])) {
  http_response_code(401);

  echo json_encode([
    'success' => false,
    'message' => 'You must be logged in as an administrator.'
  ]);

  exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);

  echo json_encode([
    'success' => false,
    'message' => 'Invalid request method.'
  ]);

  exit();
}

$institutionId = trim($_POST['institution_id'] ?? '');
$action = $_POST['action'] ?? '';

if (
  $institutionId === '' ||
  !in_array($action, ['Deactivate', 'Reactivate'], true)
) {

  http_response_code(400);

  echo json_encode([
    'success' => false,
    'message' => 'Invalid organization or action.'
  ]);

  exit();
}

$newStatus = ($action === 'Deactivate') ? 'Inactive' : 'Active';

try {

  $sql = "UPDATE institutions
            SET status = :status
            WHERE institution_id = :institution_id";

  $statement = $pdo->prepare($sql);

  $statement->execute([
    ':status' => $newStatus,
    ':institution_id' => $institutionId
  ]);

  if ($statement->rowCount() === 0) {

    $check = $pdo->prepare(
      "SELECT status FROM institutions
             WHERE institution_id = :institution_id"
    );

    $check->execute([
      ':institution_id' => $institutionId
    ]);

    $currentStatus = $check->fetchColumn();

    if ($currentStatus === false) {
      http_response_code(404);

      echo json_encode([
        'success' => false,
        'message' => 'Organization not found.'
      ]);

      exit();
    }
  }

  echo json_encode([
    'success' => true,
    'message' => "Organization successfully marked as $newStatus."
  ]);
} catch (PDOException $e) {

  error_log($e->getMessage());

  http_response_code(500);

  echo json_encode([
    'success' => false,
    'message' => 'An error occurred while updating the organization.'
  ]);
}
?>
<?php

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['institution_id'])) {
  header('../html/login.htm');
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

require_once __DIR__ . '/../../student/php/db.php';

try {

  $institutionId = $_SESSION['institution_id'];

  $sql = "UPDATE complaints
          SET admin_viewed_at = CURRENT_TIMESTAMP
          WHERE recipient_type = 'Organization Admin'
             AND institution_id = :institution_id
             AND admin_viewed_at IS NULL 
  ";

  $stmt = $pdo->prepare($sql);

  $stmt->execute([
    ':institution_id' => $institutionId
  ]);


  echo json_encode([
    'success' => true,
    'message' => 'Notifications marked as read.',
    'updated_count' => $stmt->rowCount()
  ]);
} catch (PDOException $e) {

  error_log('Notification update error: ' . $e->getMessage());

  http_response_code(500);

  echo json_encode([
    'success' => false,
    'message' => 'Unable to mark notifications as read.'
  ]);
}

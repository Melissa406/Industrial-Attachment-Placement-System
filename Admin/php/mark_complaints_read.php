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

header('Content-Type: application/json');

if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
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

  $username = $_SESSION['username'];

  $sql = "UPDATE complaints
          SET admin_viewed_at = CURRENT_TIMESTAMP
          WHERE recipient_type = 'System Admin'
          AND assigned_admin_username = :username
          AND admin_viewed_at IS NULL  
  ";

  $stmt = $pdo->prepare($sql);

  $stmt->execute([
    ':username' => $username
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

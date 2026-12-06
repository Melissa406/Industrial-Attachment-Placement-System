<?php

$allowedOrigin = "https://melissa406.github.io";

if (isset($_SERVER['HTTP_ORIGIN']) &&
    $_SERVER['HTTP_ORIGIN'] === $allowedOrigin) {

    header("Access-Control-Allow-Origin: $allowedOrigin");
    header("Access-Control-Allow-Credentials: true");
}

header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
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

require_once __DIR__ . '/../../student/php/db.php';

try {

  if (!isset($_SESSION['username'])) {
    http_response_code(401);

    echo json_encode([
      'success' => false,
      'message' => 'Please log in as an administrator.'
    ]);

    exit();
  }

  $username = $_SESSION['username'];

  $adminSql = 'SELECT username
                 FROM system_admin
                 WHERE username = :username';

  $adminStatement = $pdo->prepare($adminSql);
  $adminStatement->execute([
    ':username' => $username
  ]);

  if (!$adminStatement->fetch(PDO::FETCH_ASSOC)) {
    http_response_code(403);

    echo json_encode([
      'success' => false,
      'message' => 'You are not authorized to access these settings.'
    ]);

    exit();
  }

  $sql = 'SELECT opening_date, closing_date
            FROM application_settings
            WHERE setting_id = 1';

  $statement = $pdo->query($sql);

  $settings = $statement->fetch(PDO::FETCH_ASSOC);

  if (!$settings) {
    http_response_code(404);

    echo json_encode([
      'success' => false,
      'message' => 'Application settings have not been configured.'
    ]);

    exit();
  }

  echo json_encode([
    'success' => true,
    'settings' => $settings
  ]);
} catch (PDOException $e) {

  error_log('Application settings error: ' . $e->getMessage());

  http_response_code(500);

  echo json_encode([
    'success' => false,
    'message' => 'Unable to retrieve application settings.'
  ]);
}

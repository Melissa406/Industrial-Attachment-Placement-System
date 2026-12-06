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
  http_response_code(401);
  echo json_encode(['count' => 0]);
  exit();
}

require_once __DIR__ . '/../../student/php/db.php';

$adminUsername = $_SESSION['username'];

try {
  $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM complaints
        WHERE assigned_admin_username = :admin
          AND status IN ('Pending', 'In Progress')
    ");

  $stmt->execute([':admin' => $adminUsername]);

  $count = (int) $stmt->fetchColumn();

  echo json_encode(['count' => $count]);
} catch (PDOException $e) {
  error_log("Complaint notification error: " . $e->getMessage());

  http_response_code(500);
  echo json_encode(['count' => 0]);
}
?>

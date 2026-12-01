<?php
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
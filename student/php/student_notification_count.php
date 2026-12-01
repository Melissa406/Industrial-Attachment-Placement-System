<?php

session_start();

require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
  echo json_encode(['count' => 0]);
  exit();
}

$username = $_SESSION['username'];

try {

  $sql = "SELECT COUNT(*) AS total
            FROM complaints
            WHERE username = :username
            AND admin_feedback IS NOT NULL
            AND TRIM(admin_feedback) <> ''
            AND student_viewed_at IS NULL";

  $statement = $pdo->prepare($sql);

  $statement->execute([
    ':username' => $username
  ]);

  $result = $statement->fetch(PDO::FETCH_ASSOC);

  echo json_encode([
    'count' => (int) $result['total']
  ]);
} catch (PDOException $e) {

  error_log('Student notification error: ' . $e->getMessage());

  http_response_code(500);

  echo json_encode(['count' => 0]);
}

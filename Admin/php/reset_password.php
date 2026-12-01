<?php
session_start();

require_once __DIR__ . '/../../student/php/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  try {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) && empty($password)) {
      exit('Username and password required');
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = 'UPDATE system_admin SET password = :password WHERE username = :username';

    $statement = $pdo->prepare($sql);

    $statement->bindValue(':password', $hashedPassword, PDO::PARAM_STR);

    $statement->bindValue(':username', $username, PDO::PARAM_STR);

    $statement->execute();

    if ($statement->rowCount() > 0) {
      echo 'success';
      exit();
    } else {
      echo 'failure';
      exit();
    }
  } catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());

    http_response_code(500);
    echo 'serverError';
    exit();
  }
} else {
  http_response_code(405);
  exit('Method not allowed');
}

<?php
require_once __DIR__ . '/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = 'UPDATE applicant_signup SET password = :password WHERE username = :username';
    $statement = $pdo->prepare($sql);

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $statement->bindValue(':password', $hashedPassword, PDO::PARAM_STR);
    $statement->bindValue(':username', $username, PDO::PARAM_STR);

    if ($statement->execute()) {
      echo 'success';
      exit();
    }
  } catch (PDOException $e) {
    exit("Database error: " . $e->getMessage());
  }
} else {
  http_response_code(405);
  exit("Method not allowed");
}
?>
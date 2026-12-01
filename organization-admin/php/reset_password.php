<?php
require_once __DIR__ . '/../../student/php/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $check = $pdo->prepare("
    SELECT username
    FROM organization_admin
    WHERE LOWER(TRIM(username)) = LOWER(TRIM(:username))
");

    $check->execute([':username' => $username]);

    $account = $check->fetch(PDO::FETCH_ASSOC);


    if (empty($username) || empty($password)) {
      echo 'please enter your username and password';
      exit();
    }

    $sql = 'UPDATE organization_admin SET password = :password WHERE TRIM(username) = TRIM(:username)';
    $statement = $pdo->prepare($sql);

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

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
    error_log("Database error: " . $e->getMessage());

    http_response_code(500);
    echo 'serverError';
    exit();
  }
} else {
  http_response_code(405);
  exit("Method not allowed");
}

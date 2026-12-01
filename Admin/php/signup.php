<?php

require_once __DIR__ . '/../../student/php/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $first_name = $_POST['first_name'];
    $surname = $_POST['surname'];

    if ($confirmPassword !== $password) {
      echo 'passwordFailure';
      exit();
    }

    if (empty($username) || ($password) || ($confirmPassword)) {
      echo json_encode(
        [
          "success" => false,
          "message" => "Username and password required"
        ]
      );

      exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $pdo->beginTransaction();

    $sql = 'INSERT INTO institution_admin(username, password, first_name, surname) VALUES (:username, :password, :first_name, :surname)';

    $statement = $pdo->prepare($sql);

    $statement->bindValue(':username', $username, PDO::PARAM_STR);
    $statement->bindValue(':password', $hashedPassword, PDO::PARAM_STR);
    $statement->bindValue(':first_name', $first_name, PDO::PARAM_STR);
    $statement->bindValue(':surname', $surname, PDO::PARAM_STR);

    if ($statement->execute()) {
      $pdo->commit();
    }
  } catch (PDOException $e) {
    if ($pdo->inTransaction()) {
      $pdo->rollBack();
    }

    if ($e->getCode() === '23505') {
      echo 'usernameFailure';
      exit();
    }
    exit("Database error: " . $e->getMessage());
  }
} else {
  http_response_code(405);
  exit("Method not allowed");
}

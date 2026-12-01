<?php
session_start();

require_once __DIR__ . '/../../student/php/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  try {
    $username = $_SESSION['username'];
    $password = $_POST['password'];
    $newPassword = $_POST['NewPassword'];

    if (empty($password) && empty($newPassword)) {
      exit('Password required');
    }

    $sql = 'SELECT * from system_admin WHERE username = :username';

    $statement = $pdo->prepare($sql);

    $statement->bindValue(':username', $username, PDO::PARAM_STR);

    $statement->execute();

    $result = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$result) {
      echo 'accountFailure';
      exit();
    }

    if (!password_verify($password, $result['password'])) {
      echo 'passwordFailure';
      exit();
    }

    if (password_verify($newPassword, $result['password'])) {
      echo 'similarityFailure';
      exit();
    } else {
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

      $sql1 = 'UPDATE system_admin SET password = :password WHERE username = :username';

      $statement1 = $pdo->prepare($sql1);

      $statement1->bindValue(':password', $hashedPassword, PDO::PARAM_STR);

      $statement1->bindValue(':username', $username, PDO::PARAM_STR);

      if ($statement1->execute()) {
        echo 'success';
        exit();
      }
    }
  } catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());

    http_response_code(500);
    exit();
  }
} else {
  http_response_code(405);
  exit('Method not allowed');
}

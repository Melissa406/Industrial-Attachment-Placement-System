<?php
require_once __DIR__ . '/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $username = $_SESSION['username'];
    $oldPassword = $_POST['password'];
    $newPassword = $_POST['NewPassword'];

    $sql = 'SELECT * FROM applicant_signup WHERE username = :username';

    $statement = $pdo->prepare($sql);

    $statement->bindValue(':username', $username, PDO::PARAM_STR);

    $statement->execute();

    $result = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$result) {
      echo 'accountFailure';
      exit();
    }

    if (!password_verify($oldPassword, $result['password'])) {
      echo 'passwordFailure';
      exit();
    }

    if (password_verify($newPassword, $result['password'])) {
      echo 'similarityFailure';
      exit();
    } else {
      $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

      $sql1 = 'UPDATE applicant_signup SET password = :password WHERE username = :username';

      $statement1 = $pdo->prepare($sql1);

      $statement1->bindValue(':password', $hashedPassword, PDO::PARAM_STR);
      $statement1->bindValue(':username', $username, PDO::PARAM_STR);

      if ($statement1->execute()) {
        echo "success";
        exit();
      }
    }
  } catch (PDOException $e) {
    exit('Database error: ' . $e->getMessage());
  }
} else {
  http_response_code(405);
  exit("Method not allowed");
}
?>
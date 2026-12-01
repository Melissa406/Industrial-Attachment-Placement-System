<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $firstname = $_POST['firstName'];
    $surname = $_POST['surname'];

    if ($password !== $confirmPassword) {
      echo 'passwordFailure';
      exit();
    }

    if (empty($username) || empty($password) || empty($confirmPassword) || empty($firstname) || empty($surname)) {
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

    $sql = 'INSERT INTO applicant_signup(
             username,
             password,
             first_name,
             surname
             ) values (
             :username,
             :password,
             :first_name,
             :surname
             )';

    $statement = $pdo->prepare($sql);

    $executedStatement = $statement->execute([
      ':username' => $username,
      ':password' => $hashedPassword,
      ':first_name' => $firstname,
      ':surname' => $surname
    ]);


    if ($executedStatement) {
      $pdo->commit();
      echo 'success';
      exit();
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
?>
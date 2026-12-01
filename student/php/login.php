<?php
require_once __DIR__ . '/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $username = trim($_POST['username']);

    $password = $_POST['password'];

    $sql = 'SELECT username, password, first_name, surname FROM applicant_signup where username = :username';

    $statement = $pdo->prepare($sql);

    $statement->bindValue(':username', $username, PDO::PARAM_STR);

    $statement->execute();

    $result = $statement->fetch(PDO::FETCH_ASSOC);

    if ($result && password_verify($password, $result['password'])) {
      session_regenerate_id(true);

      $_SESSION['username'] = $result['username'];
      $_SESSION['first_name'] = $result['first_name'];
      $_SESSION['surname'] = $result['surname'];

      echo 'loginSuccess';
      exit();
    } else {
      echo 'loginFailure';
      exit();
    }
  } catch (PDOException $e) {
    exit("Database error: " . $e->getMessage());
  }
} else {
  http_response_code(405);
  exit("Method not allowed");
}

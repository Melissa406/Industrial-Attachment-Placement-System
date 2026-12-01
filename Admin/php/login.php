<?php

require_once __DIR__ . '/../../student/php/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
      exit('please enter your username and password');
    }

    $sql = 'SELECT username, password, first_name, surname FROM system_admin WHERE username= :username';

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
    exit('Database error: ' . $e);
  }
} else {
  http_response_code(405);
  exit("Method not allowed");
}

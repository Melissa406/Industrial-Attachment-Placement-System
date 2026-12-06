<?php

$allowedOrigin = "https://melissa406.github.io";

if (
    isset($_SERVER['HTTP_ORIGIN']) &&
    $_SERVER['HTTP_ORIGIN'] === $allowedOrigin
) {
    header("Access-Control-Allow-Origin: $allowedOrigin");
    header("Access-Control-Allow-Credentials: true");
}

header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'None'
]);


require_once __DIR__ . '/../../student/php/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    error_log('server error: ' . $_SERVER['REQUEST_METHOD']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
      exit('please enter your username and password');
    }

    $sql = 'SELECT username, password, institution_id FROM organization_admin WHERE username = :username';

    $statement = $pdo->prepare($sql);

    $statement->bindValue(':username', $username, PDO::PARAM_STR);

    $statement->execute();

    $result = $statement->fetch(PDO::FETCH_ASSOC);

    if ($result && password_verify($password, $result['password'])) {
      session_regenerate_id(true);

      $_SESSION['username'] = $result['username'];
      $_SESSION['institution_id'] = $result['institution_id'];

      echo 'loginSuccess';
      exit();
    } else {
      echo 'loginFailure';
      exit();
    }
  } catch (PDOException $e) {
    error_log('Database Error: ' . $e);
  }
} else {
  http_response_code(405);
  exit("Method not allowed");
}

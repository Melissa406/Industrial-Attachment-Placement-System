<?php

session_start();

require_once __DIR__ . '/../../student/php/db.php';

$password = '';

$sql = "SELECT password FROM system_admin WHERE username = 'melisasharlin@gmail.com'";
$statement = $pdo->query($sql);
$results = $statement->fetch(PDO::FETCH_ASSOC);

if (password_verify($password, $results['password'])) {
  echo 'Passwords match';
} else {
  echo 'passwords do not match';
}

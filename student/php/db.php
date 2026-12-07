<?php
$host = getenv("DB_HOST") ?: "localhost";
$port = getenv("DB_PORT") ?: 5432;
$dbname = getenv("DB_NAME") ?: "final_project";
$username = getenv("DB_USER") ?: "postgres";

$localPassword = "";

if (getenv("DB_PASSWORD") === false) {
  require_once __DIR__ . '/db_local.php';
}
$password = getenv("DB_PASSWORD") ?: $localPassword;

$dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

try {
  $pdo = new PDO($dsn, $username, $password);

  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  error_log("Error:" . $e->getMessage());

  http_response_code(500);

  exit("Database connection failed");
}

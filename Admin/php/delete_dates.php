
<?php

session_start();

if (!isset($_SESSION['username']) || !isset($_SESSION['first_name']) || !isset($_SESSION['surname'])) {
  header('location: ../html/login.html');
  exit();
}

require_once __DIR__ . '/../../student/php/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: important_dates.php");
  exit;
}

$date_id = filter_input(INPUT_POST, 'date_id', FILTER_VALIDATE_INT);

if (!$date_id) {
  die("Invalid date ID.");
}

$sql = "DELETE FROM important_dates
        WHERE date_id = :date_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
  ':date_id' => $date_id
]);

header("Location: important_dates.php?success=deleted");
exit;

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

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$event_date = $_POST['event_date'] ?? '';

if (empty($title) || empty($event_date)) {
  die("Please provide an event title and date.");
}

try {

  $sql = "INSERT INTO important_dates
            (title, description, event_date)
            VALUES (:title, :description, :event_date)";

  $stmt = $pdo->prepare($sql);

  $stmt->execute([
    ':title' => $title,
    ':description' => $description ?: null,
    ':event_date' => $event_date
  ]);

  header("Location: important_dates.php?success=added");
  exit;
} catch (PDOException $e) {

  error_log($e->getMessage());

  die("Unable to add the important date.");
}

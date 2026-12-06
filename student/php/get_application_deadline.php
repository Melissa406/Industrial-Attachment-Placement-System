<?php

$allowedOrigin = "https://melissa406.github.io";

if (isset($_SERVER['HTTP_ORIGIN']) &&
    $_SERVER['HTTP_ORIGIN'] === $allowedOrigin) {

    header("Access-Control-Allow-Origin: $allowedOrigin");
    header("Access-Control-Allow-Credentials: true");
}

header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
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


session_start();

header('Content-Type: application/json');

require_once __DIR__ . '/db.php';

try {
  if (!isset($_SESSION['username'])) {
    http_response_code(401);

    echo json_encode([
      'success' => false,
      'message' => 'Please log in to view the application deadline.'
    ]);

    exit();
  }

  $sql = 'SELECT opening_date, closing_date
            FROM application_settings
            WHERE setting_id = 1';

  $statement = $pdo->query($sql);

  $settings = $statement->fetch(PDO::FETCH_ASSOC);

  if (!$settings) {
    http_response_code(404);

    echo json_encode([
      'success' => false,
      'message' => 'Application dates have not been configured.'
    ]);

    exit();
  }

  $timezone = new DateTimeZone('Africa/Nairobi');

  $openingDate = !empty($settings['opening_date'])
    ? new DateTimeImmutable($settings['opening_date'], $timezone)
    : null;

  $closingDate = new DateTimeImmutable(
    $settings['closing_date'],
    $timezone
  );

  echo json_encode([
    'success' => true,
    'opening_date' => $openingDate
      ? $openingDate->format('Y-m-d\TH:i:sP')
      : null,
    'closing_date' => $closingDate->format('Y-m-d\TH:i:sP')
  ]);
} catch (Throwable $e) {

  error_log('Student deadline retrieval error: ' . $e->getMessage());

  http_response_code(500);

  echo json_encode([
    'success' => false,
    'message' => 'Unable to retrieve application deadline.'
  ]);
}

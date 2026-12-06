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

require_once __DIR__ . '/../../student/php/db.php';

try {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
      'success' => false,
      'message' => 'Invalid request method.'
    ]);

    exit();
  }

  if (!isset($_SESSION['username'])) {
    http_response_code(401);

    echo json_encode([
      'success' => false,
      'message' => 'Please log in as an administrator.'
    ]);

    exit();
  }

  $username = $_SESSION['username'];

  $adminSql = 'SELECT username
                 FROM system_admin
                 WHERE username = :username';

  $adminStatement = $pdo->prepare($adminSql);
  $adminStatement->execute([
    ':username' => $username
  ]);

  if (!$adminStatement->fetch(PDO::FETCH_ASSOC)) {
    http_response_code(403);

    echo json_encode([
      'success' => false,
      'message' => 'You are not authorized to update these settings.'
    ]);

    exit();
  }

  $openingInput = trim($_POST['opening_date'] ?? '');
  $closingInput = trim($_POST['closing_date'] ?? '');

  if ($closingInput === '') {
    http_response_code(400);

    echo json_encode([
      'success' => false,
      'message' => 'Please provide an application closing date.'
    ]);

    exit();
  }

  $timezone = new DateTimeZone('Africa/Nairobi');

  $closingDate = DateTimeImmutable::createFromFormat(
    '!Y-m-d\TH:i',
    $closingInput,
    $timezone
  );

  $dateErrors = DateTimeImmutable::getLastErrors();

  if (
    !$closingDate ||
    ($dateErrors !== false &&
      ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
  ) {
    http_response_code(400);

    echo json_encode([
      'success' => false,
      'message' => 'Invalid application closing date.'
    ]);

    exit();
  }

  $openingDate = null;

  if ($openingInput !== '') {

    $openingDate = DateTimeImmutable::createFromFormat(
      '!Y-m-d\TH:i',
      $openingInput,
      $timezone
    );

    $dateErrors = DateTimeImmutable::getLastErrors();

    if (
      !$openingDate ||
      ($dateErrors !== false &&
        ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
    ) {
      http_response_code(400);

      echo json_encode([
        'success' => false,
        'message' => 'Invalid application opening date.'
      ]);

      exit();
    }

    if ($closingDate <= $openingDate) {
      http_response_code(400);

      echo json_encode([
        'success' => false,
        'message' => 'The closing date must be later than the opening date.'
      ]);

      exit();
    }
  }

  $openingValue = $openingDate
    ? $openingDate->format('Y-m-d H:i:s')
    : null;

  $closingValue = $closingDate->format('Y-m-d H:i:s');

  $sql = 'INSERT INTO application_settings (
                setting_id,
                opening_date,
                closing_date,
                updated_by,
                updated_at
            )
            VALUES (
                1,
                :opening_date,
                :closing_date,
                :updated_by,
                CURRENT_TIMESTAMP
            )
            ON CONFLICT (setting_id)
            DO UPDATE SET
                opening_date = EXCLUDED.opening_date,
                closing_date = EXCLUDED.closing_date,
                updated_by = EXCLUDED.updated_by,
                updated_at = CURRENT_TIMESTAMP';

  $statement = $pdo->prepare($sql);

  $statement->bindValue(
    ':opening_date',
    $openingValue,
    $openingValue === null ? PDO::PARAM_NULL : PDO::PARAM_STR
  );

  $statement->bindValue(
    ':closing_date',
    $closingValue,
    PDO::PARAM_STR
  );

  $statement->bindValue(
    ':updated_by',
    $username,
    PDO::PARAM_STR
  );

  $statement->execute();

  echo json_encode([
    'success' => true,
    'message' => 'Application deadline updated successfully.'
  ]);
} catch (PDOException $e) {

  error_log('Application settings update error: ' . $e->getMessage());

  http_response_code(500);

  echo json_encode([
    'success' => false,
    'message' => 'Unable to update application settings.'
  ]);
}

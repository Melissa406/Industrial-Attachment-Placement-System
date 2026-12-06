<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

require_once __DIR__ . '/db.php';
session_start();

header('Content-Type: application/json');

try {
  $industry = $_GET['industry'] ?? '';

  $email = $_SESSION['username'] ?? '';

  if (!$email) {
    echo json_encode([
      "success" => false,
      "message" => "Student not logged in"
    ]);
    exit();
  }

  $placementSql = "SELECT EXISTS (
                      SELECT 1
                      FROM student_placements sp
                      INNER JOIN applications a
                          ON a.registration_number = sp.registration_number
                      WHERE a.email = :email
                        AND sp.confirmed_at IS NOT NULL
                  )";

  $placementStatement = $pdo->prepare($placementSql);
  $placementStatement->execute([':email' => $email]);

  $hasConfirmedPlacement = (bool) $placementStatement->fetchColumn();


  $settingsSql = "SELECT opening_date, closing_date
                  FROM application_settings
                  WHERE setting_id = 1";

  $settingsStatement = $pdo->query($settingsSql);
  $settings = $settingsStatement->fetch(PDO::FETCH_ASSOC);

  $now = new DateTime('now', new DateTimeZone('Africa/Nairobi'));

  $openingDate = new DateTime($settings['opening_date'], new DateTimeZone('Africa/Nairobi'));
  $closingDate = new DateTime($settings['closing_date'], new DateTimeZone('Africa/Nairobi'));

  $applicationsOpen = $now >= $openingDate && $now < $closingDate;

  $roundSql = 'SELECT ar.round_id
               FROM application_rounds ar
               INNER JOIN applications a
               ON a.registration_number = ar.registration_number
               WHERE a.email = :email
              ORDER BY ar.round_id DESC
              LIMIT 1';

  $roundStatement = $pdo->prepare($roundSql);
  $roundStatement->execute([':email' => $email]);

  $latestRoundId = $roundStatement->fetchColumn();

  $canApply = $applicationsOpen && !$hasConfirmedPlacement;
  $appliedInstitutions = [];


  if ($latestRoundId) {

    $decisionSql = 'SELECT institution_id,
                           application_status
                    FROM organization_application
                    WHERE round_id = :round_id';

    $decisionStatement = $pdo->prepare($decisionSql);

    $decisionStatement->execute([
      ':round_id' => $latestRoundId
    ]);

    $decisions = $decisionStatement->fetchAll(PDO::FETCH_ASSOC);

    $allRejected = count($decisions) === 3;

    foreach ($decisions as $decision) {
      $status = strtolower(trim($decision['application_status']));

      if ($status !== 'rejected') {
        $allRejected = false;
      }

      $appliedInstitutions[$decision['institution_id']] = $status;
    }

    $canApply = $allRejected && !$hasConfirmedPlacement && $applicationsOpen;

    if ($allRejected && $canApply) {

      $appliedInstitutions = [];
    }
  }

  $sql = "SELECT institution_id, 
                 name, 
                 location, 
                 address, 
                 email, 
                 phone, 
                 maximum_capacity, 
                 occupied_capacity, 
                 (maximum_capacity - occupied_capacity) AS available_capacity 
          FROM institutions
          WHERE industry = :industry
          AND status = 'Active'
          ORDER BY name ASC";

  $statement = $pdo->prepare($sql);

  $statement->bindValue(':industry', $industry, PDO::PARAM_STR);

  $statement->execute();

  $institutions = $statement->fetchAll(PDO::FETCH_ASSOC);

  foreach ($institutions as &$institution) {
    $institutionId = $institution['institution_id'];

    $institution['can_apply'] = $canApply;

    $institution['has_applied'] = array_key_exists($institutionId, $appliedInstitutions);

    $institution['application_status'] = $appliedInstitutions[$institutionId] ?? null;
  }

  unset($institution);

  echo json_encode($institutions);
} catch (PDOException $e) {
  error_log('Database error: ' . $e->getMessage());

  http_response_code(500);

  echo json_encode([
    "success" => false,
    "message" => "Unable to retrieve institutions."
  ]);
}

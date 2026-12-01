<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../../student/php/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $industryName = trim($_POST['industry'] ?? '');

  error_log("Received industry: " . $industryName);
  error_log("Request method: " . $_SERVER['REQUEST_METHOD']);


  if ($industryName === '') {
    http_response_code(400);

    echo json_encode([
      'success' => false,
      'message' => 'Invalid industry selection.'
    ]);

    exit();
  }

  try {
    $sql = 'SELECT 
              institution_id,
              name,
              location,
              address,
              email,
              phone,
              maximum_capacity,
              occupied_capacity,
              GREATEST(maximum_capacity - occupied_capacity, 0) AS available_capacity,
              status
            FROM institutions
            WHERE LOWER(TRIM(industry)) = LOWER(TRIM(:industry))
            ORDER BY name ASC';

    $statement = $pdo->prepare($sql);

    $statement->bindValue(':industry', $industryName, PDO::PARAM_STR);

    $statement->execute();

    $results = $statement->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
      'success' => true,
      'organizations' => $results
    ]);
  } catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());

    http_response_code(500);

    echo 'retrievalFailure';
  }
} else {
  http_response_code(500);

  echo json_encode([
    'success' => false,
    'message' => 'Invalid request method.'
  ]);

  exit();
}
?>
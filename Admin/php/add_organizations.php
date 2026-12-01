
<?php

session_start();

header('Content-Type: application/json');

require_once __DIR__ . '/../../student/php/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $institutionId = trim($_POST['institution_id'] ?? '');
  $name = trim($_POST['name'] ?? '');
  $industry = trim($_POST['industry'] ?? '');
  $location = trim($_POST['location'] ?? '');
  $address = trim($_POST['address'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $maximumCapacity = trim($_POST['capacity'] ?? '');

  if (
    $institutionId === '' ||
    $name === '' ||
    $industry === '' ||
    $location === '' ||
    $address === '' ||
    $email === '' ||
    $phone === ''
  ) {
    http_response_code(400);

    echo json_encode([
      'success' => false,
      'message' => 'All fields are required.'
    ]);

    exit();
  }

  if (
    strlen($institutionId) > 7 ||
    strlen($name) > 100 ||
    strlen($industry) > 100 ||
    strlen($location) > 100 ||
    strlen($address) > 100 ||
    strlen($email) > 100 ||
    strlen($phone) > 15
  ) {
    http_response_code(400);

    echo json_encode([
      'success' => false,
      'message' => 'One or more fields exceed the allowed length.'
    ]);

    exit();
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);

    echo json_encode([
      'success' => false,
      'message' => 'Please enter a valid email address.'
    ]);

    exit();
  }

  try {

    $sql = "INSERT INTO institutions(
              institution_id, 
              name, 
              industry, 
              location, 
              address, 
              email, 
              phone, 
              maximum_capacity,
              status)
            VALUES (
              :institution_id, 
              :name, 
              :industry, 
              :location, 
              :address, 
              :email, 
              :phone,
              :maximum_capacity, 
              'Active')";

    $statement = $pdo->prepare($sql);

    $statement->execute([
      ':institution_id' => $institutionId,
      ':name' => $name,
      ':industry' => $industry,
      ':location' => $location,
      ':address' => $address,
      ':email' => $email,
      ':phone' => $phone,
      ':maximum_capacity' => $maximumCapacity
    ]);

    echo json_encode([
      'success' => true,
      'message' => 'Organization added successfully.'
    ]);
  } catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
      'success' => false,
      'message' => 'Unable to add organization. Check whether the organization ID already exists.'
    ]);
  }
} else {
  http_response_code(405);

  echo json_encode([
    'success' => false,
    'message' => 'Invalid request method.'
  ]);

  exit();
}
?>
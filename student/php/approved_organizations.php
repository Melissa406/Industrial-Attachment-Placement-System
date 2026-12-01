<?php
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
  header('Location: ../html/login.html');
  exit();
}

require_once __DIR__ . '/db.php';

try {
  $email = $_SESSION['username'];

  $studentSql = 'SELECT registration_number
                 FROM applications
                 WHERE email = :email
                 LIMIT 1';

  $studentStatement = $pdo->prepare($studentSql);

  $studentStatement->execute([
    ':email' => $email
  ]);

  $student = $studentStatement->fetch(PDO::FETCH_ASSOC);

  if (!$student) {
    echo json_encode([
      'success' => false,
      'message' => 'Student application not found'
    ]);
    exit();
  }

  $registrationNumber = $student['registration_number'];

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $organizationId = filter_input(INPUT_POST, 'organization_id', FILTER_VALIDATE_INT);

    if (!$organizationId) {
      echo json_encode([
        'success' => false,
        'message' => 'Invalid organization selection'
      ]);
      exit();
    }

    try {

      $pdo->beginTransaction();

      $verifySql = "SELECT institution_id
                  FROM organization_application
                  WHERE organization_id = :organization_id
                  AND registration_number = :registration_number
                  AND application_status = 'approved'
                  FOR UPDATE";

      $verifyStatement = $pdo->prepare($verifySql);

      $verifyStatement->execute([
        ':organization_id' => $organizationId,
        ':registration_number' => $registrationNumber
      ]);

      $selectedOrganization = $verifyStatement->fetch(PDO::FETCH_ASSOC);

      if (!$selectedOrganization) {
        throw new Exception("The selected organization is not an approved application.");
      }

      $institutionId = $selectedOrganization['institution_id'];

      $existingSql = "SELECT placement_id
                    FROM student_placements
                    WHERE registration_number = :registration_number
                    FOR UPDATE";

      $existingStatement = $pdo->prepare($existingSql);

      $existingStatement->execute([
        ':registration_number' => $registrationNumber
      ]);

      if ($existingStatement->fetch()) {
        throw new Exception("You have already confirmed your final placement");
      }

      $capacitySql = "UPDATE institutions
                    SET occupied_capacity = occupied_capacity + 1
                    WHERE institution_id = :institution_id
                    AND occupied_capacity < maximum_capacity";

      $capacityStatement = $pdo->prepare($capacitySql);

      $capacityStatement->execute([
        ':institution_id' => $institutionId
      ]);

      if ($capacityStatement->rowCount() === 0) {
        throw new Exception(
          "The selected organization has no available capacity."
        );
      }


      $insertSql = "INSERT INTO student_placements
                  (
                     registration_number,
                     institution_id,
                     placement_status
                  ) VALUES (
                    :registration_number,
                    :institution_id,
                    'Confirmed'
                  )";

      $insertStatement = $pdo->prepare($insertSql);

      $insertStatement->execute([
        ':registration_number' => $registrationNumber,
        ':institution_id' => $institutionId
      ]);


      $withdrawSql = "UPDATE organization_application
                    SET application_status = 'withdrawn'
                    WHERE registration_number = :registration_number
                    AND organization_id <> :organization_id
                    AND application_status = 'approved'";

      $withdrawStatement = $pdo->prepare($withdrawSql);

      $withdrawStatement->execute([
        ':registration_number' => $registrationNumber,
        ':organization_id' => $organizationId
      ]);

      $pdo->commit();

      echo json_encode([
        'success' => true,
        'confirmed' => true,
        'message' => 'Your final placement has been confirmed successfully.'
      ]);

      exit();
    } catch (Throwable $e) {
      if ($pdo->inTransaction()) {
        $pdo->rollBack();
      }

      error_log('Placement confirmation error: ' . $e->getMessage());

      echo json_encode([
        'success' => false,
        'confirmed' => false,
        'message' => $e->getMessage()
      ]);

      exit();
    }
  }

  $checkSql = 'SELECT placement_id
               FROM student_placements
               WHERE registration_number = :registration_number';

  $checkStatement = $pdo->prepare($checkSql);

  $checkStatement->execute([
    ':registration_number' => $registrationNumber
  ]);

  if ($checkStatement->fetch()) {
    echo json_encode([
      'success' => true,
      'confirmed' => true,
      'organizations' => []
    ]);
    exit();
  }

  $approvedSql = "SELECT
                    a.registration_number,
                    o.organization_id,
                    o.institution_id,
                    i.name AS institution_name,
                    i.location,
                    i.industry
                  FROM applications a
                  INNER JOIN organization_application o
                    ON a.registration_number = o.registration_number
                  INNER JOIN institutions i
                    ON o.institution_id = i.institution_id
                  WHERE a.email = :email
                  AND o.application_status = 'approved'
                  ORDER BY i.name";

  $approvedStatement = $pdo->prepare($approvedSql);

  $approvedStatement->execute([
    ':email' => $email
  ]);

  $organizations = $approvedStatement->fetchAll(PDO::FETCH_ASSOC);

  $count = count($organizations);

  if ($count === 0) {
    echo json_encode([
      'success' => true,
      'confirmed' => false,
      'requires_selection' => false,
      'message' => 'No approved applications yet',
      'organizations' => []
    ]);
    exit();
  }

  if ($count === 1) {
    echo json_encode([
      'success' => true,
      'confirmed' => false,
      'requires_selection' => false,
      'auto_confirm' => true,
      'organizations' => $organizations
    ]);
    exit();
  } else {
    echo json_encode([
      'success' => true,
      'confirmed' => false,
      'requires_selection' => true,
      'organizations' => $organizations
    ]);
    exit();
  }
} catch (PDOException $e) {
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }

  error_log('Database error: ' . $e->getMessage());

  echo json_encode([
    'success' => false,
    'message' => 'A database error occurred while processing your placement.'
  ]);
}

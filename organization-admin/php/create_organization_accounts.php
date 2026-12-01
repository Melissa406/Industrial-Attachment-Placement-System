<?php

if (PHP_SAPI !== 'cli') {
  exit("This script can only run from the command line.");
}

require_once __DIR__ . '/../../student/php/db.php';

try {
  $sql = "SELECT institution_id, email, name
          FROM institutions
          WHERE email IS NOT NULL
          AND TRIM(email) <> ''
          ORDER BY institution_id";

  $statement = $pdo->query($sql);

  $organizations = $statement->fetchAll(PDO::FETCH_ASSOC);

  $privateDirectory = 'C:/Users/PC/Documents/projects/Final Project/IAPS-private';

  if (!is_dir($privateDirectory)) {
    mkdir($privateDirectory, 0700, true);
  }

  $csvPath = $privateDirectory . '/organization_credentials.csv';

  $file = fopen($csvPath, 'w');

  if (!$file) {
    throw new Exception("Unable to create credentials CSV file.");
  }

  fputcsv($file, [
    'Institution ID',
    'Username',
    'Name',
    'Temporary Password'
  ]);

  $pdo->beginTransaction();

  $created = 0;
  $skipped = 0;

  $insert = $pdo->prepare("
        INSERT INTO organization_admin
        (username, password, name, institution_id)
        VALUES (:username, :password, :name, :institution_id)
        ON CONFLICT DO NOTHING
        RETURNING institution_id
    ");

  foreach ($organizations as $organization) {

    $institutionId = $organization['institution_id'];
    $email = trim($organization['email']);
    $name = trim($organization['name']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $skipped++;
      continue;
    }

    $temporaryPassword = bin2hex(random_bytes(6));

    $hashedPassword = password_hash(
      $temporaryPassword,
      PASSWORD_DEFAULT
    );

    $insert->execute([
      'username' => $email,
      'password' => $hashedPassword,
      'name' => $name,
      'institution_id' => $institutionId
    ]);

    $result = $insert->fetchColumn();

    if ($result !== false) {

      fputcsv($file, [
        $institutionId,
        $email,
        $name,
        $temporaryPassword
      ]);

      $created++;
    } else {
      $skipped++;
    }
  }

  $pdo->commit();

  fclose($file);

  echo "Organization account generation completed.\n";
  echo "Accounts created: $created\n";
  echo "Accounts skipped: $skipped\n";
  echo "Credentials saved to: $csvPath\n";
} catch (Throwable $e) {

  if (isset($pdo) && $pdo->inTransaction()) {
    $pdo->rollBack();
  }

  if (isset($file) && is_resource($file)) {
    fclose($file);
  }

  echo "Error: " . $e->getMessage() . "\n";
}

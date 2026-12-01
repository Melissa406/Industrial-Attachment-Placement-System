<?php

require_once __DIR__ . "/db.php";

session_start();

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

  error_log("Unexpected request method: " . $_SERVER["REQUEST_METHOD"]);
  error_log("REQUEST METHOD: " . $_SERVER["REQUEST_METHOD"]);
  error_log("REQUEST URI: " . $_SERVER["REQUEST_URI"]);
  error_log("HTTP REFERER: " . ($_SERVER["HTTP_REFERER"] ?? "None"));

  echo json_encode([
    'success' => false,
    'message' => 'Invalid request method'
  ]);
  exit();
} else {

  $selectedInstitutions = json_decode($_POST['selected_institutions'] ?? '[]', true);

  if (!is_array($selectedInstitutions) || count($selectedInstitutions) !== 3 || count(array_unique($selectedInstitutions)) !== 3) {
    throw new RuntimeException('Please select exactly three institutions.');
  }

  $selectedInstitutions = array_map(fn($institutionId) => trim((string)$institutionId), $selectedInstitutions);

  $RegNo = trim($_POST['regNO']);
  $first_name = trim($_POST['fname']);
  $middle_name = trim($_POST['middle_name']);
  $surname = trim($_POST['surname']);
  $email = strtolower(trim($_POST['email'] ?? ''));

  $loggedInEmail = strtolower(trim($_SESSION['username'] ?? ''));

  if (empty($loggedInEmail) || $email !== $loggedInEmail) {
    throw new RuntimeException('The submitted email does not match your logged-in account.');
  }

  $phone = trim($_POST['phone']);
  $institution = trim($_POST['institution']);
  $department = trim($_POST['department']);
  $course = trim($_POST['course']);
  $year_of_study = trim($_POST['year_of_study']);
  $attachment_duration = trim($_POST['attachment_duration']);
  $preferred_work_arrangement = trim($_POST['preferred_work_arrangement']);
  $skillName = trim($_POST['skillName']);
  $proficiency_level = trim($_POST['proficiency_level']);
  $attachment_role = trim($_POST['attachment_role']);

  $technicalSkills = array_filter(
    array_map("trim", explode(",", $skillName)),
    fn($skill) => $skill !== ""
  );


  function validateDocuments($file, $allowedMimes)
  {
    if (!isset($file) || !is_array($file)) {
      throw new RuntimeException("A required document is missing");
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
      throw new RuntimeException("Document upload failed. Please try again");
    }

    if ($file['size'] <= 0 || $file['size'] > 5 * 1024 * 1024) {
      throw new RuntimeException("File must be between 1 btye and 5 MB");
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    $allowedExtensions = [
      'pdf' => ['application/pdf'],
      'doc' => ['application/msword'],
      'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document']
    ];

    if (!isset($allowedExtensions[$extension])) {
      throw new RuntimeException(("only PDF, DOC and DOCX documents are allowed"));
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!in_array($mime, $allowedExtensions[$extension], true) || !in_array($mime, $allowedMimes, true)) {
      throw new RuntimeException("The uploaded document is invalid.");
    }

    return $extension;
  }

  $cv = $_FILES['cv-file'];
  $letterFile = $_FILES['letter-file'];

  $allowedMimes = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
  ];

  $cvExtension = validateDocuments($cv, $allowedMimes);
  $letterExtension = validateDocuments($letterFile, $allowedMimes);

  $uploadDirectory = 'C:\Users\PC\Documents\projects\Final Project\private_uploads';

  if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0700, true) && !is_dir($uploadDirectory)) {
    throw new RuntimeException('Could not create upload directory');
  }

  $cvFilename = bin2hex(random_bytes(16)) . '.' . $cvExtension;
  $letterFilename = bin2hex(random_bytes(16)) . '.' . $letterExtension;

  $cvDestination = $uploadDirectory . '/' . $cvFilename;
  $letterDestination = $uploadDirectory . '/' .  $letterFilename;

  $cvSaved = false;
  $letterSaved = false;

  try {
    if (!move_uploaded_file($cv['tmp_name'], $cvDestination)) {
      throw new RuntimeException("Could not save the cv");
    }
    $cvSaved = true;

    if (!move_uploaded_file($letterFile['tmp_name'], $letterDestination)) {
      throw new RuntimeException("Could not save the attachment letter");
    }
    $letterSaved = true;


    $pdo->beginTransaction();

    $settingsSql = 'SELECT opening_date, closing_date
                    FROM application_settings
                    WHERE setting_id = 1';

    $settingsStatement = $pdo->query($settingsSql);
    $settings = $settingsStatement->fetch(PDO::FETCH_ASSOC);

    if (!$settings) {
      throw new RuntimeException('Application dates have not been configured.');
    }

    $timezone = new DateTimeZone('Africa/Nairobi');
    $today = new DateTimeImmutable('now', $timezone);

    $closingDate = new DateTimeImmutable(
      $settings['closing_date'],
      $timezone
    );

    if (!empty($settings['opening_date'])) {
      $openingDate = new DateTimeImmutable(
        $settings['opening_date'],
        $timezone
      );

      if ($today < $openingDate) {
        throw new RuntimeException('Applications have not opened yet.');
      }
    }

    if ($today >= $closingDate) {
      throw new RuntimeException('The application deadline has passed.');
    }

    $existingSql = 'SELECT registration_number,
                       cv_path,
                       attachment_letter_path
                FROM applications
                WHERE registration_number = :registration_number
                AND email = :email
                FOR UPDATE';

    $existingStatement = $pdo->prepare($existingSql);

    $existingStatement->execute([
      ':registration_number' => $RegNo,
      ':email' => $loggedInEmail
    ]);

    $existingApplication = $existingStatement->fetch(PDO::FETCH_ASSOC);

    $isReapplication = (bool)$existingApplication;


    $placementSql = 'SELECT placement_id
                     FROM student_placements
                     WHERE registration_number = :registration_number AND confirmed_at IS NOT NULL
                     LIMIT 1';

    $placementStatement = $pdo->prepare($placementSql);

    $placementStatement->execute([
      ':registration_number' => $RegNo
    ]);

    if ($placementStatement->fetch(PDO::FETCH_ASSOC)) {
      throw new RuntimeException(
        'You already have a confirmed attachment placement.'
      );
    }

    if ($isReapplication) {

      $previousRoundSql = 'SELECT round_id
                         FROM application_rounds
                         WHERE registration_number = :registration_number
                         ORDER BY round_id DESC
                         LIMIT 1';

      $previousRoundStatement = $pdo->prepare($previousRoundSql);

      $previousRoundStatement->execute([
        ':registration_number' => $RegNo
      ]);

      $previousRoundId = $previousRoundStatement->fetchColumn();

      if (!$previousRoundId) {
        throw new RuntimeException('Previous application round not found.');
      }

      $decisionSql = 'SELECT application_status
                    FROM organization_application
                    WHERE round_id = :round_id';

      $decisionStatement = $pdo->prepare($decisionSql);

      $decisionStatement->execute([
        ':round_id' => $previousRoundId
      ]);

      $previousDecisions = $decisionStatement->fetchAll(PDO::FETCH_COLUMN);

      if (count($previousDecisions) !== 3) {
        throw new RuntimeException(
          'Your previous application does not have three organization decisions.'
        );
      }

      foreach ($previousDecisions as $decision) {
        if (strtolower(trim($decision)) !== 'rejected') {
          throw new RuntimeException(
            'You can only reapply after all three organizations reject your application.'
          );
        }
      }
    }


    $placeholders = implode(',', array_fill(0, count($selectedInstitutions), '?'));


    $capacitySql = "SELECT 
                      institution_id, 
                      name, 
                      maximum_capacity,
                      occupied_capacity, 
                      status
        FROM institutions
        WHERE institution_id IN ($placeholders)
        FOR UPDATE";

    $capacityStatement = $pdo->prepare($capacitySql);

    $capacityStatement->execute($selectedInstitutions);

    $organizations = $capacityStatement->fetchAll();

    if (count($organizations) !== 3) {
      throw new RuntimeException('One or more selected organizations could not be found');
    }

    foreach ($organizations as $organization) {
      if ($organization['status'] != 'Active') {
        throw new RuntimeException('One of your organizations is not active');
      }

      if ((int)$organization['occupied_capacity'] >= (int)$organization['maximum_capacity']) {
        throw new RuntimeException('One of your selected organizations has no available positions');
      }
    }

    $universitySql = 'INSERT INTO universities (university_name) 
                      VALUES (:university_name) 
                      ON CONFLICT (university_name) DO NOTHING';

    $universityStatement = $pdo->prepare($universitySql);

    $universityStatement->execute([
      ':university_name' => $institution
    ]);

    $universities = $universityStatement->fetch(PDO::FETCH_ASSOC);

    if (!$isReapplication) {

      $sql = 'INSERT INTO applications(
              registration_number,
              first_name,
              middle_name,
              surname,
              email,
              phone,
              institution_name,
              department,
              course_name,
              year_of_study,
              attachment_duration,
              preferred_work_arrangement,
              proficiency_level,
              preferred_attachment_role,
              cv_path,
              attachment_letter_path
              ) VALUES (
              :Registration_number,
              :first_name,
              :middle_name,
              :surname,
              :email,
              :phone,
              :institution_name,
              :department,
              :course_name,
              :year_of_study,
              :attachment_duration,
              :preferred_work_arrangement,
              :proficiency_level,
              :preferred_attachment_role,
              :cv_path,
              :attachment_letter_path
              )RETURNING registration_number';

      $statement = $pdo->prepare($sql);
      $statement->execute([
        'Registration_number' => $RegNo,
        'first_name' => $first_name,
        'middle_name' => $middle_name,
        'surname' => $surname,
        'email' => $email,
        'phone' => $phone,
        'institution_name' => $institution,
        'department' => $department,
        'course_name' => $course,
        'year_of_study' => $year_of_study,
        'attachment_duration' => $attachment_duration,
        'preferred_work_arrangement' => $preferred_work_arrangement,
        'proficiency_level' => $proficiency_level,
        'preferred_attachment_role' => $attachment_role,
        'cv_path' => $cvFilename,
        'attachment_letter_path' => $letterFilename
      ]);

      $registrationNo = $statement->fetchColumn();
    } else {
      $registrationNo = $existingApplication['registration_number'];

      $updateSql = 'UPDATE applications
                  SET first_name = :first_name,
                      middle_name = :middle_name,
                      surname = :surname,
                      phone = :phone,
                      institution_name = :institution_name,
                      department = :department,
                      course_name = :course_name,
                      year_of_study = :year_of_study,
                      attachment_duration = :attachment_duration,
                      preferred_work_arrangement = :preferred_work_arrangement,
                      proficiency_level = :proficiency_level,
                      preferred_attachment_role = :preferred_attachment_role,
                      cv_path = :cv_path,
                      attachment_letter_path = :letter_path
                  WHERE registration_number = :registration_number';

      $updateStatement = $pdo->prepare($updateSql);

      $updateStatement->execute([
        ':first_name' => $first_name,
        ':middle_name' => $middle_name,
        ':surname' => $surname,
        ':phone' => $phone,
        ':institution_name' => $institution,
        ':department' => $department,
        ':course_name' => $course,
        ':year_of_study' => $year_of_study,
        ':attachment_duration' => $attachment_duration,
        ':preferred_work_arrangement' => $preferred_work_arrangement,
        ':proficiency_level' => $proficiency_level,
        ':preferred_attachment_role' => $attachment_role,
        ':cv_path' => $cvFilename,
        ':letter_path' => $letterFilename,
        ':registration_number' => $registrationNo
      ]);
    }

    $roundSql = 'INSERT INTO application_rounds 
             (
                 registration_number
             ) VALUES (
                 :registration_number
             )
             RETURNING round_id';

    $roundStatement = $pdo->prepare($roundSql);

    $roundStatement->execute([
      ':registration_number' => $registrationNo
    ]);

    $roundId = $roundStatement->fetchColumn();

    $deleteSkillsSql = 'DELETE FROM applicant_skills
                    WHERE registration_number = :registration_number';

    $deleteSkillsStatement = $pdo->prepare($deleteSkillsSql);

    $deleteSkillsStatement->execute([
      ':registration_number' => $registrationNo
    ]);


    $skillSql = 'INSERT INTO applicant_skills(
                    registration_number,
                    skill_name
                    ) VALUES (
                    :registration_number,
                    :skill_name
                    )';

    $skillStatement = $pdo->prepare($skillSql);

    foreach ($technicalSkills as $skill) {
      $skillStatement->execute([
        'registration_number' => $registrationNo,
        'skill_name' => $skill
      ]);
    }

    $institutionSql = 'INSERT INTO organization_application(
                           registration_number,
                           institution_id,
                           round_id
                          ) VALUES (
                          :registration_number,
                          :institution_id,
                          :round_id
                          )';

    $institutionStatement = $pdo->prepare($institutionSql);

    foreach ($selectedInstitutions as $institutionId) {
      $institutionStatement->execute([
        ':registration_number' => $registrationNo,
        ':institution_id' => $institutionId,
        ':round_id' => $roundId
      ]);
    }

    $pdo->commit();

    echo json_encode([
      'success' => true,
      'message' => 'your application has been submitted successfully'
    ]);
    exit();
  } catch (Throwable $e) {
    if ($pdo->inTransaction()) {
      $pdo->rollBack();
    }

    if ($cvSaved && file_exists($cvDestination)) {
      unlink($cvDestination);
    }

    if ($letterSaved && file_exists($letterDestination)) {
      unlink($letterDestination);
    }

    error_log($e->getMessage());

    $message = $e->getMessage();

    if ($e->getMessage() === 'NO_AVAILABLE_CAPACITY') {

      http_response_code(409);

      echo json_encode([
        "success" => false,
        "message" => "This organization has no available attachment positions."
      ]);
    } else {

      http_response_code(500);

      echo json_encode([
        "success" => false,
        "message" => "Your application could not be saved. Please try again."
      ]);
    }
  }
}

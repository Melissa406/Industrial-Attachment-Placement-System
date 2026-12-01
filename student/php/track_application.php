<?php

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
  http_response_code(401);

  echo json_encode([
    'success' => false,
    'message' => 'Please log in to view your application.'
  ]);

  exit();
}

require_once __DIR__ . '/db.php';

try {
  $email = $_SESSION['username'];

  $studentSql = 'SELECT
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
            preferred_attachment_role,
            submitted_at
          FROM applications 
          WHERE email = :email
          ORDER BY submitted_at DESC
          LIMIT 1';

  $studentStatement = $pdo->prepare($studentSql);

  $studentStatement->bindValue(':email', $email, PDO::PARAM_STR);

  $studentStatement->execute();

  $student = $studentStatement->fetch(PDO::FETCH_ASSOC);

  if (!$student) {

    echo json_encode([
      'success' => false,
      'message' => 'You have not submitted an attachment application yet.'
    ]);

    exit();
  }

  $registrationNumber = $student['registration_number'];


  $roundSql = 'SELECT round_id, submitted_at
              FROM application_rounds
              WHERE registration_number = :registration_number
              ORDER BY round_id DESC
              LIMIT 1';

  $roundStatement = $pdo->prepare($roundSql);

  $roundStatement->execute([
    ':registration_number' => $registrationNumber
  ]);

  $round = $roundStatement->fetch(PDO::FETCH_ASSOC);

  if (!$round) {
    echo json_encode([
      'success' => false,
      'message' => 'No application round was found.'
    ]);

    exit();
  }

  $roundId = $round['round_id'];

  $placementSql = "SELECT
                    sp.placement_id,
                    sp.institution_id,
                    sp.placement_status,
                    i.name AS placement_name
                 FROM student_placements sp
                 LEFT JOIN institutions i
                    ON sp.institution_id = i.institution_id
                 WHERE sp.registration_number = :registration_number
                 AND sp.placement_status = 'Confirmed'
                 LIMIT 1";

  $placementStatement = $pdo->prepare($placementSql);

  $placementStatement->execute([
    ':registration_number' => $registrationNumber
  ]);

  $placement = $placementStatement->fetch(PDO::FETCH_ASSOC);

  $placementConfirmed = $placement !== false;

  $student['submitted_at'] = $round['submitted_at'];


  $organizationSql = 'SELECT
                        o.organization_id,
                        o.institution_id,
                        o.application_status,
                        o.reviewed_at,
                        o.decision_reason,
                        i.name AS organization_name,
                        i.industry
                      FROM organization_application o
                      LEFT JOIN institutions i
                      ON o.institution_id = i.institution_id
                      WHERE o.round_id = :round_id
                      ORDER BY o.institution_id DESC';

  $organizationStatement = $pdo->prepare($organizationSql);

  $organizationStatement->execute([
    ':round_id' => $roundId
  ]);

  $organizations = $organizationStatement->fetchAll(PDO::FETCH_ASSOC);


  $allRejected = count($organizations) === 3;

  if ($allRejected) {
    foreach ($organizations as $organization) {
      if (strtolower($organization['application_status']) !== 'rejected') {
        $allRejected = false;
        break;
      }
    }
  }

  $settingsSql = 'SELECT opening_date, closing_date
                  FROM application_settings
                  WHERE setting_id = 1';

  $settingsStatement = $pdo->query($settingsSql);

  $settings = $settingsStatement->fetch(PDO::FETCH_ASSOC);

  $deadlineOpen = false;
  $applicationsOpened = false;
  $canReapply = false;

  if ($settings) {

    $timezone = new DateTimeZone('Africa/Nairobi');

    $today = new DateTimeImmutable('now', $timezone);

    $closingDate = new DateTimeImmutable(
      $settings['closing_date'],
      $timezone
    );

    $applicationsOpened = empty($settings['opening_date']);

    if (!empty($settings['opening_date'])) {

      $openingDate = new DateTimeImmutable(
        $settings['opening_date'],
        $timezone
      );

      $applicationsOpened = $today >= $openingDate;
    }

    $deadlineOpen = $today < $closingDate;

    $canReapply = $allRejected && $applicationsOpened && $deadlineOpen;
  }


  echo json_encode([
    'success' => true,
    'student' => $student,
    'round_id' => $roundId,
    'organizations' => $organizations,
    'deadline_open' => $deadlineOpen,
    'can_reapply' => $canReapply,
    'all_rejected' => $allRejected,
    'placement_confirmed' => $placementConfirmed,
    'placement' => $placement
  ]);
} catch (PDOException $e) {
  error_log('Error: ' . $e->getMessage());

  echo json_encode([
    'success' => false,
    'message' => 'Unable to retrieve your application details.'
  ]);
}

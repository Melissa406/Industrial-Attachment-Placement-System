<?php
session_start();

if (!isset($_SESSION['username'])) {
  header('Location: ../html/login.html');
  exit();
}

require_once __DIR__ . '/../../student/php/db.php';

$registrationNumber = trim($_GET['registration_number'] ?? '');

if ($registrationNumber === '') {
  exit('Invalid application reference.');
}

$sql = "
    SELECT
        a.*,
        (
        SELECT STRING_AGG(i.name || '(' || o.application_status || ')', ', '
        ORDER BY i.name)
    FROM organization_application o
    INNER JOIN institutions i
        ON o.institution_id = i.institution_id
    WHERE o.registration_number = a.registration_number
    AND o.round_id = (
         SELECT MAX(o2.round_id)
          FROM organization_application o2
          WHERE o2.registration_number = a.registration_number
          )
    ) AS organization_details,
    (SELECT STRING_AGG(DISTINCT o.application_status, ', ')
     FROM organization_application o
     WHERE o.registration_number = a.registration_number
     AND o.round_id = (
         SELECT MAX(o2.round_id)
         FROM organization_application o2
         WHERE o2.registration_number = a.registration_number
     )) AS application_status
    FROM applications a
    WHERE a.registration_number = :registration_number
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
  ':registration_number' => $registrationNumber
]);

$application = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$application) {
  exit('Application not found.');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Details</title>
  <link rel="stylesheet" href="../../styles/application.css" type="text/css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <div class="application-details-container">

    <h2>Application Details</h2>

    <h3>Student Information</h3>

    <p><strong>Registration Number:</strong>
      <?= htmlspecialchars($application['registration_number']) ?></p>

    <p><strong>Full Name:</strong>
      <?= htmlspecialchars(
        $application['first_name'] . ' ' .
          $application['middle_name'] . ' ' .
          $application['surname']
      ) ?></p>

    <p><strong>Email:</strong>
      <?= htmlspecialchars($application['email']) ?></p>

    <p><strong>Phone:</strong>
      <?= htmlspecialchars($application['phone']) ?></p>

    <h3>University Information</h3>

    <p><strong>University:</strong>
      <?= htmlspecialchars($application['institution_name']) ?></p>

    <p><strong>Department:</strong>
      <?= htmlspecialchars($application['department']) ?></p>

    <p><strong>Course:</strong>
      <?= htmlspecialchars($application['course_name'] ?? '') ?></p>

    <p><strong>Year of Study:</strong>
      <?= htmlspecialchars($application['year_of_study']) ?></p>

    <h3>Attachment Preferences</h3>

    <p><strong>Organization:</strong>
      <?= htmlspecialchars($application['organization_details']) ?></p>

    <p><strong>Duration:</strong>
      <?= htmlspecialchars($application['attachment_duration']) ?></p>

    <p><strong>Work Arrangement:</strong>
      <?= htmlspecialchars($application['preferred_work_arrangement']) ?></p>

    <p><strong>Proficiency Level:</strong>
      <?= htmlspecialchars($application['proficiency_level']) ?></p>

    <p><strong>Preferred Role:</strong>
      <?= htmlspecialchars($application['preferred_attachment_role']) ?></p>

    <h3>Application Status</h3>

    <p>
      <strong>Application Status:</strong>
      <span class="status-badge ">
        <?= htmlspecialchars($application['application_status']) ?>
      </span>
    </p>

    <p><strong>Submitted At:</strong>
      <?= htmlspecialchars(date(
        'd M Y, h:i A',
        strtotime($application['submitted_at'])
      )) ?></p>

    <h3>Submitted Documents</h3>

    <p>
      <strong>CV:</strong>
      <a href="../../private_uploads/<?= htmlspecialchars($application['cv_path']) ?>"
        target="_blank" rel="noopener">
        View CV
      </a>
    </p>

    <p>
      <strong>Attachment Letter:</strong>
      <a href="../../private_uploads/<?= htmlspecialchars($application['attachment_letter_path']) ?>"
        target="_blank" rel="noopener">
        View Attachment Letter
      </a>
    </p>

    <a href="application_management.php" class="back-button">
      Back to Applications
    </a>

  </div>

</body>

</html>
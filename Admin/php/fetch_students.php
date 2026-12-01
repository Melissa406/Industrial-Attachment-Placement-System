<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../../student/php/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $universityId = $_POST['university_id'] ?? '';

  if (!ctype_digit((string) $universityId) || (int)$universityId <= 0) {
    http_response_code(400);

    echo json_encode([
      'success' => false,
      'message' => 'Invalid university selection.'
    ]);

    exit();
  }

  try {
    $StudentSql = 'SELECT 
          a.registration_number,
          a.first_name,
          a.surname,
          a.email,
          a.phone,
          a.course_name,
          a.year_of_study

        FROM applications a
        INNER JOIN universities u
        ON a.institution_name = u.university_name
        WHERE u.university_id = :university_id
        ORDER BY a.first_name ASC';

    $StudentStatement = $pdo->prepare($StudentSql);

    $StudentStatement->bindValue(':university_id', (int)$universityId, PDO::PARAM_INT);

    $StudentStatement->execute();

    $results = $StudentStatement->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
      'success' => true,
      'students' => $results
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
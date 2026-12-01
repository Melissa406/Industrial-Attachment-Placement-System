<?php
session_start();

if (!isset($_SESSION['username'])) {
  header('location: ../html/login.html');
  exit();
}

require_once __DIR__ . '/../../student/php/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $registrationNumber = trim($_POST['registration_number']);
  $firstName = trim($_POST['first_name']);
  $middleName = trim($_POST['middle_name']);
  $surname = trim($_POST['surname']);
  $email = trim($_POST['email']);
  $phone =  trim($_POST['phone']);
  $institutionName = trim($_POST['institution_name']);
  $department = trim($_POST['department']);
  $courseName = trim($_POST['course_name']);
  $yearOfStudy = trim($_POST['year_of_study']);

  if (
    $registrationNumber === '' ||
    $firstName === '' ||
    $middleName === '' ||
    $surname === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $email === '' ||
    $phone === '' ||
    $institutionName === '' ||
    $department === '' ||
    $courseName === '' ||
    !filter_var($yearOfStudy, FILTER_VALIDATE_INT)
  ) {
    exit("Please provide valid student information.");
  }

  try {
    $sql = 'UPDATE applications
            SET first_name = :first_name,
                middle_name = :middle_name,
                surname = :surname,
                email = :email,
                phone = :phone,
                institution_name = :institution_name,
                department = :department,
                course_name = :course_name,
                year_of_study = :year_of_study
            WHERE registration_number = :registration_number';

    $statement = $pdo->prepare($sql);

    $statement->execute([
      ':first_name' => $firstName,
      ':middle_name' => $middleName,
      ':surname' => $surname,
      ':email' => $email,
      ':phone' => $phone,
      ':institution_name' => $institutionName,
      ':department' => $department,
      ':course_name' => $courseName,
      ':year_of_study' => $yearOfStudy,
      ':registration_number' => $registrationNumber
    ]);

    if ($statement->rowCount() > 0) {
      echo 'success';
      exit();
    } else {
      $check = $pdo->prepare(
        'SELECT 1 FROM applications
         WHERE registration_number = :registration_number'
      );

      $check->execute([
        ':registration_number' => $registrationNumber
      ]);

      echo $check->fetchColumn() ? "success" : "failure";
      exit();
    }
  } catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "Database error";
    exit();
  }
} else {
  header("Location: students.php");
  exit();
}

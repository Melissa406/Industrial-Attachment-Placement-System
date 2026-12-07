<?php

session_start();

if (!isset($_SESSION['username'])) {
  header('location: ../html/login.html');
  exit();
}

require_once __DIR__ . '/../../student/php/db.php';

$registrationNumber = $_GET['registration_number'] ?? '';

if ($registrationNumber === '') {
  exit('registration number is required');
}

$sql = 'SELECT
           registration_number,
           first_name,
           middle_name,
           surname,
           email,
           phone,
           institution_name,
           department,
           course_name,
           year_of_study
        FROM applications
        WHERE registration_number = :registration_number';

$statement = $pdo->prepare($sql);

$statement->bindValue(':registration_number', $registrationNumber, PDO::PARAM_STR);

$statement->execute();

$student = $statement->fetch(PDO::FETCH_ASSOC);

if (!$student) {
  exit('student does not exist');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Student</title>
  <link rel="stylesheet" href="../../styles/students.css" type="text/css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>
  <div class="student-page">

    <h1 class="form-header">Edit Student Information</h1>

    <form action="update_students.php" method="POST" id="edit-students-form" class="edit-students">

      <div class="success_message" hidden></div>

      <input type="hidden" name="registration_number" value="<?= htmlspecialchars($student['registration_number']); ?>">

      <label for="first_name">First Name: </label>
      <input type="text" name="first_name" value="<?= htmlspecialchars($student['first_name']); ?>" id="fname">
      <div class="error" id="fname-error"></div>

      <label for="middle_name">Middle Name: </label>
      <input type="text" name="middle_name" value="<?= htmlspecialchars($student['middle_name']); ?>" id="middle_name">
      <div class="error" id="middle_name-error"></div>

      <label for="surname">Surname: </label>
      <input type="text" name="surname" value="<?= htmlspecialchars($student['surname']); ?>" id="surname">
      <div class="error" id="surname-error"></div>

      <label for="email">Email: </label>
      <input type="email" name="email" value="<?= htmlspecialchars($student['email']); ?>" id="email">
      <div class="error" id="email-error"></div>

      <label for="phone">Phone: </label>
      <input type="tel" name="phone" value="<?= htmlspecialchars($student['phone']); ?>" id="phone">
      <div class="error" id="phone-error"></div>

      <label for="institution_name">Institution Name: </label>
      <input type="text" name="institution_name" value="<?= htmlspecialchars($student['institution_name']); ?>" id="institution">
      <div class="error" id="institution-error"></div>

      <label for="department">Department: </label>
      <input type="text" name="department" value="<?= htmlspecialchars($student['department']); ?>" id="department">
      <div class="error" id="department-error"></div>

      <label for="course_name">Course Name: </label>
      <input type="text" name="course_name" value="<?= htmlspecialchars($student['course_name']); ?>" id="course">
      <div class="error" id="course-error"></div>

      <label for="year_of_study">Year of Study: </label>
      <input type="number" name="year_of_study" value="<?= htmlspecialchars((string)$student['year_of_study']); ?>" min="1" max="7" id="year_of_study">
      <div class="error" id="year_of_study-error"></div>

      <button type="submit" id="updateButton" class="update-btn">Update Student</button>
      <a href="students.php" class="clear-btn">Cancel</a>
    </form>

  </div>

  <script type="module" src="../../scripts/students.js"></script>
</body>

</html>
<?php

require_once __DIR__ . '/../../student/php/db.php';

session_start();

$universitySql = 'SELECT 
                    university_id,
                    university_name
                  FROM universities
                  ORDER BY university_name ASC';

$universityStatement = $pdo->query($universitySql);

$universities = $universityStatement->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Results</title>
  <link rel="stylesheet" href="../../styles/students.css" type="text/css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <div class="student-container">

    <div class="page-heading">
      <h2>Student Results</h2>
      <p>View and manage students registered under each university.</p>
    </div>

    <div class="universities">

      <label for="Universities" class="university-label">University: </label>

      <select name="student_search" id="student-search" class="studentSearch">
        <option value="">-- Select a School --</option>
        <?php if (!empty($universities)): ?>

          <?php foreach ($universities as $university): ?>
            <option value="<?php echo htmlspecialchars($university['university_id']); ?>">
              <?php echo htmlspecialchars($university['university_name']); ?>
            </option>
          <?php endforeach; ?>

        <?php else: ?>
          <option value="" disabled>
            No Universities Found
          </option>
        <?php endif; ?>
      </select>

    </div>

    <div class="students">
      <h2 id="university-heading" class="universityHeading">Students under selected university</h2>

      <div id="student-results" class="student-table">
        <p>Please select a university to view its students</p>
      </div>

    </div>
  </div>
  <script type="module" src="../../scripts/students.js"></script>
</body>

</html>
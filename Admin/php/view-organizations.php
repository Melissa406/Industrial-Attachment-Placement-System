<?php

session_start();

if (!isset($_SESSION['username'])) {
  header('location: ../html/login.html');
  exit();
}

require_once __DIR__ . '/../../student/php/db.php';

try {
  $sql = 'SELECT DISTINCT
            industry
          FROM institutions
          ORDER BY industry ASC';

  $statement = $pdo->query($sql);

  $industries = $statement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  error_log('Database error: ' . $e->getMessage());
  $organizations = [];
  $error = 'Unable to retrieve organizations';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Organizations</title>
  <link rel="stylesheet" href="../../styles/students.css" type="text/css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>
  <div class="organization-container">
    <h1>Organization Management</h1>

    <?php
    if (isset($error)): ?>
      <p class="error-message">
        <?= htmlspecialchars($error); ?>
      </p>
    <?php endif ?>

    <div class="organization-header">
      <h2>Registered Organizations</h2>
    </div>

    <div class="industry-container">

      <label for="industry">Industry: </label>
      <select name="industry-search" class='industry-type' id='industryType'>
        <option value="">-- select an industry --</option>

        <?php if (!empty($industries)): ?>
          <?php foreach ($industries as $industry): ?>

            <option value="<?php echo htmlspecialchars($industry['industry']); ?>">
              <?php echo htmlspecialchars($industry['industry']); ?>
            </option>

          <?php endforeach; ?>
        <?php endif; ?>
      </select>
    </div>

    <div class="organizations">

      <h2 id="organization-heading">Organizations under selected industry</h2>

      <div class="organization-table" id="organization-results">
        <p>Please select an industry to view organizations</p>
      </div>

    </div>

  </div>

  <script type="module" src="../../scripts/organizations.js"></script>
</body>

</html>
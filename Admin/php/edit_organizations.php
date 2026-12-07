<?php
session_start();

require_once __DIR__ . '/../../student/php/db.php';

if (!isset($_SESSION['username'])) {
  header('location: ../html/login.html');
  exit();
}

$institutionId = $_GET['institution_id'] ?? '';

if (empty($institutionId)) {
  die("Organization ID was not provided.");
}

try {
  $sql = 'SELECT *
          FROM institutions
          WHERE institution_id = :institution_id';

  $statement = $pdo->prepare($sql);

  $statement->execute([
    ':institution_id' => $institutionId
  ]);

  $institution = $statement->fetch(PDO::FETCH_ASSOC);

  if (!$institution) {
    die('Organization not found');
  }
} catch (PDOException $e) {
  error_log('Database error: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Organization</title>
  <link rel="stylesheet" href="../../styles/students.css" type="text/css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <main class="organization-container">

    <h1>Edit Organization</h1>
    <p class="page-description">Update the organization's information below.</p>

    <div class="organization-form">

      <h3>Organization Details</h3>

      <form action="update_organizations.php" method="POST" id="edit-organization-form">

        <input type="hidden"
          name="institution_id"
          value="<?= htmlspecialchars($institution['institution_id']) ?>">

        <div class="form-group">
          <label>Organization Name</label>
          <input type="text"
            name="name"
            value="<?= htmlspecialchars($institution['name']) ?>"
            required>
        </div>

        <div class="form-group">
          <label>Industry</label>
          <input type="text"
            name="industry"
            value="<?= htmlspecialchars($institution['industry']) ?>"
            required>
        </div>

        <div class="form-group">
          <label>Location</label>
          <input type="text"
            name="location"
            value="<?= htmlspecialchars($institution['location']) ?>"
            required>
        </div>

        <div class="form-group">
          <label>Physical Address</label>
          <input type="text"
            name="address"
            value="<?= htmlspecialchars($institution['address']) ?>"
            required>
        </div>

        <div class="form-group">
          <label>Email</label>
          <input type="email"
            name="email"
            value="<?= htmlspecialchars($institution['email']) ?>"
            required>
        </div>

        <div class="form-group">
          <label>Phone Number</label>
          <input type="text"
            name="phone"
            value="<?= htmlspecialchars($institution['phone']) ?>"
            required>
        </div>

        <div class="form-group">
          <label>Maximum Capacity</label>
          <input type="number"
            name="maximum_capacity"
            value="<?= htmlspecialchars($institution['maximum_capacity']) ?>"
            min="0"
            required>
        </div>

        <div class="form-actions">
          <button type="submit" class="save-button">Save Changes</button>

          <button type="reset" class="cancel-button">
            Cancel
          </button>
        </div>

      </form>

    </div>

  </main>

</body>

</html>
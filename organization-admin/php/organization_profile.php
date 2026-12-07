<?php
session_start();

require_once __DIR__ . '/../../student/php/db.php';

if (!isset($_SESSION['institution_id'])) {
  header('Location: ../html/login.html');
  exit();
}

$institution_id = $_SESSION['institution_id'];

$error = '';
$success = '';

if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (isset($_SESSION['flash_message'])) {
  $success = $_SESSION['flash_message'];
  unset($_SESSION['flash_message']);
}

try {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $submittedToken)) {

      $error = "Invalid request. Please try again.";
    } else {

      $name = trim($_POST['name'] ?? '');
      $industry = trim($_POST['industry'] ?? '');
      $location = trim($_POST['location'] ?? '');
      $address = trim($_POST['address'] ?? '');
      $email = trim($_POST['email'] ?? '');
      $phone = trim($_POST['phone'] ?? '');
      $capacity = trim($_POST['capacity'] ?? '');

      if ($name === '') {

        $error = "Organization name is required.";
      } elseif (
        $email !== '' &&
        !filter_var($email, FILTER_VALIDATE_EMAIL)
      ) {

        $error = "Please enter a valid email address.";
      } else {

        $updateSql = "UPDATE institutions
                              SET name = :name,
                                  industry = :industry,
                                  location = :location,
                                  address = :address,
                                  email = :email,
                                  phone = :phone,
                                  maximum_capacity = :capacity
                              WHERE institution_id = :institution_id";

        $updateStatement = $pdo->prepare($updateSql);

        $updateStatement->execute([
          ':name' => $name,
          ':industry' => $industry,
          ':location' => $location,
          ':address' => $address,
          ':email' => $email,
          ':phone' => $phone,
          ':institution_id' => $institution_id,
          ':capacity' => $capacity
        ]);

        $_SESSION['flash_message'] =
          "Organization profile updated successfully.";

        header('Location: organization_profile.php');
        exit();
      }
    }
  }

  $sql = "SELECT
                institution_id,
                name,
                industry,
                location,
                address,
                email,
                phone,
                maximum_capacity,
                occupied_capacity,
                status
            FROM institutions
            WHERE institution_id = :institution_id";

  $statement = $pdo->prepare($sql);

  $statement->execute([
    ':institution_id' => $institution_id
  ]);

  $organization = $statement->fetch(PDO::FETCH_ASSOC);

  if (!$organization) {
    http_response_code(404);
    die("Organization not found.");
  }
} catch (PDOException $e) {

  error_log('Organization profile error: ' . $e->getMessage());

  $error = "Unable to process organization profile information.";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Organization Profile</title>
  <link rel="stylesheet" href="../../styles/project.css">
  <link rel="stylesheet" href="../../styles/wefonts/fontawesome-free-7.3.1-web/fontawesome-free-7.3.1-web/css/all.min.css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <main class="organization-profile-container">

    <div class="profile-heading">

      <div>
        <h2>Organization Profile</h2>

        <p>
          Manage your organization's information and contact details.
        </p>
      </div>

      <div class="profile-icon">
        🏢
      </div>

    </div>


    <?php if ($success): ?>

      <div class="profile-success">
        <?= htmlspecialchars($success) ?>
      </div>

    <?php endif; ?>


    <?php if ($error): ?>

      <div class="profile-error">
        <?= htmlspecialchars($error) ?>
      </div>

    <?php endif; ?>


    <?php if (!empty($organization)): ?>

      <form method="POST" class="organization-profile-form" id="organizationProfileForm">

        <input
          type="hidden"
          name="csrf_token"
          value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <div class="profile-section-heading">
          <h3>Organization Information</h3>
          <p>Update your organization's details below.</p>
        </div>


        <div class="profile-form-grid">

          <div class="profile-field">

            <label>Organization ID</label>
            <input
              type="text"
              value="<?= htmlspecialchars($organization['institution_id']) ?>"
              readonly>

          </div>


          <div class="profile-field">

            <label for="name">Organization Name</label>

            <input
              type="text"
              id="name"
              name="name"
              value="<?= htmlspecialchars($organization['name'] ?? '') ?>"
              required>

          </div>


          <div class="profile-field">

            <label for="industry">Industry</label>

            <input
              type="text"
              id="industry"
              name="industry"
              value="<?= htmlspecialchars($organization['industry'] ?? '') ?>">

          </div>


          <div class="profile-field">

            <label for="location">Location</label>

            <input
              type="text"
              id="location"
              name="location"
              value="<?= htmlspecialchars($organization['location'] ?? '') ?>">

          </div>


          <div class="profile-field">

            <label for="email">Official Email</label>

            <input
              type="email"
              id="email"
              name="email"
              value="<?= htmlspecialchars($organization['email'] ?? '') ?>">

          </div>


          <div class="profile-field">

            <label for="phone">Phone Number</label>

            <input
              type="tel"
              id="phone"
              name="phone"
              value="<?= htmlspecialchars($organization['phone'] ?? '') ?>">

          </div>


          <div class="profile-field full-width">

            <label for="address">Physical Address</label>

            <textarea
              id="address"
              name="address"
              rows="4"><?= htmlspecialchars($organization['address'] ?? '') ?></textarea>

          </div>

        </div>


        <div class="profile-section-heading capacity-heading">

          <h3>Organization Capacity</h3>

        </div>


        <div class="profile-form-grid">

          <div class="profile-field">

            <label>Maximum Capacity</label>

            <input
              type="number"
              id="capacity"
              name="capacity"
              min="0"
              value="<?= (int)$organization['maximum_capacity'] ?>">

          </div>


          <div class="profile-field">

            <label>Occupied Capacity</label>

            <input
              type="number"
              value="<?= (int)$organization['occupied_capacity'] ?>"
              readonly>

          </div>


          <div class="profile-field">

            <label>Organization Status</label>

            <input
              type="text"
              value="<?= htmlspecialchars($organization['status']) ?>">

          </div>

        </div>


        <div class="profile-actions">

          <button type="submit" class="save-profile-btn">
            Save Changes
          </button>

          <button
            type="reset"
            class="reset-profile-btn">
            Reset
          </button>

        </div>

      </form>

    <?php endif; ?>

  </main>

  <script type="module" src="../../scripts/organizations.js"></script>
</body>

</html>
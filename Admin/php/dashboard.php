<?php
session_start();

$first_name = $_SESSION['first_name'] ?? '';
$surname = $_SESSION['surname'] ?? '';

$initials = strtoupper(substr($_SESSION['first_name'], 0, 1) . substr($_SESSION['surname'], 0, 1));

$name = $first_name . " " . $surname;

if (!isset($_SESSION['username']) || !isset($_SESSION['first_name']) || !isset($_SESSION['surname'])) {
  header('location: ../html/login.html');
  exit();
}
?>

<!DOCTYPE html>

<html>

<head>
   <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../../styles/project.css">
  <link rel="stylesheet" href="../../styles/wefonts/fontawesome-free-7.3.1-web/fontawesome-free-7.3.1-web/css/all.min.css" type="text/css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>
  <header class="top-header">

    <img src="../../images/Education and Career Emblem.png" alt="logo" class="logo-image">

    <button class="menu-toggle" id="menuToggle">
      ☰
    </button>

    <div class="logo">
      IAPS Admin Dashboard
    </div>

    <div class="header-actions">

      <a href="#" class="menu" data-page="../php/manage_complaints.php" id="complaintBell">

        <div class="header-right">
          <i class="fas fa-bell"></i>
          <span id="complaintBellCount" class="notification-count" hidden>
            0
          </span>
        </div>
      </a>

      <div class="profile-avatar">
        <?= htmlspecialchars($initials); ?>
      </div>

      <div class="profile">
        profile
      </div>
    </div>

    <div class="dropdown-arrow"></div>

    <div class="profile-menu" id="profileMenu" hidden>

      <div class="profile-info">
        <strong>
          <?= htmlspecialchars($name); ?>
        </strong>
        <small>Admin Account</small>
      </div>

      <hr>

      <div class="user-profile">

        <a href="#" data-page="../html/change_password.html">
          <img src="../../images/gear-solid.png" alt="settings icon" class="user-image">Change password
        </a>

        <a href="logout.php" class="logout-link">
          <img src="../../images/right-from-bracket-solid.png" alt="logout icon" class="user-image">Logout
        </a>

        <a href="#" data-page="../../student/php/back_home.php">
          <i class="user-image fa-solid fa-house"></i>
          <span>Home</span>
        </a>

      </div>

    </div>

  </header>

  <div class="dashboard">

    <div class="sidebar" id="sidebar">

      <div class="aside">


        <a href="#" class="menu active" data-tooltip="Home" data-page="dashboard_overview.php">
          <span class="menu-icon fa-solid fa-house"></span>
          <span class="menu-text"> Home</span>
        </a>

        <a href="#" class="menu" data-tooltip="Students" data-page="../php/students.php">
          <span class="menu-icon fa-solid fa-users"></span>
          <span class="menu-text">Students</span>
        </a>

        <a href="#" class="menu" data-tooltip="Universities" data-page="../php/view_universities.php">
          <span class="menu-icon fa-solid fa-building-columns"></span>
          <span class="menu-text">Universities</span>
        </a>

        <a href="#" class="menu" data-tooltip="Applications" data-page="../php/application_management.php">
          <span class="menu-icon fa-solid fa-file-lines"></span>
          <span class="menu-text">Applications</span>
        </a>


        <div class="menu-group">

          <a href="#" class="menu organization-toggle" data-tooltip="Organizations">
            <span class="menu-icon fa-solid fa-building"></span>
            <span class="menu-text">Organizations</span>
            <span class="organization-arrow" hidden>⌄</span>
          </a>

          <div class="submenu">

            <a href="#" class="menu" data-tooltip="Organizations" data-page="../php/view-organizations.php">
              <span class="menu-icon fa-solid fa-bars"></span>
              <span class="menu-text">View</span>
            </a>

            <a href="#" class="menu" data-tooltip="Add Organizations" data-page="../html/organizations.html">
              <span class="menu-icon fa-solid fa-plus"></span>
              <span class="menu-text">Add</span>
            </a>

          </div>

        </div>

        <a href="#" class="menu" data-tooltip="Dates" data-page="../php/important_dates.php">
          <i class="menu-icon fa-regular fa-calendar"></i>
          <span class="menu-text">Dates</span>
        </a>

        <a href="#" class="menu" data-tooltip="Deadline" data-page="../html/application_settings.html">
          <i class="menu-icon fa-regular fa-clock"></i>
          <span class="menu-text">Deadline</span>
        </a>

      </div>

      <footer class="footer">
        &copy; 2026-AAS
      </footer>

    </div>

    <div class="main-content" id="main-content">

      <iframe id="pageFrame" name="page-frame" title="Student Application"
        style="display: block; background-color: #f3f4f6; width: 100%; border: none;" frameborder="0" src="dashboard_overview.php">
      </iframe>
    </div>

  </div>

  <script type="module" src="../../scripts/application.js"></script>

</body>

</html>
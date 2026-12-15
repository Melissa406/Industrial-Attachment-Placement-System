<?php
session_start();

$name = $_SESSION['name'] ?? '';

if (!isset($_SESSION['institution_id'])) {
  header('location: ../html/login.html');
  exit();
}
?>

<!DOCTYPE html>

<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Institution Dashboard</title>
  <link rel="stylesheet" href="../../styles/project.css">
  <link rel="stylesheet" href="../../styles/wefonts/fontawesome-free-7.3.1-web/fontawesome-free-7.3.1-web/css/all.min.css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body class="org-admin-page sidebar-collapsed">
  <header class="top-header">

    <img src="../../images/Education and Career Emblem.png" alt="logo" class="logo-image">

    <button class="menu-toggle" id="menuToggle">
      ☰
    </button>

    <div class="logo">
      <?php echo htmlspecialchars($name); ?> Dashboard
    </div>

    <div class="header-actions">

      <a href="#" class="menu" data-page="manage_complaints.php" id="organizationBell">

        <div class="header-right">
          <i class="fas fa-bell"></i>
          <span id="orgAdminComplaintBellCount" class="notification-count" hidden>
            0
          </span>
        </div>
      </a>

      <div class="profile-avatar">
        IA
      </div>

      <div class="profile">
        profile
      </div>
    </div>

    <div class="dropdown-arrow"></div>

    <div class="profile-menu" id="profileMenu" hidden>

      <div class="profile-info">
        <strong>
          Institution Admin
        </strong>
        <small>Admin Account</small>
      </div>

      <hr>

      <div class="user-profile">

        <a href="#" data-page="reset_password.html">
          <img src="../../images/gear-solid.png" alt="settings icon" class="user-image">Reset password
        </a>

        <a href="../php/logout.php" class="logout-link">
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


        <a href="#" class="menu active" data-tooltip="Home" data-page="statistics.php">
          <span class="menu-icon fa-solid fa-house"></span>
          <span class="menu-text">Home</span>
        </a>

        <a href="#" class="menu" data-tooltip="Applications" data-page="../php/manage_applications.php">
          <span class="menu-icon fa-solid fa-file-lines"></span>
          <span class="menu-text">Applications</span>
        </a>

        <a href="#" class="menu" data-tooltip="History" data-page="application_decision_history.php">
          <i class="fa-solid fa-clock-rotate-left menu-icon"></i>
          <span class="menu-text">History</span>
        </a>

        <a href="#" class="menu" data-tooltip="Profile" data-page="organization_profile.php">
          <i class="fa-solid fa-building menu-icon"></i>
          <span class="menu-text">Profile</span>
        </a>

      </div>

      <footer class="footer">
        &copy; 2026-AAS
      </footer>

    </div>

    <div class="main-content" id="main-content">

      <iframe id="PageFrame" name="page-frame" title="Student Application"
        style="display: block; background-color: #f3f4f6; width: 100%; border: none;" frameborder="0" src="statistics.php">
      </iframe>
    </div>

  </div>

  <script type="module" src="../../scripts/application.js"></script>

</body>

</html>
<?php
session_start();

$firstName = $_SESSION['first_name'];
$surname = $_SESSION['surname'];

$name = $firstName . ' ' . $surname;

$initials = strtoupper(substr($firstName, 0, 1) . substr($surname, 0, 1));

if (!isset($_SESSION['username']) || empty($_SESSION['username']) || !isset($_SESSION['first_name']) || !isset($_SESSION['surname'])) {
  header('location: ../html/login.html');
  exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="../../styles/project.css" type="text/css">
  <link rel="stylesheet" href="../../styles/wefonts/fontawesome-free-7.3.1-web/fontawesome-free-7.3.1-web/css/all.min.css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body class="student-page">
  <header class="top-header">
    <img src="../../images/Education and Career Emblem.png" alt="logo" class="logo-image">

    <button class="menu-toggle" id="menuToggle">
      ☰
    </button>

    <div class=" logo">
      IAPS Student Dashboard
    </div>

    <div class="header-actions">

      <a href="#" class="menu" data-page="../php/track_complaints.php" id="studentBell">

        <div class="header-right">
          <i class="fas fa-bell"></i>
          <span id="studentComplaintBellCount" class="notification-count" hidden>
            0
          </span>
        </div>
      </a>

      <div class="profile-avatar">
        <?php echo htmlspecialchars($initials); ?>
      </div>

      <div class="profile">
        profile
      </div>

    </div>

    <div class="dropdown-arrow"></div>

    <div class="profile-menu" id="profileMenu" hidden>

      <div class="profile-info">
        <strong>
          <?php echo htmlspecialchars($name); ?>
        </strong>
        <small>Student Account</small>
      </div>

      <hr>

      <div class="user-profile">

        <a href="#" data-page="../html/change_password.html">
          <img src="../../images/gear-solid.png" alt="settings icon" class="user-image">Change password
        </a>

        <a href="../php/logout.php" class="logout-link">
          <img src="../../images/right-from-bracket-solid.png" alt="logout icon" class="user-image">Logout
        </a>

        <a href="#" data-page="../php/back_home.php">
          <i class="user-image fa-solid fa-house"></i>
          <span>Home</span>
        </a>
      </div>

    </div>

  </header>

  <div class="dashboard">

    <div class="sidebar" id="sidebar">

      <div class="aside">


        <a href="#" class="menu active" data-tooltip="Home" data-page="home.php">
          <span class="menu-icon fa-solid fa-house"></span>
          <span class="menu-text"> Home</span>
        </a>

        <a href="" class="menu" data-tooltip="Institutions" data-page="../html/companies.html" id="institutionSelection">
          <span class="menu-icon fa-solid fa-building-columns"></span>
          <span class="menu-text"> Institutions</span>
        </a>

        <a href="#" class="menu" data-tooltip="Status" data-page="../html/track_application.html">
          <span class="menu-icon fa-solid fa-chart-line"></span>
          <span class="menu-text"> Status</span>
        </a>

        <a href="#" class="menu" data-tooltip="Contact" data-page="../php/complaints.php">
          <span class="menu-icon">☎</span>
          <span class="menu-text"> Contact</span>
        </a>

      </div>

      <footer class="footer">
        &copy; 2026-AAS
      </footer>

    </div>

    <div class="main-content" id="main-content">

      <iframe id="page-frame" name="page-frame" title="Student Application"
        style="display: block; background-color: #f1f5f9; width: 100%; border: none;" frameborder="0" src="home.php">
      </iframe>
    </div>

  </div>

  <script type="module" src="../../scripts/application.js"></script>
</body>

</html>
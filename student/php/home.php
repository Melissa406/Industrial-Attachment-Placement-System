<?php
require_once __DIR__ . '/db.php';

session_start();

if (!isset($_SESSION['username']) || empty($_SESSION['username']) || !isset($_SESSION['first_name']) || !isset($_SESSION['surname'])) {
  header('location: ../html/login.html');
  exit();
}

$firstName = $_SESSION['first_name'];
$username = $_SESSION['username'];

$notifications = [];
$totalApplications = 0;
$pendingApplications = 0;
$approvedApplications = 0;
$rejectedApplications = 0;

try {
  $notificationSql = "
        SELECT 
          complaint_id, 
          complaint_title, 
          admin_feedback,
          status,
          updated_at,
          student_viewed_at
        FROM complaints
        WHERE username = :username
          AND admin_feedback IS NOT NULL
          AND admin_feedback <> ''
        ORDER BY updated_at DESC
        LIMIT 5
    ";

  $notificationStmt = $pdo->prepare($notificationSql);

  $notificationStmt->execute([
    ':username' => $username
  ]);

  $notifications = $notificationStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  error_log('Notification retrieval error: ' . $e->getMessage());
}

$importantDates = [];

try {
  $datesSql = "
        SELECT date_id, title, description, event_date
        FROM important_dates
        WHERE event_date >= CURRENT_DATE
        ORDER BY event_date ASC
        LIMIT 5
    ";

  $datesStmt = $pdo->query($datesSql);

  $importantDates = $datesStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  error_log('Important dates retrieval error: ' . $e->getMessage());
}

try {
  $applicationSql = 'SELECT registration_number
                     FROM applications
                     WHERE email = :email';

  $applicationStatement = $pdo->prepare($applicationSql);

  $applicationStatement->execute([
    ':email' => $username
  ]);

  $registrationNumber = $applicationStatement->fetchColumn();

  if ($registrationNumber) {
    $roundSql = 'SELECT round_id
               FROM application_rounds
               WHERE registration_number = :registration_number
               ORDER BY round_id DESC
               LIMIT 1';

    $roundStatement = $pdo->prepare($roundSql);
    $roundStatement->execute([
      ':registration_number' => $registrationNumber
    ]);

    $roundId = $roundStatement->fetchColumn();

    if ($roundId) {

      $statsSql = "SELECT
                  COUNT(*) AS total_applications,

                  COUNT(*) FILTER (
                      WHERE LOWER(application_status) = 'approved'
                  ) AS approved_applications,

                  COUNT(*) FILTER (
                      WHERE LOWER(application_status) = 'rejected'
                  ) AS rejected_applications,

                  COUNT(*) FILTER (
                      WHERE LOWER(application_status) = 'pending'
                  ) AS pending_applications

              FROM organization_application
              WHERE round_id = (
                  SELECT ar.round_id
                  FROM application_rounds ar
                  INNER JOIN applications a
                      ON a.registration_number = ar.registration_number
                  WHERE a.email = :email
                  ORDER BY ar.round_id DESC
                  LIMIT 1
              )";

      $statsStmt = $pdo->prepare($statsSql);

      $statsStmt->execute([
        ':email' => $username
      ]);

      $stats = $statsStmt->fetch(PDO::FETCH_ASSOC);

      $totalApplications = $stats['total_applications'];
      $approvedApplications = $stats['approved_applications'];
      $rejectedApplications = $stats['rejected_applications'];
      $pendingApplications = $stats['pending_applications'];
    }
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
  <title>Home</title>
  <link rel="stylesheet" href="../../styles/project.css" type="text/css">
  <link rel="stylesheet" href="../../styles/wefonts/fontawesome-free-7.3.1-web/fontawesome-free-7.3.1-web/css/all.min.css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <div class="home-dashboard" id="main-content">

    <div class="home-welcome" id="welcome-message">
      <h2>Welcome Back,
        <?php echo htmlspecialchars($firstName); ?>
      </h2>
      <p>Manage your applications and discover attachment opportunities that match your course.</p>
    </div>

    <section class="home-stats">

      <div class="home-stat-card">
        <div class="home-stat-icon">
          <i class="fas fa-file-alt"></i>
        </div>

        <div class="home-stat-details">
          <h3>My Applications</h3>
          <h2><?php echo htmlspecialchars($totalApplications); ?></h2>
        </div>
      </div>

      <div class="home-stat-card">
        <div class="home-stat-icon">
          <i class="fas fa-clock"></i>
        </div>

        <div class="home-stat-details">
          <h3>Pending</h3>
          <h2><?php echo htmlspecialchars($pendingApplications); ?></h2>
        </div>
      </div>

      <div class="home-stat-card">
        <div class="home-stat-icon">
          <i class="fas fa-check-circle"></i>
        </div>

        <div class="home-stat-details">
          <h3>Approved</h3>
          <h2><?php echo htmlspecialchars($approvedApplications); ?></h2>
        </div>
      </div>

      <div class="home-stat-card">
        <div class="home-stat-icon">
          <i class="fas fa-circle-xmark"></i>
        </div>

        <div class="home-stat-details">
          <h3>Rejected</h3>
          <h2><?php echo htmlspecialchars($rejectedApplications); ?></h2>
        </div>
      </div>

    </section>

    <section class="home-information-grid">

      <div class="home-information-card">

        <h3>
          <i class="fas fa-calendar-alt"></i>
          Upcoming Important Dates
        </h3>

        <?php if (!empty($importantDates)): ?>

          <?php foreach ($importantDates as $date): ?>

            <div class="home-date-item">

              <div class="home-date-box">

                <strong>
                  <?= date('d', strtotime($date['event_date'])) ?>
                </strong>

                <span>
                  <?= strtoupper(date('M', strtotime($date['event_date']))) ?>
                </span>

              </div>

              <div>
                <strong>
                  <?= htmlspecialchars($date['title']) ?>
                </strong>

                <p>
                  <?= htmlspecialchars($date['description'] ?? '') ?>
                </p>
              </div>

            </div>

          <?php endforeach; ?>

        <?php else: ?>

          <p class="home-empty-message">
            No upcoming important dates.
          </p>

        <?php endif; ?>

      </div>

      <div class="countdown-container">
        <h3>Application Deadline</h3>

        <div class="countdown" id="countdown">

          <div class="time-box">
            <span id="days">00</span>
            <small>Days</small>
          </div>

          <div class="time-box">
            <span id="hours">00</span>
            <small>Hours</small>
          </div>

          <div class="time-box">
            <span id="minutes">00</span>
            <small>Minutes</small>
          </div>

          <div class="time-box">
            <span id="seconds">00</span>
            <small>Seconds</small>
          </div>

        </div>

        <p id="deadlineStatus"></p>
      </div>


    </section>

    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
    <script src="../../scripts/deadline.js"></script>
</body>

</html>
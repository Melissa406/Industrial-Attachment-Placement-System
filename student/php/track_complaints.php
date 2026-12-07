<?php

$allowedOrigin = "https://melissa406.github.io";

if (
    isset($_SERVER['HTTP_ORIGIN']) &&
    $_SERVER['HTTP_ORIGIN'] === $allowedOrigin
) {
    header("Access-Control-Allow-Origin: $allowedOrigin");
    header("Access-Control-Allow-Credentials: true");
}

header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'None'
]);

session_start();

if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
  header('Location: ../html/login.html');
  exit();
}

require_once __DIR__ . '/db.php';

$username = $_SESSION['username'];

$stmt = $pdo->prepare("
    SELECT
        complaint_id,
        complaint_title,
        complaint_category,
        complaint_description,
        status,
        admin_feedback,
        submitted_at,
        updated_at,
        student_viewed_at
    FROM complaints
    WHERE username = :username
    ORDER BY updated_at DESC
");

$stmt->execute([':username' => $username]);

$complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

$updateStmt = $pdo->prepare("
    UPDATE complaints
    SET student_viewed_at = CURRENT_TIMESTAMP
    WHERE username = :username
    AND admin_feedback IS NOT NULL
    AND TRIM(admin_feedback) <> ''
    AND student_viewed_at IS NULL
");

$updateStmt->execute([
  ':username' => $username
]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Complaints</title>
  <link rel="stylesheet" href="../../styles/complaints.css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <main class="container">
    <h1>My Complaints</h1>

    <?php if (empty($complaints)): ?>

      <p>You have not submitted any complaints yet.</p>

    <?php else: ?>

      <?php foreach ($complaints as $complaint): ?>

        <section class="complaint-card">

          <h3>
            <?= htmlspecialchars($complaint['complaint_title']) ?>
          </h3>

          <p>
            <strong>Category:</strong>
            <?= htmlspecialchars($complaint['complaint_category']) ?>
          </p>

          <p>
            <strong>Description:</strong>
            <?= htmlspecialchars($complaint['complaint_description']) ?>
          </p>

          <p>
            <strong>Status:</strong>
            <?= htmlspecialchars($complaint['status']) ?>
          </p>

          <div class="feedback">
            <h4>Administrator Feedback</h4>

            <?php if (!empty($complaint['admin_feedback'])): ?>

              <p>
                <?= nl2br(htmlspecialchars($complaint['admin_feedback'])) ?>
              </p>

            <?php else: ?>

              <p>Feedback has not been provided yet.</p>

            <?php endif; ?>
          </div>

          <p>
            <strong>Last Updated:</strong>
            <?= htmlspecialchars($complaint['updated_at'] ?? '') ?>
          </p>

        </section>

      <?php endforeach; ?>

    <?php endif; ?>

  </main>

</body>

</html>

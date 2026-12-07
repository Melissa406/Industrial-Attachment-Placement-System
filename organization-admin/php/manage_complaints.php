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

require_once __DIR__ . '/../../student/php/db.php';

if (!isset($_SESSION['institution_id'])) {
  header('Location: ../html/login.html');
  exit();
}

$institutionId = $_SESSION['institution_id'];
$username = $_SESSION['username'];

try {
  $stmt = $pdo->prepare("
        SELECT
            complaint_id,
            username,
            complaint_title,
            complaint_category,
            complaint_description,
            status,
            admin_feedback,
            submitted_at
        FROM complaints
        WHERE institution_id = :institution_id
        AND recipient_type = 'Organization Admin'
        ORDER BY
            CASE
                WHEN status = 'Pending' THEN 1
                WHEN status = 'In Progress' THEN 2
                ELSE 3
            END,
            submitted_at DESC
    ");

  $stmt->execute([
    ':institution_id' => $institutionId
  ]);
  $complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  error_log("Complaint retrieval error: " . $e->getMessage());
  $complaints = [];
  $error = "Unable to retrieve complaints at the moment.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Complaints</title>
  <link rel="stylesheet" href="../../styles/complaints.css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <main class="complaints-container">

    <h1>Assigned Complaints</h1>
    <p>View and manage complaints assigned to you.</p>

    <?php if (isset($error)): ?>
      <p class="error-message">
        <?= htmlspecialchars($error) ?>
      </p>
    <?php endif; ?>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'updated'): ?>
      <p class="success-message">
        Complaint updated successfully.
      </p>
    <?php elseif (isset($_GET['status']) && $_GET['status'] === 'error'): ?>
      <p class="error-message">
        Unable to update the complaint. Please try again.
      </p>
    <?php endif; ?>

    <?php if (empty($complaints)): ?>

      <p class="empty-message">
        You currently have no assigned complaints.
      </p>

    <?php else: ?>

      <?php foreach ($complaints as $complaint): ?>

        <section class="complaint-card">

          <div class="complaint-header">
            <h2>
              <?= htmlspecialchars($complaint['complaint_title']) ?>
            </h2>

            <span class="complaint-status">
              <?= htmlspecialchars($complaint['status']) ?>
            </span>
          </div>

          <p>
            <strong>Complaint ID:</strong>
            <?= htmlspecialchars($complaint['complaint_id']) ?>
          </p>

          <p>
            <strong>Student email:</strong>
            <?= htmlspecialchars($complaint['username']) ?>
          </p>

          <p>
            <strong>Category:</strong>
            <?= htmlspecialchars($complaint['complaint_category']) ?>
          </p>

          <p>
            <strong>Description:</strong>
            <?= nl2br(htmlspecialchars($complaint['complaint_description'])) ?>
          </p>

          <p>
            <strong>Submitted:</strong>
            <?= htmlspecialchars($complaint['submitted_at']) ?>
          </p>

          <form action="update_complaints.php" method="POST">

            <input type="hidden" name="complaint_id"
              value="<?= htmlspecialchars($complaint['complaint_id']) ?>">

            <label for="status-<?= $complaint['complaint_id'] ?>">
              Update status:
            </label>

            <select name="status"
              id="status-<?= $complaint['complaint_id'] ?>"
              required>

              <option value="Pending"
                <?= $complaint['status'] === 'Pending' ? 'selected' : '' ?>>
                Pending
              </option>

              <option value="In Progress"
                <?= $complaint['status'] === 'In Progress' ? 'selected' : '' ?>>
                In Progress
              </option>

              <option value="Resolved"
                <?= $complaint['status'] === 'Resolved' ? 'selected' : '' ?>>
                Resolved
              </option>

            </select>

            <label for="feedback-<?= $complaint['complaint_id'] ?>">
              Administrator feedback:
            </label>

            <textarea
              name="admin_feedback"
              id="feedback-<?= $complaint['complaint_id'] ?>"
              rows="4"
              placeholder="Enter feedback for the student..."><?= htmlspecialchars($complaint['admin_feedback'] ?? '') ?></textarea>

            <button type="submit">Save Changes</button>

          </form>

        </section>

      <?php endforeach; ?>

    <?php endif; ?>

  </main>

</body>

</html>

<?php
session_start();

if (!isset($_SESSION['username']) || !isset($_SESSION['first_name']) || !isset($_SESSION['surname'])) {
  header('location: ../html/login.html');
  exit();
}

require_once __DIR__ . '/../../student/php/db.php';

$sql = "SELECT * FROM important_dates
        ORDER BY event_date ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$dates = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Important Dates</title>
  <link rel="stylesheet" href="../../styles/dates.css" type="text/css">
  <link rel="stylesheet" href="../../styles/wefonts/fontawesome-free-7.3.1-web/fontawesome-free-7.3.1-web/css/all.min.css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <section class="important-dates">

    <div class="dates-header">
      <div>
        <h2>Important Dates</h2>
        <p>Manage important events and application deadlines.</p>
      </div>
    </div>

    <div class="date-form-container">

      <h3>Add Important Date</h3>

      <form action="../php/add_dates.php"
        method="POST"
        id="important-date-form">

        <div class="form-group">
          <label for="title">Event Title</label>

          <input type="text" name="title" id="title" placeholder=" e.g. Application Deadline" maxlength=" 150">
          <div class="error" id="title-error"></div>
        </div>

        <div class="form-group">
          <label for="description">Description</label>

          <textarea name="description" id="description" rows="4" placeholder="Enter event details..."></textarea>
          <div class="error" id="description-error"></div>
        </div>

        <div class="form-group">
          <label for="event_date">Event Date</label>

          <input type="date" name="event_date" id="event_date">
          <div class="error" id="event_date-error"></div>
        </div>

        <button type="submit" class="add-date-btn">
          <i class="fa-solid fa-plus"></i>
          Add Important Date
        </button>

      </form>

    </div>

    <div class="existing-dates">

      <h3>Scheduled Events</h3>

      <?php if (!empty($dates)): ?>

        <div class="dates-table-wrapper">

          <table class="dates-table">

            <thead>
              <tr>
                <th>Event Title</th>
                <th>Description</th>
                <th>Event Date</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>

              <?php foreach ($dates as $date): ?>

                <tr>
                  <td>
                    <?= htmlspecialchars($date['title']) ?>
                  </td>

                  <td>
                    <?= htmlspecialchars($date['description'] ?? '') ?>
                  </td>

                  <td>
                    <?= htmlspecialchars($date['event_date']) ?>
                  </td>

                  <td>
                    <form action="../php/delete_dates.php"
                      method="POST"
                      onsubmit="return confirm('Delete this important date?');">

                      <input type="hidden"
                        name="date_id"
                        value="<?= (int)$date['date_id'] ?>">

                      <button type="submit" class="delete-date-btn">
                        <i class="fa-solid fa-trash"></i>
                        Delete
                      </button>

                    </form>
                  </td>
                </tr>

              <?php endforeach; ?>

            </tbody>

          </table>

        </div>

      <?php else: ?>

        <p class="empty-dates">
          No important dates have been added yet.
        </p>

      <?php endif; ?>

    </div>

  </section>
  <script type="module" src="../../scripts/organizations.js"></script>
</body>

</html>
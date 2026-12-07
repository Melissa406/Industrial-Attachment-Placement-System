<?php
session_start();

if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
  header('Location: ../html/login.html');
  exit();
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us</title>
  <link rel="stylesheet" href="../../styles/project.css" type="text/css">
  <link rel="icon" href="../../images/Education and Career Emblem.png" type="image/png">
</head>

<body>

  <div class="contact-container">

    <div class="header">
      <h1>Connect With Us</h1>
      <p>We would like to respond to your queries and assist you in areas where you need assistance</p>
    </div>
    <?php if (isset($_GET['status']) && $_GET['status'] === 'no_organization'): ?>

      <p class="alert error-message">
        You cannot send a complaint to an Organization Admin
        because you do not have an attachment application
        linked to an organization.
      </p>

    <?php endif; ?>

    <?php if (isset($_GET['status'])): ?>

      <?php if ($_GET['status'] === 'success'): ?>

        <div class="alert success-message">
          <span class="alert-icon">✓</span>
          <span>Your complaint has been submitted successfully!</span>
        </div>

      <?php elseif ($_GET['status'] === 'invalid'): ?>

        <div class="alert error-message">
          <span class="alert-icon">!</span>
          <span>Please provide all the required complaint details.</span>
        </div>

      <?php elseif ($_GET['status'] === 'error'): ?>

        <div class="alert error-message">
          <span class="alert-icon">!</span>
          <span>Something went wrong. Please try again later.</span>
        </div>

      <?php endif; ?>

    <?php endif; ?>

    <form action="submit_complaint.php" method="POST" id="contact-form">

      <div class="contact-box">

        <div class="contact-left">
          <h2>Send Your Request</h2>

          <div class="contact-row">

            <div class="contact-info">
              <label for="complaint_title">Complaint Title: </label>
              <input type="text" name="complaint_title" id="complaint_title">
              <div class="error" id="complaint_title-error"></div>
            </div>

            <div class="contact-info">
              <label for="complaint_category">Complaint Category: </label>
              <select name="complaint_category" id="complaint_category">

                <option value="">Select Category</option>

                <option value="Technical Issue">
                  Technical Issue
                </option>

                <option value="Account/Login Issue">
                  Account/Login Issue
                </option>

                <option value="Application Issue">
                  Application Issue
                </option>

                <option value="Institution/Placement Issue">
                  Institution/Placement Issue
                </option>

                <option value="Other">
                  Other
                </option>

              </select>
              <div class="error" id="complaint_category-error"></div>
            </div>

          </div>

          <div class="contact-row">

            <div class="contact-info">
              <label for="recipient_type">
                Send Complaint To
              </label>

              <select name="recipient_type" id="recipient_type">
                <option value="">Select Recipient</option>

                <option value="System Admin">
                  System Admin
                </option>

                <option value="Organization Admin">
                  Organization Admin
                </option>

              </select>
              <div class="error" id="recipient_type-error"></div>
            </div>

            <div class="contact-info">
              <label for="complaint_description">Describe your complaint: </label>
              <textarea name="complaint_description" id="complaint_description" cols="30" rows="5"
                placeholder="Explain the issue you are experiencing..."></textarea>
              <div class="error" id="complaint_description-error"></div>
            </div>
          </div>

          <button class="submit-btn">Submit</button>
        </div>
    </form>
    <div class="contact-right">

      <h2>Need Assistance? </h2>
      <p>
        Our administrators are available to help you
        resolve issues related to your attachment application.
      </p>

      <table>
        <tr>
          <td>📧 Email: </td>
          <td>info@iosss.ac.ke</td>
        </tr>

        <tr>
          <td>📞 Phone: </td>
          <td>+254 700 000 000</td>
        </tr>

        <tr>
          <td>🏢 Address: </td>
          <td>
            PR56+7MF, ACK Garden House,
            <br>
            First Ngong Avenue, Community, Nairobi
          </td>
      </table>

    </div>

  </div>
  </div>

  <script type="module" src="../../scripts/application.js"></script>
</body>

</html>
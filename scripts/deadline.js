const API_BASE_URL = "https://industrial-attachment-placement-system-production.up.railway.app";

async function addTimer() {
  const daysElement = document.getElementById('days');
  const hoursElement = document.getElementById('hours');
  const minutesElement = document.getElementById('minutes');
  const secondsElement = document.getElementById('seconds');
  const statusElement = document.getElementById('deadlineStatus');

  try {
    const response = await fetch(`${API_BASE_URL}/student/php/get_application_deadline.php`);

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Unable to retrieve deadline");
    }

    const deadline = dayjs(result.closing_date);

    function updateCountdown() {

      const today = dayjs();

      let difference = deadline.diff(today);

      if (difference <= 0) {

        daysElement.textContent = "00";
        hoursElement.textContent = "00";
        minutesElement.textContent = "00";
        secondsElement.textContent = "00";

        statusElement.textContent = "Application period has closed.";

        document.querySelectorAll(".apply-button").forEach(button => {
          button.disabled = true;
          button.classList.add("disabled-button");
        });

        document.querySelectorAll(".proceed-btn").forEach(button => {
          button.disabled = true;
        });

        return;
      }

      const days = Math.floor(difference / (1000 * 60 * 60 * 24));

      const hours = Math.floor(
        (difference / (1000 * 60 * 60)) % 24
      );

      const minutes = Math.floor(
        (difference / (1000 * 60)) % 60
      );

      const seconds = Math.floor(
        (difference / 1000) % 60
      );

      daysElement.textContent = String(days).padStart(2, '0');
      hoursElement.textContent = String(hours).padStart(2, '0');
      minutesElement.textContent = String(minutes).padStart(2, '0');
      secondsElement.textContent = String(seconds).padStart(2, '0');

      statusElement.textContent = "Time remaining to submit your application.";
    }

    updateCountdown();

    const timer = setInterval(updateCountdown, 1000);
  } catch (error) {
    console.error('Error: ', error);

    statusElement.textContent = "Unable to load application deadline.";
  }
}

addTimer();


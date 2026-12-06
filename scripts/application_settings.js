const API_BASE_URL = "https://industrial-attachment-placement-system-production.up.railway.app";
document.addEventListener("DOMContentLoaded", () => {

  const deadlineForm = document.getElementById("deadlineForm");
  const openingDate = document.getElementById("openingDate");
  const closingDate = document.getElementById("closingDate");
  const currentDeadline = document.getElementById("currentDeadline");
  const message = document.getElementById("message");

  function showMessage(text, type) {
    message.textContent = text;
    message.className = type + "-message";
  }

  function formatDateForInput(dateString) {

    if (!dateString) {
      return "";
    }

    return dateString.replace(" ", "T").slice(0, 16);
  }

  function formatDateForDisplay(dateString) {

    if (!dateString) {
      return "Not configured";
    }

    const date = new Date(dateString.replace(" ", "T"));

    return date.toLocaleString("en-KE", {
      dateStyle: "long",
      timeStyle: "short"
    });
  }

  async function loadApplicationSettings() {

    try {

      const response = await fetch(`${API_BASE_URL}/Admin/php/get_application_settings.php`);

      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(
          result.message || "Unable to load application settings."
        );
      }

      const settings = result.settings;

      openingDate.value = formatDateForInput(
        settings.opening_date
      );

      closingDate.value = formatDateForInput(
        settings.closing_date
      );

      currentDeadline.textContent =
        formatDateForDisplay(settings.closing_date);

    } catch (error) {

      console.error("Loading error:", error);

      currentDeadline.textContent =
        "Unable to load current deadline.";

      showMessage(error.message, "error");

    }
  }

  deadlineForm.addEventListener("submit", async (event) => {

    event.preventDefault();

    const opening = openingDate.value;
    const closing = closingDate.value;

    if (!closing) {
      showMessage(
        "Please select an application closing date.",
        "error"
      );
      return;
    }

    if (opening && new Date(closing) <= new Date(opening)) {

      showMessage(
        "The closing date must be later than the opening date.",
        "error"
      );

      return;
    }

    const formData = new FormData();

    formData.append("opening_date", opening);
    formData.append("closing_date", closing);

    const saveButton = deadlineForm.querySelector(
      ".save-btn"
    );

    try {

      saveButton.disabled = true;
      saveButton.textContent = "Updating...";

      const response = await fetch(
        `${API_BASE_URL}/Admin/php/update_application_settings.php`,
        {
          method: "POST",
          body: formData
        }
      );

      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(
          result.message || "Failed to update application deadline."
        );
      }

      showMessage(
        result.message || "Application deadline updated successfully.",
        "success"
      );

      await loadApplicationSettings();

    } catch (error) {

      console.error("Update error:", error);

      showMessage(error.message, "error");

    } finally {

      saveButton.disabled = false;
      saveButton.textContent = "Update Deadline";

    }

  });

  loadApplicationSettings();

});

const currentStudent = "<?php echo $_SESSION['username']; ?>";

const previousStudent = sessionStorage.getItem("selection_owner");

if (previousStudent !== currentStudent) {

  sessionStorage.removeItem("selected_institutions");
  sessionStorage.removeItem("institution_id");

  sessionStorage.setItem("selection_owner", currentStudent);
}

export function getValue(id) {
  const element = document.getElementById(id);
  return element ? element.value.trim() : "";
}

export function clearAllErrors() {
  document.querySelectorAll(".error").forEach(function (error) {
    error.textContent = "";
    error.style.display = "none";
  });
}

export function showError(message, fieldId) {
  const errorElement = document.getElementById(fieldId + "-error");
  if (errorElement) {
    errorElement.textContent = message;
    errorElement.style.color = "red";
    errorElement.style.display = "block";
  } else {
    console.warn("Error element not found:", fieldId + "-error");
  }

  const field = document.getElementById(fieldId);
  if (field) {
    field.focus();
  }

  return false;
}


function validateFiles(input, errorId) {
  const error = document.getElementById(errorId);

  if (!error) {
    console.log("Error element not found:", errorId);
    return false;
  }

  const file = input.files[0];

  error.textContent = "";

  if (!file) {
    error.style.display = "none";
    return true;
  }

  const fileName = file.name.toLowerCase();

  if (!fileName.endsWith(".docx") && !fileName.endsWith(".pdf")) {
    error.textContent = "Only .docx and .pdf files are allowed.";
    error.style.display = "block";
    error.style.color = "red";

    input.value = "";
    return false;
  }

  error.style.display = "none";
  return true;
}

function validateForm() {
  clearAllErrors();

  const regno = getValue("regNO");
  const fName = getValue("fname");
  const middleName = getValue("middle_name");
  const surname = getValue("surname");
  const email = getValue("email");
  const phone = getValue("phone");
  const institution = getValue("institution");
  const department = getValue("department");
  const course = getValue("course");
  const yearOfStudy = Number(getValue("year_of_study"));
  const yearRaw = getValue("year_of_study");
  const duration = getValue("attachment_duration");
  const arrangement = getValue("preferred_work_arrangement");
  const skillName = getValue("skillName");
  const proficiency = getValue("proficiency_level");
  const role = getValue("attachment_role");
  const cv = document.getElementById("cv-file");
  const letter = document.getElementById("letter-file");

  if (regno === "") return showError("Please enter your registration number.", "regNO");
  if (fName === "") return showError("Please enter your name.", "fname");
  if (middleName === "") return showError("Please enter your middle name.", "middle_name");
  if (surname === "") return showError("Please enter your surname.", "surname");

  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (email === "" || !emailPattern.test(email)) {
    return showError("Please enter a valid email address.", "email");
  }

  const phonePattern = /^(?:\+254|0)[17]\d{8}$/;
  const cleanPhone = phone.replace(/[\s-]/g, "");
  if (!phonePattern.test(cleanPhone)) {
    return showError("Enter a valid phone number.", "phone");
  }

  if (institution === "") return showError("Enter your institution name.", "institution");
  if (department === "") return showError("Enter your department name.", "department");
  if (course === "") return showError("Enter your course name.", "course");
  if (yearRaw === "") return showError("Enter your year of study.", "year_of_study");

  if (Number.isNaN(yearOfStudy) || yearOfStudy < 1 || yearOfStudy > 7) {
    return showError("Year of study must be between 1 and 7.", "year_of_study");
  }

  if (duration === "") return showError("Select your attachment duration.", "attachment_duration");
  if (arrangement === "") return showError("Select your preferres work arrangement", "preferred_work_arrangement");
  if (skillName === "") return showError("Enter your technical skill name.", "skillName");
  if (proficiency === "") return showError("Select your proficiency level.", "proficiency_level");
  if (role === "") return showError("Enter your preferred role.", "attachment_role");

  if (!cv || cv.files.length === 0) {
    return showError("Please upload your CV.", "cv-file");
  }
  if (!validateFiles(cv, "cv-file-error")) return false;

  if (!letter || letter.files.length === 0) {
    return showError("Please upload your university attachment letter.", "letter-file");
  }
  if (!validateFiles(letter, "letter-file-error")) return false;

  return true;
}

export function clearError(Form) {
  if (!Form) return;

  Form.querySelectorAll("input:not([type='file']), select, textarea").forEach(function (field) {
    function clearMessage() {
      const errorElement = document.getElementById(field.id + "-error");
      if (errorElement) {
        errorElement.textContent = "";
        errorElement.style.display = "none";
      }
    }

    field.addEventListener("input", clearMessage);
    field.addEventListener("change", clearMessage);
  });
}

function toggleDropdown() {
  const profileArrow = document.querySelector(".dropdown-arrow");
  const profileDropdown = document.querySelector(".profile-menu");

  if (profileArrow && profileDropdown) {
    profileArrow.addEventListener("click", function () {
      profileDropdown.hidden = !profileDropdown.hidden;
      profileArrow.classList.toggle("rotate");
    });
  }
}

function menuToggle() {
  const toggle = document.querySelector("#menuToggle");
  const sidebar = document.querySelector("#sidebar");

  if (toggle && sidebar) {
    toggle.addEventListener("click", function () {
      sidebar.classList.toggle("collapsed");
      document.body.classList.toggle(
        "sidebar-collapsed",
        sidebar.classList.contains("collapsed")
      );
    });
  }
}

function setupOrganizationDropdown() {

  const organizationToggle = document.querySelector(".organization-toggle");
  const organizationSubmenu = document.querySelector(".menu-group .submenu");

  if (!organizationToggle || !organizationSubmenu) return;

  organizationToggle.addEventListener("click", function (event) {

    event.preventDefault();

    organizationSubmenu.classList.toggle("show");

    organizationToggle.classList.toggle("open");

  });

}

function setupFileInput(fileInput, uploadBtn, textEl, deleteBtn, errorId) {
  if (!(fileInput && uploadBtn && textEl && deleteBtn)) return;

  uploadBtn.addEventListener("click", function () {
    fileInput.click();
  });

  fileInput.addEventListener("change", function () {
    const isValid = validateFiles(this, errorId);

    if (isValid && this.files.length > 0) {
      textEl.textContent = this.files[0].name;
      deleteBtn.hidden = false;
    } else {
      textEl.textContent = "";
      deleteBtn.hidden = true;
    }
  });

  deleteBtn.addEventListener("click", function () {
    fileInput.value = "";
    textEl.textContent = "";
    deleteBtn.hidden = true;
  });
}

function openFrame() {

  const links = document.querySelectorAll(
    ".aside a[data-page], .user-profile a[data-page], .header-actions a[data-page]"
  );

  const welcome = document.getElementById("welcome-message");
  const pageFrame = document.getElementById("page-frame");

  if (welcome) {
    welcome.style.display = "none";
  }

  if (pageFrame) {
    pageFrame.src = "home.php";
    pageFrame.style.display = "block";
  }

  links.forEach(link => {

    link.addEventListener("click", function (event) {

      event.preventDefault();

      const selectedPage = this.dataset.page;

      if (!selectedPage || !pageFrame) return;

      if (welcome) {
        welcome.style.display = "none";
      }

      pageFrame.style.display = "block";
      pageFrame.src = selectedPage;

      links.forEach(item => {
        item.classList.remove("active");
      });

      this.classList.add("active");

    });

  });

}


function openAdminFrame() {

  const links = document.querySelectorAll(
    ".aside a[data-page], .user-profile a[data-page], .header-actions a[data-page]"
  );

  const welcome = document.getElementById("welcome-message");
  const pageFrame = document.getElementById("pageFrame");

  if (welcome) {
    welcome.style.display = "none";
  }

  if (pageFrame) {
    pageFrame.src = "dashboard_overview.php";
    pageFrame.style.display = "block";
  }

  links.forEach(link => {

    link.addEventListener("click", function (event) {

      event.preventDefault();

      const selectedPage = this.dataset.page;

      if (!selectedPage || !pageFrame) return;

      if (welcome) {
        welcome.style.display = "none";
      }

      pageFrame.style.display = "block";
      pageFrame.src = selectedPage;

      links.forEach(item => {
        item.classList.remove("active");
      });

      this.classList.add("active");

    });

  });

}

function openOrganizationFrame() {

  const links = document.querySelectorAll(
    ".aside a[data-page], .user-profile a[data-page], .header-actions a[data-page]"
  );

  const welcome = document.getElementById("welcome-message");
  const pageFrame = document.getElementById("PageFrame");

  if (welcome) {
    welcome.style.display = "none";
  }

  if (pageFrame) {
    pageFrame.src = "statistics.php";
    pageFrame.style.display = "block";

    links.forEach(link => {

      link.addEventListener("click", function (event) {

        event.preventDefault();

        const selectedPage = this.dataset.page;

        if (!selectedPage || !pageFrame) return;

        if (welcome) {
          welcome.style.display = "none";
        }

        pageFrame.style.display = "block";
        pageFrame.src = selectedPage;

        links.forEach(item => {
          item.classList.remove("active");
        });

        this.classList.add("active");

      });

    });

  }

}

function backHome() {
  const welcome = document.getElementById("welcome-message");
  const docFrame = document.getElementById("page-frame");
  if (!welcome || !docFrame) return;

  welcome.style.display = "block";
  docFrame.src = "about:blank";
  docFrame.style.display = "none";
}

function setupClearButton(Form) {
  const clearBtn = document.getElementById("clear-btn");
  if (!clearBtn) return;

  clearBtn.addEventListener("click", function () {
    document.querySelectorAll(".input-field").forEach(function (input) {
      input.value = "";
    });

    document.querySelectorAll("input[type='file']").forEach(function (file) {
      file.value = "";
    });

    ["cv-text", "letter-text"].forEach(function (id) {
      const el = document.getElementById(id);
      if (el) el.textContent = "";
    });

    document.querySelectorAll(".delete-button").forEach(function (button) {
      button.hidden = true;
    });

    clearAllErrors();
  });
}

function setupFormSubmit(Form) {
  if (!Form) return;

  const successMessage = document.querySelector(".success_message");
  const submitBtn = Form.querySelector("[type='submit']");

  Form.addEventListener("submit", async function (event) {
    event.preventDefault();

    const selectedInstitutions = JSON.parse(
      sessionStorage.getItem("selected_institutions") || "[]"
    );

    if (!Array.isArray(selectedInstitutions) || selectedInstitutions.length !== 3) {

      displayMessage("Please select exactly three organizations", "error");
      return;
    }

    if (validateForm() === false) {
      return;
    }

    console.log("Form submission intercepted!");

    if (submitBtn) submitBtn.disabled = true;

    try {
      const formData = new FormData(Form);

      formData.append("selected_institutions", JSON.stringify(selectedInstitutions));

      const response = await fetch(Form.action, {
        method: "POST",
        body: formData
      });

      const result = await response.json();

      if (result.success) {
        displayMessage(result.message, "success");

        setTimeout(function () {
          window.top.location.href = "../php/dashboard.php";
        }, 2000);
      } else {
        displayMessage(result.message || "Application submission failed.", "error");
      }

    } catch (error) {
      console.error("Error: ", error);
      displayMessage("An error occurred while submitting the form", "error");
    } finally {
      if (submitBtn) submitBtn.disabled = false;
    }
  });

  function displayMessage(message, type) {
    if (!successMessage) {
      alert(message);
      return;
    }

    successMessage.textContent = message;
    successMessage.hidden = false;

    successMessage.classList.remove("success", "error");
    successMessage.classList.add(type);
  }
}

function validateContact() {
  clearAllErrors();

  const title = getValue("complaint_title");
  const category = getValue("complaint_category");
  const recipient = getValue("recipient_type");
  const description = getValue("complaint_description");

  if (title === "") return showError("Kindly enter the title", "complaint_title");

  if (category === "") return showError("Kindly select the category", "complaint_category");
  if (recipient === "") return showError("Kindly select the recipient", "recipient_type");
  if (description === "") return showError("Kindly enter your description", "complaint_description");

  return true;
}

const contactForm = document.getElementById("contact-form");

if (contactForm) {
  contactForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const isvalid = validateContact();

    if (isvalid) {
      contactForm.submit();
    }
  });
}


async function updateComplaintNotification() {
  const badge = document.getElementById("complaintBellCount");

  if (!badge) return;

  try {
    const response = await fetch("../php/complaint_notification_count.php");

    const data = await response.json();

    console.log("Notification response:", data);

    if (!response.ok) {
      throw new Error("Unable to retrieve notifications");
    }

    badge.textContent = data.count;
    badge.hidden = Number(data.count) === 0;

  } catch (error) {
    console.error("Notification error:", error);
  }
}

async function markComplaintNotificationsRead() {

  const badge = document.getElementById("complaintBellCount");

  try {

    const response = await fetch("../php/mark_complaints_read.php", {
      method: "POST"
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error("Unable to mark notifications as read");
    }

    badge.textContent = "0";
    badge.hidden = true;

  } catch (error) {

    console.error("Notification update error:", error);

  }
}

document.addEventListener("DOMContentLoaded", function () {

  const bell = document.getElementById("complaintBell");

  updateComplaintNotification();

  setInterval(updateComplaintNotification, 30000);


  if (bell) {
    bell.addEventListener("click", function () {
      markComplaintNotificationsRead();
    });
  }

});

async function studentComplaintNotification() {

  const badge = document.getElementById("studentComplaintBellCount");

  if (!badge) return;

  try {
    const response = await fetch("../php/student_notification_count.php");

    if (!response.ok) {
      throw new Error("Unable to retrieve notifications");
    }

    const data = await response.json();

    badge.textContent = data.count;
    badge.hidden = data.count === 0;

  } catch (error) {
    console.error("Notification error:", error);
  }
}

async function markStudentComplaintNotificationsRead() {

  const badge = document.getElementById("studentComplaintBellCount");

  try {

    const response = await fetch("../php/mark_as_read.php", {
      method: "POST"
    });


    if (!response.ok) {
      throw new Error("Unable to mark notifications as read");
    }

    badge.textContent = "0";
    badge.hidden = true;

  } catch (error) {

    console.error("Notification update error:", error);

  }
}

document.addEventListener("DOMContentLoaded", function () {

  const bell = document.getElementById("studentBell");

  studentComplaintNotification();

  setInterval(studentComplaintNotification, 30000);


  if (bell) {
    bell.addEventListener("click", function () {
      markStudentComplaintNotificationsRead();
    });
  }

});

async function organizationComplaintNotification() {

  const badge = document.getElementById("orgAdminComplaintBellCount");

  if (!badge) return;

  try {
    const response = await fetch("../php/complaint_notification_count.php");

    if (!response.ok) {
      throw new Error("Unable to retrieve notifications");
    }

    const data = await response.json();

    badge.textContent = data.count;
    badge.hidden = Number(data.count) === 0;

  } catch (error) {
    console.error("Notification error:", error);
  }

}

async function markOrganizationComplaintNotificationsRead() {

  const badge = document.getElementById("orgAdminComplaintBellCount");

  try {

    const response = await fetch("../php/marked_as_read.php", {
      method: "POST"
    });


    if (!response.ok) {
      throw new Error("Unable to mark notifications as read");
    }

    badge.textContent = "0";
    badge.hidden = true;

  } catch (error) {

    console.error("Notification update error:", error);

  }
}

document.addEventListener("DOMContentLoaded", function () {

  const bell = document.getElementById("organizationBell");

  organizationComplaintNotification();

  setInterval(organizationComplaintNotification, 30000);


  if (bell) {
    bell.addEventListener("click", function () {
      markOrganizationComplaintNotificationsRead();
    });
  }

});


function init() {
  const Form = document.getElementById("application-form");
  const form = document.getElementById("contact-form");

  clearError(Form);
  clearError(form);
  toggleDropdown();
  menuToggle();
  setupOrganizationDropdown();

  setupFileInput(
    document.getElementById("cv-file"),
    document.getElementById("cv-upload"),
    document.getElementById("cv-text"),
    document.getElementById("cv-delete-button"),
    "cv-file-error"
  );

  setupFileInput(
    document.getElementById("letter-file"),
    document.getElementById("letter-upload"),
    document.getElementById("letter-text"),
    document.getElementById("letter-delete-button"),
    "letter-file-error"
  );

  if (document.getElementById("page-frame")) {
    openFrame();
  }

  if (document.getElementById("pageFrame")) {
    openAdminFrame();
  }

  if (document.getElementById("PageFrame")) {
    openOrganizationFrame();
  }
  setupClearButton(Form);
  setupFormSubmit(Form);
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", init);
} else {
  init();
}
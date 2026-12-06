const API_BASE_URL = "https://industrial-attachment-placement-system-production.up.railway.app";

import { getValue, clearAllErrors, showError } from "./application.js";

const universitySelect = document.getElementById("student-search");
const studentResults = document.getElementById("student-results");
const universityHeading = document.getElementById("university-heading");

if (universitySelect && studentResults && universityHeading) {
  universitySelect.addEventListener("change", async function () {
    const universityId = this.value;
    const universityName = this.options[this.selectedIndex].text;

    if (!universityId) {
      studentResults.innerHTML = `
       <p> Please select a university <p>
    `;

      universityHeading.innerHTML = `
      <p> Students under selected university <p>
    `;

      return;
    }

    universityHeading.textContent = `
    Students under ${universityName}
  `;

    studentResults.textContent = "Loading students....";

    const formData = new FormData();
    formData.append("university_id", universityId);

    try {
      const url = `${API_BASE_URL}/Admin/php/fetch_students.php`;

      const response = await fetch(
        url,
        {
          method: "POST",
          body: formData
        }
      );

      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(result.message);
      }

      displayStudents(result.students);

    } catch (error) {
      console.log(error);

      studentResults.textContent = "An error occured while retrieving students";
    }
  });
}

function displayStudents(students) {

  if (students.length === 0) {
    studentResults.textContent = "No students have applied under this university";

    return;
  }

  let table = `
  <table>

    <thead>
      <tr>

        <th>Rank</th>
        <th>Registration Number</th>
        <th>First Name</th>
        <th>Surname</th>
        <th>email</th>
        <th>Phone</th>
        <th>Course Name</th>
        <th>Year of Study</th>
        <th>Action</th>
      
      </tr>
    </thead>

    <tbody>
`;

  students.forEach((student, index) => {
    table += `
        <tr>

          <td>${index + 1}</td>
          <td>${escapeHTML(student.registration_number)}</td>
          <td>${escapeHTML(student.first_name)}</td>
          <td>${escapeHTML(student.surname)}</td>
          <td>${escapeHTML(student.email)}</td>
          <td>${escapeHTML(student.phone)}</td>
          <td>${escapeHTML(student.course_name)}</td>
          <td>${escapeHTML(student.year_of_study)}</td>
          <td>
            <a href=`${API_BASE_URL}/Admin/php/edit_students.php?registration_number=${encodeURIComponent(student.registration_number)}` class="edit-button">
              Edit
            </a>
          </td>

        </tr>
      `;
  });

  table += `

        </tbody>
      </table>
    `;

  studentResults.innerHTML = table;


}

function escapeHTML(value) {
  return String(value ?? "").replace(/[&<>"']/g, char => ({
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#39;"
  })[char]);
}

const form = document.getElementById('edit-students-form');

function validateForm() {
  clearAllErrors();

  const FirstName = getValue("fname");
  const MiddleName = getValue("middle_name");
  const Surname = getValue("surname");
  const Email = getValue("email");
  const Phone = getValue("phone");
  const Institution = getValue("institution");
  const Department = getValue("department");
  const Course = getValue("course");
  const YearOfStudy = getValue("year_of_study");

  if (FirstName === "") return showError("Please enter your name.", "fname");
  if (MiddleName === "") return showError("Please enter your middle name.", "middle_name");
  if (Surname === "") return showError("Please enter your surname.", "surname");

  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (Email === "" || !emailPattern.test(Email)) {
    return showError("Please enter a valid email address.", "email");
  }

  const phonePattern = /^(?:\+254|0)[17]\d{8}$/;
  const cleanPhone = Phone.replace(/[\s-]/g, "");
  if (!phonePattern.test(cleanPhone)) {
    return showError("Enter a valid phone number.", "phone");
  }


  if (Institution === "") return showError("Enter your institution name.", "institution");
  if (Department === "") return showError("Enter your department name.", "department");
  if (Course === "") return showError("Enter your course name.", "course");
  if (YearOfStudy === "") return showError("Enter your year of study.", "year_of_study");

  if (Number.isNaN(YearOfStudy) || YearOfStudy < 1 || YearOfStudy > 7) {
    return showError("Year of study must be between 1 and 7.", "year_of_study");
  }
}

function FormSubmit(form) {

  if (!form) return;

  const submitBtn = form.querySelector("[type='submit']");
  const message = form.querySelector(".success_message");
  let submissionCount = 0;

  form.addEventListener("submit", async function (event) {
    event.preventDefault();

    submissionCount++;

    console.log("Submission count:", submissionCount);
    console.log("Form action:", form.action);

    if (validateForm(form) === false) {
      return;
    }

    if (submitBtn) submitBtn.disabled = true;

    try {
      const formData = new FormData(form);

      const response = await fetch(form.action, {
        method: "POST",
        body: formData
      });

      console.log("Fetch redirected:", response.redirected);
      console.log("Final response URL:", response.url);

      const result = await response.text();

      if (result.trim() === 'success') {

        if (message) {
          message.textContent = "Changes saved successfully";
          message.hidden = false;
        }

        if (submitBtn) submitBtn.disabled = true;

        console.log("Update successful. Redirect starting...");
        console.log("Current URL:", window.location.href);
        console.log("Target URL:", new URL("students.php", window.location.href).href);

        setTimeout(function () {
          window.location.replace(`${API_BASE_URL}/admin/php/students.php`);
        }, 2000);
      }
      else if (result.trim() === 'failure') {

        if (message) {
          message.textContent = "student record not found";
          message.style.color = "green";
          message.hidden = false;
        }
      } else {

        if (message) {
          message.textContent = "Unable to update student information.";
          message.style.color = "red";
          message.hidden = false;
        }
        console.error("Server response: ", result);
      }

    } catch (error) {
      console.error("Error: ", error);
      console.log("An error occurred while submitting the form");
    } finally {
      if (submitBtn && !message?.textContent.includes("successfully")) {
        submitBtn.disabled = false;
      }
    }
  });
}

FormSubmit(form);

const searchInput = document.getElementById("universitySearch");

if (searchInput) {
  searchInput.addEventListener("input", function () {

    const searchValue = this.value.toLowerCase();

    const rows = document.querySelectorAll("#universityTable tbody tr");

    rows.forEach(function (row) {

      const universityName = row.cells[1]?.textContent.toLowerCase() || "";

      row.style.display = universityName.includes(searchValue) ?
        "" :
        "none";

    });

  });
}

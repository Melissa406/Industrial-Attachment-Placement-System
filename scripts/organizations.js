const API_BASE_URL = "https://industrial-attachment-placement-system-production.up.railway.app";

import { getValue, showError, clearAllErrors, clearError } from './application.js'

const industrySearch = document.getElementById("industryType");
const organizationHeading = document.getElementById("organization-heading");
const organizationResults = document.getElementById("organization-results");

if (industrySearch && organizationHeading && organizationResults) {
  industrySearch.addEventListener("change", async function () {

    const industryName = this.value;
    console.log("Selected industry:", industryName);

    if (!industryName) {
      organizationResults.innerHTML = `
       <p> Please select an Industry <p>
    `;

      organizationHeading.textContent = `
      <p> Organizations under selected industry <p>
    `;

      return;
    }

    organizationHeading.textContent = `
    Organizations under ${industryName}
  `;

    organizationResults.textContent = "Loading organizations....";

    const formData = new FormData();
    formData.append("industry", industryName);

    try {
      const url = `${API_BASE_URL}/Admin/php/fetch_organizations.php`;
      console.log("FormData industry:", formData.get("industry"));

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

      displayOrganizations(result.organizations);

    } catch (error) {
      console.log(error);

      organizationResults.textContent = "An error occured while retrieving organizations";
    }
  });
}

function displayOrganizations(organizations) {

  if (organizations.length === 0) {
    organizationResults.textContent = "No organizations available in this industry";

    return;
  }

  let table = `
  <table>

    <thead>
      <tr>

        <th>Rank</th>
        <th>Name</th>
        <th>Location</th>
        <th>Address</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Maximum Capacity</th>
        <th>Occupied Capacity</th>
        <th>Available Capacity</th>
        <th>Status</th>
        <th>Action</th>
        <th></th>
      
      </tr>
    </thead>

    <tbody>
`;

  organizations.forEach((organization, index) => {
    const isActive = organization.status === "Active";
    const actionButton = `<button 
                type="button"
                class="deactivate-organization"
                data-id="${organization.institution_id}"
                data-action="${isActive ? "Deactivate" : "Reactivate"}">
                ${isActive ? "Deactivate" : "Reactivate"}
              </button>`;

    table += `
        <tr>

          <td>${index + 1}</td>
          <td>${escapeHTML(organization.name)}</td>
          <td>${escapeHTML(organization.location)}</td>
          <td>${escapeHTML(organization.address)}</td>
          <td>${escapeHTML(organization.email)}</td>
          <td>${escapeHTML(organization.phone)}</td>
          <td>${escapeHTML(organization.maximum_capacity)}</td>
          <td>${escapeHTML(organization.occupied_capacity)}</td>
          <td>${escapeHTML(organization.available_capacity)}</td>
          <td>${escapeHTML(organization.status)}</td>
          <td>
              <button 
                class="edit-organization"
                data-id="${organization.institution_id}">
                Edit
              </button>
          </td>
          <td>
              ${actionButton}
          </td>
        </tr >
      `;
  });

  table += `

        </tbody >
      </table >
      `;

  organizationResults.innerHTML = table;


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

if (organizationResults) {
  organizationResults.addEventListener("click", async function (event) {

    const statusButton = event.target.closest(
      ".deactivate-organization"
    );

    if (statusButton) {

      const institutionId = statusButton.dataset.id;
      const action = statusButton.dataset.action;

      const confirmation = confirm(
        `Are you sure you want to ${action} this organization?`
      );

      if (!confirmation) return;

      statusButton.disabled = true;

      const formData = new FormData();

      formData.append("institution_id", institutionId);
      formData.append("action", action);

      try {

        const url = `${API_BASE_URL}/Admin/php/update_organizations.php`;
        const response = await fetch(url,
          {
            method: "POST",
            body: formData
          }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
          throw new Error(result.message || "Unable to update organization.");
        }

        alert(result.message);

        industrySearch.dispatchEvent(new Event("change"));

      } catch (error) {

        console.error(error);
        alert(error.message);

      } finally {

        statusButton.disabled = false;

      }
      return;
    }

    const editButton = event.target.closest(".edit-organization");

    if (editButton) {

      const institutionId = editButton.dataset.id;

      window.location.href =
        `edit_organizations.php?institution_id=${encodeURIComponent(institutionId)} `;

      return;
    }

  });
}

function validateForm() {
  clearAllErrors();

  const institutionId = getValue('institution_id');
  const name = getValue('name');
  const industry = getValue('industry');
  const location = getValue('location');
  const address = getValue('address');
  const email = getValue('email');
  const phone = getValue('phone');
  const capacity = getValue('capacity');

  if (institutionId === '') {
    return showError('Please enter the organization Id', 'institution_id');
  }

  if (name === '') {
    return showError('Please enter the name', 'name');
  }

  if (industry === '') {
    return showError('Please enter the industry', 'industry');
  }

  if (location === '') {
    return showError('Please enter the location', 'location');
  }

  if (address === '') {
    return showError('Please enter the address', 'address');
  }

  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (email === "" || !emailPattern.test(email)) {
    return showError("Please enter a valid email address.", "email");
  }

  const phonePattern = /^(?:\+254|0)[17]\d{8}$/;
  const cleanPhone = phone.replace(/[\s-]/g, "");
  if (!phonePattern.test(cleanPhone)) {
    return showError("Enter a valid phone number.", "phone");
  }

  if (Number(capacity) <= 0) {
    return showError('Capacity should be greater than zero', 'capacity');
  }

  if (capacity === '') {
    return showError('kindly enter the capacity', 'capacity');
  }

  return true;

}

const addOrganizationForm = document.getElementById("add-organization-form");

if (addOrganizationForm) {

  clearError(addOrganizationForm);

  addOrganizationForm.addEventListener("submit", async function (event) {

    event.preventDefault();

    const isValid = validateForm();

    if (isValid === false) {
      return;
    }

    const formData = new FormData(addOrganizationForm);
    const message = document.getElementById("form-message");
    const submitButton = addOrganizationForm.querySelector("[type='submit']");

    if (submitButton) {
      submitButton.disabled = true;
    }
    try {

      const response = await fetch(`${API_BASE_URL}/Admin/php/add_organizations.php`, {
        method: "POST",
        body: formData
      });

      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(result.message || "Unable to add organization.");
      }

      if (message) {
        message.textContent = result.message || "Organization added successfully!";
        message.style.color = "green";
      }

      addOrganizationForm.reset();

      if (industrySearch && industrySearch.value) {
        industrySearch.dispatchEvent(new Event("change"));
      }

    } catch (error) {

      console.error(error);

      message.textContent = "";

    } finally {

      if (submitButton) {
        submitButton.disabled = false;
      }
    }

  });

}

function validateImportantDates() {
  clearAllErrors();

  const title = getValue('title');
  const description = getValue('description');
  const date = getValue('event_date');

  if (title === '') {
    return showError('Please enter the title', 'title');
  }

  if (description === '') {
    return showError('Please enter the description', 'description');
  }

  if (date === '') {
    return showError('Please enter the date', 'event_date');
  }

  return true;
}

const importantDateForm = document.getElementById('important-date-form');

if (importantDateForm) {
  clearError(importantDateForm);

  importantDateForm.addEventListener('submit', function (event) {
    event.preventDefault();

    const isValid = validateImportantDates();

    if (isValid) {
      importantDateForm.submit();
    }
  });
}

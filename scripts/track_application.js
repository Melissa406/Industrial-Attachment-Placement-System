const API_BASE_URL = "https://industrial-attachment-placement-system-production.up.railway.app";

document.addEventListener("DOMContentLoaded", () => {

    const applicationContent = document.getElementById("application-content");

    async function loadApplication() {

        try {

            const response = await fetch(`${API_BASE_URL}/student/php/track_application.php`);

            const result = await response.json();

            if (!response.ok || !result.success) {

                applicationContent.innerHTML = `
                    <div class="tracking-card empty-message">
                        <h2>Application Not Found</h2>
                        <p>${escapeHTML(result.message)}</p>
                    </div>
                `;

                return;
            }

            displayStudentDetails(result.student);

            displayOrganizationTrackers(
                result.organizations,
                result.student.submitted_at
            );

            displayReapplicationMessage(
                result
            );


            handlePlacementSelection(result.organizations, result.placement_confirmed);

        } catch (error) {

            console.error("Error retrieving application:", error);

            applicationContent.innerHTML = `
                <div class="tracking-card empty-message">
                    <h2>Something went wrong</h2>
                    <p>Unable to load your application details.</p>
                </div>
            `;
        }
    }

    function escapeHTML(value) {

        return String(value ?? "").replace(/[&<>"']/g, character => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        })[character]);
    }

    function formatDate(date) {

        if (!date) return "Not available";

        const formattedDate = new Date(date);

        if (isNaN(formattedDate.getTime())) {
            return "Not available";
        }

        return formattedDate.toLocaleDateString("en-GB", {
            day: "numeric",
            month: "long",
            year: "numeric"
        });
    }

    function displayStudentDetails(student) {

        const submittedDate = formatDate(student.submitted_at);

        applicationContent.innerHTML = `

            <section class="tracking-card">

                <div class="card-heading">
                    <h2>Student Application Overview</h2>

                    <span class="status-badge status-approved">
                        Submitted
                    </span>
                </div>

                <div class="application-reference">

                    <small>Registration Number</small>

                    <h2>${escapeHTML(student.registration_number)}</h2>

                </div>

                <div class="details-grid">

                    <div class="detail-item">
                        <span>Student Name</span>

                        <strong>
                            ${escapeHTML(student.first_name)}
                            ${escapeHTML(student.middle_name)}
                            ${escapeHTML(student.surname)}
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span>Date Submitted</span>
                        <strong>${escapeHTML(submittedDate)}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Email Address</span>
                        <strong>${escapeHTML(student.email)}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Phone Number</span>
                        <strong>${escapeHTML(student.phone)}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Institution</span>
                        <strong>${escapeHTML(student.institution_name)}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Department</span>
                        <strong>${escapeHTML(student.department)}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Course</span>
                        <strong>${escapeHTML(student.course_name)}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Year of Study</span>
                        <strong>${escapeHTML(student.year_of_study)}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Attachment Duration</span>
                        <strong>${escapeHTML(student.attachment_duration)}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Preferred Attachment Role</span>
                        <strong>${escapeHTML(student.preferred_attachment_role)}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Work Arrangement</span>
                        <strong>${escapeHTML(student.preferred_work_arrangement)}</strong>
                    </div>

                </div>

            </section>

            <div class="tracking-section-heading">
                <h2>Organization Application Tracking</h2>
                <p>Track the progress of your application at each selected organization.</p>
            </div>

        `;
    }

    function displayReapplicationMessage(result) {

        if (!result.can_reapply && !result.all_rejected) {
            return;
        }

        if (!result.all_rejected) {
            return;
        }

        const message = document.createElement("section");

        message.className = "tracking-card reapplication-message";

        if (result.can_reapply) {

            message.innerHTML = `
            <h2>Application Update</h2>

            <p>
                All three organizations have rejected your application.
                You are now eligible to submit a new application.
            </p>

            <button type="button" id="reapplyButton">
                Apply Again
            </button>
        `;

        } else {

            message.innerHTML = `
            <h2>Application Update</h2>

            <p>
                All three organizations have rejected your application,
                but the application period is currently closed.
            </p>
        `;
        }

        applicationContent.prepend(message);

        const reapplyButton = message.querySelector("#reapplyButton");

        console.log("Reapply button:", reapplyButton);

        if (reapplyButton) {

            reapplyButton.addEventListener("click", function () {

                window.location.href = "companies.html";

            });
        }
    }

    async function handlePlacementSelection(organizations) {

        if (!Array.isArray(organizations)) return;

        if (placementConfirmed === true) {
            return;
        }

        const approvedOrganizations = organizations.filter(org =>
            String(org.application_status).toLowerCase() === "approved"
        );

        const pendingOrganizations = organizations.filter(org => {
            const status = String(org.application_status).toLowerCase();

            return status === "pending";
        });

        if (approvedOrganizations.length === 0) {
            return;
        }

        if (approvedOrganizations.length >= 2) {

            displayPlacementSelection(approvedOrganizations);

            return;
        }


        if (approvedOrganizations.length === 1 && pendingOrganizations.length > 0) {
            return;
        }

        if (approvedOrganizations.length === 1 && pendingOrganizations.length === 0) {

            await confirmPlacement(
                approvedOrganizations[0].organization_id,
                true
            );
        }
    }


    function displayPlacementSelection(organizations) {

        const section = document.createElement("section");

        section.className = "tracking-card placement-selection";

        const heading = document.createElement("h2");
        heading.textContent = "Congratulations! Multiple Organizations Selected You";

        const description = document.createElement("p");

        description.textContent =
            "You have been approved by multiple organizations. " +
            "Please select only one organization for your attachment.";

        section.appendChild(heading);
        section.appendChild(description);

        const organizationList = document.createElement("div");

        organizationList.className = "placement-options";

        let selectedApplicationId = null;

        organizations.forEach(organization => {

            const card = document.createElement("div");

            card.className = "placement-option";

            const name = document.createElement("h3");
            name.textContent = organization.organization_name;

            const industry = document.createElement("p");
            industry.textContent = "Industry: " + (organization.industry || "N/A");

            const selectButton = document.createElement("button");

            selectButton.type = "button";
            selectButton.textContent = "Select Organization";

            selectButton.addEventListener("click", () => {

                document.querySelectorAll(".placement-option")
                    .forEach(item => item.classList.remove("selected"));

                card.classList.add("selected");

                selectedApplicationId = organization.organization_id;

                confirmButton.disabled = false;
            });

            card.appendChild(name);
            card.appendChild(industry);
            card.appendChild(selectButton);

            organizationList.appendChild(card);

        });

        const confirmButton = document.createElement("button");

        confirmButton.type = "button";
        confirmButton.textContent = "Confirm Final Placement";
        confirmButton.disabled = true;

        confirmButton.addEventListener("click", async () => {

            if (!selectedApplicationId) {
                alert("Please select an organization first");
                return;
            }

            const proceed = confirm(
                "Are you sure you want to select this organization? " +
                "Your other approved applications will be withdrawn."
            );

            if (!proceed) return;

            confirmButton.disabled = true;

            const confirmed = await confirmPlacement(selectedApplicationId, false);

            if (!confirmed) {
                confirmButton.disabled = false;
            }
        });

        section.appendChild(organizationList);
        section.appendChild(confirmButton);

        applicationContent.appendChild(section);
    }


    async function confirmPlacement(selectedApplicationId, automatic = false) {

        try {

            const formData = new FormData();

            formData.append("organization_id", selectedApplicationId);
            formData.append("automatic", automatic ? "true" : "false");

            const response = await fetch(`${API_BASE_URL}/student/php/approved_organizations.php`, {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            const message = document.createElement("div");

            if (result.success === true && result.confirmed === true) {
                message.className = "placement-success";
            } else {
                message.className = "placement-error";
            }

            message.textContent = result.message || "No message was returned";

            applicationContent.appendChild(message);

            if (result.success === true && result.confirmed === true) {
                await loadApplication();
                return true;
            }

            return false;

        }
        catch (error) {

            console.error("Placement confirmation error:", error);

            alert("Unable to confirm your placement. Please try again.");

        }
    }


    function displayOrganizationTrackers(organizations, submittedAt) {

        if (!Array.isArray(organizations) || organizations.length === 0) {

            applicationContent.innerHTML += `
                <section class="tracking-card">
                    <p>No organization applications were found.</p>
                </section>
            `;

            return;
        }

        organizations.forEach(function (organization, index) {

            const status = String(
                organization.application_status || "pending"
            ).toLowerCase();

            const statusLabel = {
                pending: "Pending",
                approved: "Approved",
                rejected: "Rejected",
                withdrawn: "Withdrawn"
            };

            const statusClass = {
                pending: "status-pending",
                approved: "status-approved",
                rejected: "status-rejected",
                withdrawn: "status-withdrawn"
            };

            const submittedDate = formatDate(submittedAt);
            const reviewedDate = formatDate(organization.reviewed_at);

            const isPending = status === "pending";
            const isApproved = status === "approved";
            const isRejected = status === "rejected";
            const hasDecision = isApproved || isRejected;

            applicationContent.innerHTML += `

                <section class="tracking-card organization-tracker">

                    <div class="card-heading">

                        <h2>
                            Organization ${index + 1}:
                            ${escapeHTML(organization.organization_name)}
                        </h2>

                        <span class="status-badge ${statusClass[status] || 'status-pending'}">
                            ${escapeHTML(statusLabel[status] || status)}
                        </span>

                    </div>

                    <div class="details-grid">

                        <div class="detail-item">
                            <span>Organization Name</span>
                            <strong>${escapeHTML(organization.organization_name)}</strong>
                        </div>

                        <div class="detail-item">
                            <span>Industry</span>
                            <strong>${escapeHTML(organization.industry)}</strong>
                        </div>

                    </div>


                    <div class="card-heading">
                        <h2>Application Progress</h2>
                    </div>

                    <div class="timeline">

                        <div class="timeline-item completed">

                            <div class="timeline-marker"></div>

                            <h3>Application Submitted</h3>

                            <p>Your application was successfully submitted to this organization.</p>

                            <p>${escapeHTML(submittedDate)}</p>

                        </div>


                        <div class="timeline-item ${isPending ? 'current' : 'completed'}">

                            <div class="timeline-marker"></div>

                            <h3>Application Review</h3>

                            <p>
                       ${isPending
                    ? 'Your application is awaiting review by the organization.'
                    : 'The organization has completed reviewing your application.'
                }
                            </p>

                            <p>
                                ${isPending
                    ? 'Awaiting review'
                    : escapeHTML(reviewedDate)
                }
                            </p>

                        </div>


                        <div class="timeline-item ${hasDecision ? 'completed' : ''}">

                            <div class="timeline-marker"></div>

                            <h3>Organization Decision</h3>

                            <p>
                                ${isApproved
                    ? 'Congratulations! Your application has been approved.'
                    : isRejected
                        ? 'The organization has declined your application.'
                        : 'The organization has not made a final decision yet.'
                }
                            </p>

                            <p>
                                ${hasDecision
                    ? escapeHTML(reviewedDate)
                    : 'Awaiting decision'
                }
                            </p>

                        </div>

                    </div>

                    ${hasDecision ? `

                        <div class="organization-feedback">

                            <div class="card-heading">
                                <h2>Organization Feedback</h2>
                            </div>

                            <div class="feedback-box ${isRejected ? 'rejected' : ''}">

                                <h3>
                                    ${isApproved
                        ? 'Application Approved'
                        : 'Application Rejected'
                    }
                                </h3>

                                <p>
                                    ${escapeHTML(
                        organization.decision_reason ||
                        'No additional comments provided by the organization.'
                    )}
                                </p>

                            </div>

                        </div>

                    ` : ''}

                </section>

            `;

        });

    }

    loadApplication();

});

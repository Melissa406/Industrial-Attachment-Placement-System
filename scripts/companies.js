const API_BASE_URL = "https://industrial-attachment-placement-system-production.up.railway.app";

const industry = document.getElementById('studyFields');
const institutionList = document.querySelector('.institution-list');

try {
  async function isApplicationClosed() {

    const response = await fetch(`${API_BASE_URL}/student/php/get_application_deadline.php`,
                                 {
                                   credentials: "include"
                                 }
                                );

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Unable to retrieve deadline");
    }

    const deadline = result.closing_date;
    return !dayjs().isBefore(deadline);
  }

  if (industry && institutionList) {

    industry.addEventListener("change", async function () {

      const selectedIndustry = this.value;
      institutionList.innerHTML = "";

      if (!selectedIndustry) {
        return;
      }

      try {

        const applicationClosed = await isApplicationClosed();

        const url = `${API_BASE_URL}/student/php/companies.php?industry=` +
          encodeURIComponent(selectedIndustry);

        const response = await fetch(url,
                                     {
                                       credentials: "include"
                                     });

        if (!response.ok) {
          throw new Error("Failed to retrieve institutions");
        }

        const institutions = await response.json();

        if (!Array.isArray(institutions)) {
          throw new Error(
            institutions.message || "Invalid institution data received."
          );
        }

        let selectedInstitutions = JSON.parse(
          sessionStorage.getItem("selected_institutions") || "[]"
        );

        if (institutions.length === 0) {
          institutionList.textContent = "No institutions found";
          return;
        }

        const proceedBtn = document.createElement("button");
        proceedBtn.classList.add("proceed-btn");

        proceedBtn.textContent = "Proceed to application";

        proceedBtn.disabled = applicationClosed;

        proceedBtn.style.display =
          selectedInstitutions.length === 3 && !applicationClosed ? "block" : "none";

        proceedBtn.addEventListener("click", async function () {
          try {
            const closed = await isApplicationClosed();

            if (closed) {
              alert("The application period has closed.");
              proceedBtn.disabled = true;
              proceedBtn.style.display = "none";
              return;
            }

            if (selectedInstitutions.length !== 3) {
              alert("Please select exactly three organizations.");
              return;
            }

            window.location.href = "../html/student_application.html";

          } catch (error) {
            console.error(error);
            alert("Unable to verify the application deadline.");
          }

        });

        institutions.forEach(function (institution) {

          const card = document.createElement("div");
          card.classList.add("institution-card");

          const name = document.createElement("h3");
          name.textContent = institution.name;

          const location = document.createElement("p");
          location.textContent = institution.address;

          const capacity = document.createElement("p");

          capacity.textContent =
            "Available positions: " + institution.available_capacity;

          const button = document.createElement("button");

          if (
            !applicationClosed &&
            institution.can_apply === true &&
            Number(institution.available_capacity) > 0 &&
            institution.has_applied !== true
          ) {

            if (selectedInstitutions.includes(
              String(institution.institution_id)
            )) {

              button.textContent = "Selected";
              button.classList.add("selected-button");

            } else {

              button.textContent = "Apply";
              button.classList.add("apply-button");
            }

            button.addEventListener("click", async function () {

              try {
                const closed = await isApplicationClosed();

                if (closed) {
                  alert("The application period has closed.");
                  button.disabled = true;
                  proceedBtn.disabled = true;
                  proceedBtn.style.display = "none";
                  return;
                }

                const institution_id =
                  String(institution.institution_id);

                const index =
                  selectedInstitutions.indexOf(institution_id);

                if (index !== -1) {

                  selectedInstitutions.splice(index, 1);

                  button.textContent = "Apply";
                  button.classList.remove("selected-button");
                  button.classList.add("apply-button");

                } else {

                  if (selectedInstitutions.length >= 3) {

                    alert(
                      "You can only select a maximum of three organizations."
                    );

                    return;
                  }

                  selectedInstitutions.push(institution_id);

                  button.textContent = "Selected";
                  button.classList.add("selected-button");
                  button.classList.remove("apply-button");
                }

                proceedBtn.style.display =
                  selectedInstitutions.length === 3
                    ? "block"
                    : "none";

                sessionStorage.setItem(
                  "selected_institutions",
                  JSON.stringify(selectedInstitutions)
                );
              } catch (error) {
                console.error(error);
                alert("Unable to verify the application deadline");
              }

            });

          } else {
            if (applicationClosed) {
              button.textContent = "Applications Closed";
            } else if (institution.has_applied === true) {
              button.textContent = "Already Applied";
            } else if (institution.can_apply === false) {
              button.textContent = "Already Applied";
            }
            else {
              button.textContent = "No Positions Available";
            }

            button.disabled = true;
            button.classList.add("disabled-button");
            proceedBtn.style.display = "none";
          }

          card.append(
            name,
            location,
            capacity,
            button
          );

          institutionList.appendChild(card);

        });

        institutionList.appendChild(proceedBtn);

      } catch (error) {

        console.error("Error: ", error);

        institutionList.textContent =
          "Unable to retrieve institutions";
      }
    });
  }
} catch (error) {
  console.error('Error: ', error);
}

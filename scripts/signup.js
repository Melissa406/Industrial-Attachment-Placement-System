const API_BASE_URL = "https://industrial-attachment-placement-system-production.up.railway.app";

function createAccount() {

  const passwords = document.querySelectorAll("input.password");
  const passwordCovers = document.querySelectorAll(".password-cover");
  const showPasswords = document.querySelectorAll(".password-show")

  passwords.forEach(function (password, index) {
    const passwordCover = passwordCovers[index];
    const showPassword = showPasswords[index];

    passwordCover.addEventListener("click", function () {
      if (password.type === "password") {
        password.type = "text";
        passwordCover.style.display = "none";
        showPassword.style.display = "inline";
      } else {
        password.type = "password";
      }
    });

    showPassword.addEventListener("click", function () {
      if (password.type === "text") {
        password.type = "password";
        passwordCover.style.display = "inline";
        showPassword.style.display = "none";
      } else {
        password.type = "text";
      }
    });
  });
}

createAccount();

function passwordStrengthChecker() {

  const passwordInput = document.getElementById("original-password");
  const strengthProgress = document.getElementById("strength-progress");
  const strengthText = document.getElementById("strength-text");

  if (!passwordInput || !strengthProgress || !strengthText) {
    return;
  }

  const rules = {
    "require-length": password => password.length >= 8,
    "require-uppercase": password => /[A-Z]/.test(password),
    "require-lowercase": password => /[a-z]/.test(password),
    "require-number": password => /[0-9]/.test(password),
    "require-special": password => /[^A-Za-z0-9\s]/.test(password)
  };

  passwordInput.addEventListener("input", function () {

    const password = passwordInput.value;
    let score = 0;

    for (const rule in rules) {

      const passed = rules[rule](password);
      const requirement = document.getElementById(rule);

      if (requirement) {
        requirement.classList.toggle("valid", passed);
      }

      if (passed) {
        score++;
      }
    }

    strengthProgress.style.width = (score * 20) + "%";

    if (password.length === 0) {

      strengthText.textContent = "Password strength: Not entered";
      strengthProgress.style.background = "#e2e8f0";
      strengthText.style.color = "#64748b";

    } else if (score <= 2) {

      strengthText.textContent = "Password strength: Weak";
      strengthProgress.style.background = "#dc2626";
      strengthText.style.color = "#dc2626";

    } else if (score <= 4) {

      strengthText.textContent = "Password strength: Medium";
      strengthProgress.style.background = "#f59e0b";
      strengthText.style.color = "#d97706";

    } else {

      strengthText.textContent = "Password strength: Strong";
      strengthProgress.style.background = "#16a34a";
      strengthText.style.color = "#15803d";
    }

  });
}

passwordStrengthChecker();

function login() {

  const passwordCover = document.querySelector(".password-cover");
  const existingPassword = document.getElementById("existing-password");
  const showPassword = document.querySelector(".password-show");

  if (passwordCover && existingPassword && showPassword) {

    passwordCover.addEventListener("click", function () {
      if (existingPassword.type === "password") {
        existingPassword.type = "text";
        passwordCover.style.display = "none";
        showPassword.style.display = "inline";
      } else {
        existingPassword.type = "password";
      }
    });

    showPassword.addEventListener("click", function () {
      if (existingPassword.type === "text") {
        existingPassword.type = "password";
        passwordCover.style.display = "inline";
        showPassword.style.display = "none";
      } else {
        existingPassword.type = "text";
      }
    });
  }
}

login();

function changePassword() {
  const passwordCovers = document.querySelectorAll(".password-cover");
  const newPasswords = document.querySelectorAll(".new-password");
  const showPasswords = document.querySelectorAll(".password-show");

  newPasswords.forEach(function (password, index) {
    const passwordCover = passwordCovers[index];
    const showPassword = showPasswords[index];

    passwordCover.addEventListener("click", function () {
      if (password.type === "password") {
        password.type = "text";
        passwordCover.style.display = "none";
        showPassword.style.display = "inline";
      } else {
        password.type = "password";
      }
    });

    showPassword.addEventListener("click", function () {
      if (password.type === "text") {
        password.type = "password";
        passwordCover.style.display = "inline";
        showPassword.style.display = "none";
      } else {
        password.type = "text";
      }
    });
  });
}
changePassword();

function resetPassword() {
  const password = document.querySelector('.reset-password');
  const passwordCover = document.querySelector('.cover-password');
  const passwordShow = document.querySelector('.show-password');

  if (password && passwordCover && passwordShow) {

    passwordCover.addEventListener("click", function () {
      if (password.type === "password") {
        password.type = "text";
        passwordCover.style.display = "none";
        passwordShow.style.display = "inline";
      } else {
        password.type = "password";
      }
    });

    passwordShow.addEventListener("click", function () {
      if (password.type === "text") {
        password.type = "password";
        passwordShow.style.display = "none";
        passwordCover.style.display = "inline";
      } else {
        password.type = "text";
      }
    });
  }
}
resetPassword();

const forms = document.querySelectorAll(".form-submission");

const successMessage = document.querySelector('.message-success');
forms.forEach(function (form) {
  if (form) {
    if (form.id === "login-form") {
      form.addEventListener("submit", async function (event) {
        event.preventDefault();

        const isValid = validateLogin();
        if (isValid === false) {
          return;
        }

        const formData = new FormData(form);

        try {
          const response = await fetch(form.action, {
            method: "POST",
            body: formData
          });

          const result = await response.text();
          const message = document.querySelector(".message-success");

          if (result.trim() === 'loginSuccess') {
            message.textContent = 'You have successfully logged in';
            message.hidden = false;
            setTimeout(function () {
              window.location.href = `${API_BASE_URL}/student/php/dashboard.php`;
            }, 3000);
          } else if (result.trim() === 'loginFailure') {
            message.textContent = 'Invalid Login';
            message.hidden = false;
          } else {
            console.log("Unexpected PHP response:", result);
            message.textContent = 'An error occurred during login.';
            message.hidden = false;
          }
        } catch (error) {
          console.log(error);
          alert('Something went wrong. Please try again.');
        }
      });
    }

    else if (form.id === "admin-login-form") {
      form.addEventListener("submit", async function (event) {
        event.preventDefault();

        const isValid = validateLogin();
        if (isValid === false) {
          return;
        }

        const formData = new FormData(form);

        try {
          const response = await fetch(form.action, {
            method: "POST",
            body: formData
          });

          const result = await response.text();
          const message = document.querySelector(".message-success");

          if (result.trim() === 'loginSuccess') {
            message.textContent = 'You have successfully logged in';
            message.hidden = false;
            setTimeout(function () {
              window.location.href = `${API_BASE_URL}/Admin/php/dashboard.php`;
            }, 3000);
          } else if (result.trim() === 'loginFailure') {
            message.textContent = 'Invalid Login';
            message.hidden = false;
          } else {
            console.log("Unexpected PHP response:", result);
            message.textContent = 'An error occurred during login.';
            message.hidden = false;
          }
        } catch (error) {
          console.log(error);
          alert('Something went wrong. Please try again.');
        }
      });
    }

    else if (form.id === "orgAdmin-login-form") {
      form.addEventListener("submit", async function (event) {
        event.preventDefault();

        const isValid = validateLogin();
        if (isValid === false) {
          return;
        }

        const formData = new FormData(form);

        try {
          const response = await fetch(form.action, {
            method: "POST",
            body: formData
          });

          const result = await response.text();
          const message = document.querySelector(".message-success");

          if (result.trim() === 'loginSuccess') {
            message.textContent = 'You have successfully logged in';
            message.hidden = false;
            setTimeout(function () {
              window.location.href = `${API_BASE_URL}/organization-admin/php/dashboard.php`;
            }, 3000);
          } else if (result.trim() === 'loginFailure') {
            message.textContent = 'Invalid Login';
            message.hidden = false;
          } else {
            console.log("Unexpected PHP response:", result);
            message.textContent = 'An error occurred during login.';
            message.hidden = false;
          }
        } catch (error) {
          console.log(error);
          alert('Something went wrong. Please try again.');
        }
      });
    }

    else if (form.id === "create-account-form") {
      form.addEventListener("submit", async function (event) {
        event.preventDefault();

        const isValid = validateSignup();
        if (isValid === false) {
          return;
        }

        const formData = new FormData(form);

        try {
          const response = await fetch(form.action, {
            method: "POST",
            body: formData
          });

          const result = await response.text();
          const message = document.querySelector(".message-success");

          if (result.trim() === "passwordFailure") {
            message.textContent = "Passwords Do not match";
            message.hidden = false;
          } else if (result.trim() === "usernameFailure") {
            message.textContent = "Username already exists";
            message.hidden = false;
          } else if (result.trim() === "success") {
            message.textContent = "Account created successfully!";
            message.hidden = false;
            setTimeout(function () {
              window.top.location.href = "../html/login.html";
            }, 3000);
          }
          else {
            console.log("Unexpected PHP response:", result);
            message.textContent = 'An error occurred during login.';
            message.hidden = false;
          }
        } catch (error) {
          console.log(error);
          alert("Something went wrong. Please try again.");
        }
      });
    }

    else if (form.id === "change-password-form") {
      form.addEventListener("submit", async function (event) {
        event.preventDefault();

        const isValid = validateChange();

        if (isValid === false) {
          return;
        }

        const formData = new FormData(form);

        try {
          const response = await fetch(form.action, {
            method: "POST",
            body: formData
          });

          const result = await response.text();
          const message = document.querySelector(".message-success");

          if (result.trim() === "success") {
            message.textContent = "Password has been reset successfully!";
            message.hidden = false;

            setTimeout(function () {
              window.top.location.href = "../php/dashboard.php";
            }, 3000);

          } else if (result.trim() === "accountFailure") {
            message.textContent = "Account not found!";
            message.hidden = false;

          } else if (result.trim() === "passwordFailure") {
            message.textContent = "Incorrect current password";
            message.hidden = false;

          } else if (result.trim() === "similarityFailure") {
            message.textContent = "New Password cannot be same as old password";
            message.hidden = false;

          } else {
            console.log("Unexpected PHP response:", result);
            message.textContent = 'An error occurred during login.';
            message.hidden = false;
          }

        } catch (error) {
          console.error(error);
          alert("Something went wrong. Please try again.");
        }
      });

    } else if (form.id === "reset-password-form") {
      form.addEventListener("submit", async function (event) {
        event.preventDefault();

        const isValid = validateReset();
        if (isValid === false) {
          return;
        }

        const formData = new FormData(form);

        try {
          const response = await fetch(form.action, {
            method: "POST",
            body: formData
          });

          const result = await response.text();
          const message = document.querySelector(".message-success");

          if (result.trim() === "success") {
            message.textContent = "Password has been changed successfully!";
            message.hidden = false;

            setTimeout(function () {
              window.location.href = "../html/login.html";
            }, 3000);
          } else if (result.trim() === 'failure') {
            message.textContent = 'Password not changed';
            message.hidden = false;
          }
          else {
            console.log("Unexpected PHP response:", result);
            message.textContent = 'An error occurred while reseting the password.';
            message.hidden = false;
          }
        } catch (error) {
          console.log(error);
          alert("Something went wrong. Please try again");
        }
      });
    }
  }
});

function getValue(id) {
  const element = document.getElementById(id);
  return element ? element.value.trim() : "";
}

function showError(message, fieldId) {
  const errorElement = document.getElementById(fieldId + "-error");
  if (errorElement) {
    errorElement.textContent = message;
    errorElement.style.color = "red";
    errorElement.style.display = "block";
  }

  const field = document.getElementById(fieldId);
  if (field) {
    field.focus();
  }

  return false;

}


function clearError() {
  forms.forEach(function (form) {
    form.querySelectorAll("input").forEach(function (field) {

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
  });
}

function validateLogin() {
  const username = getValue("username");
  const password = getValue("existing-password");

  if (username === "") {
    return showError("Enter your username.", "username");
  }

  if (password === "") {
    return showError("Enter your password", "existing-password")
  }
}
clearError();

function validateSignup() {
  const username = getValue("username");
  const originalPassword = getValue("original-password");
  const confirmPassword = getValue("confirmPassword");
  const firstName = getValue("firstName");
  const surname = getValue("surname");

  if (username === "") {
    return showError("Enter your username.", "username");
  }

  if (originalPassword === "") {
    return showError("Enter your password.", "original-password");
  }

  const passwordRequirements = [
    originalPassword.length >= 8,
    /[A-Z]/.test(originalPassword),
    /[a-z]/.test(originalPassword),
    /[0-9]/.test(originalPassword),
    /[^A-Za-z0-9\s]/.test(originalPassword)
  ];

  if (!passwordRequirements.every(Boolean)) {
    return showError(
      "Password must contain at least 8 characters, uppercase, lowercase, number and special character.",
      "original-password"
    );
  }

  if (confirmPassword === "") {
    return showError("Confirm your password.", "confirmPassword");
  }

  if (originalPassword !== confirmPassword) {
    return showError("Passwords do not match!", "confirmPassword");
  }

  if (firstName === "") {
    return showError("Enter your first name.", "firstName");

  }

  if (surname === "") {
    return showError("Enter your surname.", "surname");

  }

  return true;

}
clearError();

function validateChange() {
  const username = getValue("email");
  const oldPassword = getValue("password");
  const newPassword = getValue("NewPassword");

  if (username === "") {
    return showError("Enter your username.", "email");
  }

  if (oldPassword === "") {
    return showError("Enter your old Password", "password");
  }

  if (newPassword === "") {
    return showError("Enter your new password", "NewPassword")
  }

  if (newPassword === oldPassword) {
    return showError("New password cannot be same as old password", "NewPassword")
  }
}
clearError();

function validateReset() {
  const username = getValue("username");
  const password = getValue("new-password");

  if (username === "") {
    return showError("Enter your username.", "username");
  }

  if (password === "") {
    return showError("Enter a password.", "new-password");
  }
}
clearError();

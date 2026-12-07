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

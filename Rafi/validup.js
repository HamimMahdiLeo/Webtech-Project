const form = document.getElementById("signUpForm");

if (form) {
  form.addEventListener("submit", function (event) {
    // event.preventDefault();
    clearErrors();

    let fullName = document.getElementById("fullName");
    let email = document.getElementById("email");
    let password = document.getElementById("password");
    let confirmPassword = document.getElementById("confirmPassword");
    let terms = document.getElementById("terms");
    let valid = true;

    // Name validation
    if (fullName.value.trim() === "") {
      showError(fullName, "nameError", "Full name is required.");
      valid = false;
    } else if (fullName.value.trim().length < 3) {
      showError(fullName, "nameError", "Name must be at least 3 characters.");
      valid = false;
    } else {
      showSuccess(fullName);
    }

    // Email validation
    if (email.value.trim() === "") {
      showError(email, "emailError", "Email is required.");
      valid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
      showError(email, "emailError", "Invalid email address.");
      valid = false;
    } else {
      showSuccess(email);
    }

    // Password validation
    if (password.value === "") {
      showError(password, "passwordError", "Password is required.");
      valid = false;
    } else if (password.value.length < 6) {
      showError(password, "passwordError", "Password must be at least 6 characters.");
      valid = false;
    } else {
      showSuccess(password);
    }
    // Confirm password validation
    if (confirmPassword.value === "") {
      showError(confirmPassword, "confirmPasswordError", "Please confirm your password.");
      valid = false;
    } else if (confirmPassword.value !== password.value) {
      showError(confirmPassword, "confirmPasswordError", "Passwords do not match.");
      valid = false;
    } else {
      showSuccess(confirmPassword);
    }

    

    // Terms validation
    if (!terms.checked) {
      document.getElementById("termsError").innerHTML = "You must agree to the Terms & Conditions.";
      valid = false;
    }

    if (!valid) {
      event.preventDefault();
    }
  });
}

function showError(input, errorId, message) {
  input.classList.add("errorBorder");
  input.classList.remove("successBorder");
  document.getElementById(errorId).innerHTML = message;
}

function showSuccess(input) {
  input.classList.remove("errorBorder");
  input.classList.add("successBorder");
}

function clearErrors() {
  let errors = document.querySelectorAll(".error");
  errors.forEach(function (item) {
    item.innerHTML = "";
  });

  let fields = document.querySelectorAll("input");
  fields.forEach(function (field) {
    field.classList.remove("errorBorder");
    field.classList.remove("successBorder");
  });

  document.getElementById("signUpMessage").innerHTML = "";
}
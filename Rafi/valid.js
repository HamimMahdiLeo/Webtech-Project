const form = document.getElementById("loginForm");

if (form) {
  form.addEventListener("submit", function (event) {

    event.preventDefault(); // prevent the reload

    clearErrors();

    let email = document.getElementById("email");
    let password = document.getElementById("password");

    let valid = true;

    // Email Validation

    if (email.value.trim() === "") {

        showError(email, "emailError", "Email is required.");

        valid = false;

    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {

        showError(email, "emailError", "Invalid email address.");

        valid = false;

    } else {

        showSuccess(email);

    }

    // Password Validation

  if (password.value === "") {
      showError(password, "passwordError", "Password is required.");
      valid = false;
    } else if (password.value.length < 6) {
      showError(password, "passwordError", "Password must be at least 6 characters.");
      valid = false;
    } else {
      showSuccess(password);
    }

    //ajex
     if (valid) {
      let xhttp = new XMLHttpRequest();
      xhttp.open("POST", "signin.php", true);
      xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

      xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          let msg = document.getElementById("loginMessage");

          if (this.responseText.trim() === "success") {
            window.location.href = "index.php?login=success";
          } else {
            msg.innerHTML = this.responseText;
            msg.style.color = "red";
          }
        }
      };

      xhttp.send(
        "email=" + encodeURIComponent(email.value.trim()) +
        "&password=" + encodeURIComponent(password.value)
      );
    }
    });
}

   

// ---------- Functions ----------

// Show Error

function showError(input, errorId, message) {

    input.classList.add("errorBorder");

    input.classList.remove("successBorder");

    document.getElementById(errorId).innerHTML = message;

}


// Show Success

function showSuccess(input) {

    input.classList.remove("errorBorder");

    input.classList.add("successBorder");

}


// Clear Errors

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

    document.getElementById("loginMessage").innerHTML = "";

}
if (window.location.search.includes("signup=success")) {
    let msg = document.getElementById("loginMessage");
    if (msg) {
        msg.innerHTML = "Sign up successful! Please sign in.";
        msg.style.color = "#c6ff00";
    }
}
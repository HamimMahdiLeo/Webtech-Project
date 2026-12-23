
const roleButtons = document.querySelectorAll(".role");
const emailInput = document.getElementById("email");
const passwordInput = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");
const eyeIcon = document.getElementById("eyeIcon");
const loginForm = document.getElementById("loginForm");


let selectedRole = "Customer";



roleButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        roleButtons.forEach(function (b) {
            b.classList.remove("active");
        });
        button.classList.add("active");
        selectedRole = button.dataset.role;
    });
});



togglePassword.addEventListener("click", function () {
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.textContent = "◎";
    } else {
        passwordInput.type = "password";
        eyeIcon.textContent = "◉";
    }
});



function showError(input, message) {
    clearError(input);                       
    input.classList.add("error");           

    let msg = document.createElement("small");
    msg.className = "error-msg";
    msg.textContent = message;

    let place = input.parentElement.classList.contains("password-box")
        ? input.parentElement
        : input;
    place.insertAdjacentElement("afterend", msg);
}

function clearError(input) {
    input.classList.remove("error");

    let place = input.parentElement.classList.contains("password-box")
        ? input.parentElement
        : input;
    let next = place.nextElementSibling;
    if (next && next.classList.contains("error-msg")) {
        next.remove();
    }
}


function checkEmailOrPhone(value) {
    if (value === "") {
        return "Email or phone is required.";
    }
    if (!isNaN(value)) {
        if (value.length !== 11 || value.slice(0, 2) !== "01") {
            return "Phone must be 11 digits and start with 01.";
        }
    } else {
        if (value.indexOf("@") === -1 || value.indexOf(".") === -1) {
            return "Enter a valid email address.";
        }
    }
    return "";
}

function checkPassword(value) {
    if (value === "") {
        return "Password is required.";
    }
    if (value.length < 8) {
        return "Password must be at least 8 characters.";
    }
    return "";
}


emailInput.addEventListener("input", function () {
    clearError(emailInput);
});
passwordInput.addEventListener("input", function () {
    clearError(passwordInput);
});


loginForm.addEventListener("submit", function (event) {
    event.preventDefault();

    let email = emailInput.value.trim();
    let password = passwordInput.value;

    let emailError = checkEmailOrPhone(email);
    let passwordError = checkPassword(password);

    clearError(emailInput);
    clearError(passwordInput);

    if (emailError !== "") {
        showError(emailInput, emailError);
    }
    if (passwordError !== "") {
        showError(passwordInput, passwordError);
    }

    if (emailError !== "" || passwordError !== "") {
        return;
    }

    alert("Login Attempt!\nRole: " + selectedRole + "\nEmail/Phone: " + email);
});


document.getElementById("forgotPassword").addEventListener("click", function (event) {
    event.preventDefault();
    alert("Forgot Password page will open here.");
});

document.getElementById("createAccount").addEventListener("click", function (event) {
    event.preventDefault();
    alert("Create Account page will open here.");
});

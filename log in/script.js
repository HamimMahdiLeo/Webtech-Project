// ===== 1. SELECT =====
const roleButtons = document.querySelectorAll(".role");
const emailInput = document.getElementById("email");
const passwordInput = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");
const eyeIcon = document.getElementById("eyeIcon");
const loginForm = document.getElementById("loginForm");

// ===== 4. REMEMBER =====
let selectedRole = "Customer";


// ===== Role buttons (one loop for all buttons) =====
roleButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        // clean slate: sob theke active remove
        roleButtons.forEach(function (b) {
            b.classList.remove("active");
        });
        // clicked button e active
        button.classList.add("active");
        selectedRole = button.dataset.role;
    });
});


// ===== Password show / hide =====
togglePassword.addEventListener("click", function () {
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.textContent = "◎";
    } else {
        passwordInput.type = "password";
        eyeIcon.textContent = "◉";
    }
});


// ===== Error show / clear =====
function showError(input, message) {
    clearError(input);                       // age purono error muche felo
    input.classList.add("error");            // lal border (CSS class)

    let msg = document.createElement("small");
    msg.className = "error-msg";
    msg.textContent = message;

    // password field e box er pore, onno field e input er pore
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


// ===== Check functions (error message return kore, thik hole "") =====
function checkEmailOrPhone(value) {
    if (value === "") {
        return "Email or phone is required.";
    }
    // shudhu number hole phone, na hole email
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


// ===== Type korle error muche jabe =====
emailInput.addEventListener("input", function () {
    clearError(emailInput);
});
passwordInput.addEventListener("input", function () {
    clearError(passwordInput);
});


// ===== Form submit =====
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

    // kono error thakle ekhanei thamo
    if (emailError !== "" || passwordError !== "") {
        return;
    }

    alert("Login Attempt!\nRole: " + selectedRole + "\nEmail/Phone: " + email);
});


// ===== Other links =====
document.getElementById("forgotPassword").addEventListener("click", function (event) {
    event.preventDefault();
    alert("Forgot Password page will open here.");
});

document.getElementById("createAccount").addEventListener("click", function (event) {
    event.preventDefault();
    alert("Create Account page will open here.");
});

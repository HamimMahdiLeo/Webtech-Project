const form = document.getElementById("deliveryForm");
const vehicleSelect = document.getElementById("vehicle");
const bikeDetails = document.getElementById("bikeDetails");
const bikeNameInput = document.getElementById("bikeName");
const bikeNumberInput = document.getElementById("bikeNumber");

// Show or hide bike fields based on vehicle selection
vehicleSelect.addEventListener("change", function () {
    if (this.value === "bike") {
        bikeDetails.style.display = "block";
    } else {
        bikeDetails.style.display = "none";
        bikeNameInput.value = "";
        bikeNumberInput.value = "";
        document.getElementById("bikeNameError").textContent = "";
        document.getElementById("bikeError").textContent = "";
    }
});

// Toggle password visibility
function togglePassword(inputId, icon) {
    const input = document.getElementById(inputId);
    if (input.type === "password") {
        input.type = "text";
        icon.textContent = "🙈";
    } else {
        input.type = "password";
        icon.textContent = "👁";
    }
}

// Clear all error spans
function clearErrors() {
    const errorIds = [
        "nameError", "phoneError", "genderError", "emailError",
        "addressError", "nidError", "bloodError", "areaError",
        "vehicleError", "bikeNameError", "bikeError",
        "passwordError", "confirmError"
    ];
    errorIds.forEach(function (id) {
        const el = document.getElementById(id);
        if (el) el.textContent = "";
    });
}

form.addEventListener("submit", function (event) {
    event.preventDefault();
    clearErrors();

    let valid = true;

    const fullName = document.getElementById("fullName").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const gender = document.getElementById("gender").value;
    const email = document.getElementById("email").value.trim();
    const address = document.getElementById("address").value.trim();
    const nid = document.getElementById("nid").value.trim();
    const blood = document.getElementById("blood").value;
    const area = document.getElementById("area").value;
    const vehicle = vehicleSelect.value;
    const bikeName = bikeNameInput.value.trim();
    const bikeNumber = bikeNumberInput.value.trim();
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirmPassword").value;

    // 1. Full Name
    if (fullName === "") {
        document.getElementById("nameError").textContent = "Full name is required.";
        valid = false;
    } else if (!/^[A-Za-z .]{3,}$/.test(fullName)) {
        document.getElementById("nameError").textContent = "Enter a valid name (at least 3 letters).";
        valid = false;
    }

    // 2. Phone Number (BD 11 digits)
    if (phone === "") {
        document.getElementById("phoneError").textContent = "Phone number is required.";
        valid = false;
    } else if (!/^01[3-9][0-9]{8}$/.test(phone)) {
        document.getElementById("phoneError").textContent = "Enter a valid 11-digit BD number (01XXXXXXXXX).";
        valid = false;
    }

    // 3. Gender
    if (gender === "") {
        document.getElementById("genderError").textContent = "Please select your gender.";
        valid = false;
    }

    // 4. Email
    if (email === "") {
        document.getElementById("emailError").textContent = "Email is required.";
        valid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        document.getElementById("emailError").textContent = "Enter a valid email address.";
        valid = false;
    }

    // 5. Address
    if (address === "") {
        document.getElementById("addressError").textContent = "Present address is required.";
        valid = false;
    } else if (address.length < 5) {
        document.getElementById("addressError").textContent = "Address must be at least 5 characters.";
        valid = false;
    }

    // 6. NID Number
    if (nid === "") {
        document.getElementById("nidError").textContent = "NID number is required.";
        valid = false;
    } else if (!/^[0-9]{10}$|^[0-9]{13}$|^[0-9]{17}$/.test(nid)) {
        document.getElementById("nidError").textContent = "NID must be 10, 13, or 17 digits.";
        valid = false;
    }

    // 7. Blood Group
    if (blood === "") {
        document.getElementById("bloodError").textContent = "Please select your blood group.";
        valid = false;
    }

    // 8. Operating Area
    if (area === "") {
        document.getElementById("areaError").textContent = "Please select an operating area.";
        valid = false;
    }

    // 9. Vehicle
    if (vehicle === "") {
        document.getElementById("vehicleError").textContent = "Please select a vehicle type.";
        valid = false;
    } else if (vehicle === "bike") {
        // Bike Name
        if (bikeName === "") {
            document.getElementById("bikeNameError").textContent = "Bike name is required.";
            valid = false;
        } else if (bikeName.length < 2) {
            document.getElementById("bikeNameError").textContent = "Enter a valid bike name.";
            valid = false;
        }

        // Bike Registration Number:
        // [Metro/District Name]-[Class Letter]-[Series Number]-[Registration Number]
        // Example: Dhaka Metro-L-11-1229 or ঢাকা মেট্রো-ল-১১-১২২৯
        const bikeRegexEn = /^[A-Za-z ]+-[A-Za-z]{1,2}-[0-9]{2}-[0-9]{4}$/;
        const bikeRegexBn = /^[\u0980-\u09FF ]+-[\u0980-\u09FF]{1,3}-[\u09E6-\u09EF]{2}-[\u09E6-\u09EF]{4}$/;

        if (bikeNumber === "") {
            document.getElementById("bikeError").textContent = "Bike registration number is required.";
            valid = false;
        } else if (!bikeRegexEn.test(bikeNumber) && !bikeRegexBn.test(bikeNumber)) {
            document.getElementById("bikeError").textContent =
                "Use format: Dhaka Metro-L-11-1229 (or ঢাকা মেট্রো-ল-১১-১২২৯).";
            valid = false;
        }
    }

    // 10. Password
    if (password === "") {
        document.getElementById("passwordError").textContent = "Password is required.";
        valid = false;
    } else if (password.length < 8) {
        document.getElementById("passwordError").textContent = "Password must be at least 8 characters.";
        valid = false;
    }

    // 11. Confirm Password
    if (confirmPassword === "") {
        document.getElementById("confirmError").textContent = "Please confirm your password.";
        valid = false;
    } else if (password !== confirmPassword) {
        document.getElementById("confirmError").textContent = "Passwords do not match.";
        valid = false;
    }

    if (valid) {
        form.submit();
    }
});

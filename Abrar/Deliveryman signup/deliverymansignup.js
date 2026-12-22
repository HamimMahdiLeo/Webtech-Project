// Show and Hide Password
function togglePassword(id, button) {

    let password = document.getElementById(id);

    if (password.type === "password") {

        password.type = "text";
        button.innerText = "🙈";

    } else {

        password.type = "password";
        button.innerText = "👁";

    }
}


// Show Bike Fields only when Bike is selected
function toggleBikeDetails() {

    let isBike = document.getElementById("vehicle").value === "bike";

    document.getElementById("bikeDetails").style.display = isBike ? "block" : "none";
    document.getElementById("bikeName").required = isBike;
    document.getElementById("bikeNumber").required = isBike;

}

document.getElementById("vehicle").addEventListener("change", toggleBikeDetails);
toggleBikeDetails();


// Form Submission
document.getElementById("signupForm").addEventListener("submit", function(event) {

    // Get Input Values
    let name = document.getElementById("name").value.trim();

    let phone = document.getElementById("phone").value.trim();

    let gender = document.getElementById("gender").value;

    let email = document.getElementById("email").value.trim();

    let password = document.getElementById("password").value;

    let confirmPassword = document.getElementById("confirmPassword").value;


    let address = document.getElementById("address").value.trim();

    let nid = document.getElementById("nid").value.trim();

    let vehicle = document.getElementById("vehicle").value;

    let bikeName = document.getElementById("bikeName").value.trim();

    let bikeNumber = document.getElementById("bikeNumber").value.trim();


    // Full Name Validation
    if (!/^[A-Za-z .]{3,}$/.test(name)) {

        event.preventDefault();
        alert("Please enter a valid full name!");
        return;

    }


    // Phone Validation
    if (!/^01[3-9]\d{8}$/.test(phone)) {

        event.preventDefault();
        alert("Please enter a valid Bangladeshi phone number!");
        return;

    }


    // Address Validation
    if (address.length < 5) {

        event.preventDefault();
        alert("Address must be at least 5 characters!");
        return;

    }


    // NID Validation
    if (!/^(\d{10}|\d{13}|\d{17})$/.test(nid)) {

        event.preventDefault();
        alert("NID must be 10, 13, or 17 digits!");
        return;

    }


    // Bike Validation
    if (vehicle === "bike") {

        let formatEn = /^[A-Za-z ]+-[A-Za-z]{1,2}-\d{2}-\d{4}$/;
        let formatBn = /^[\u0980-\u09FF ]+-[\u0980-\u09FF]{1,3}-[\u09E6-\u09EF]{2}-[\u09E6-\u09EF]{4}$/;

        if (bikeName.length < 2) {

            event.preventDefault();
            alert("Please enter a valid bike name!");
            return;

        }

        if (!formatEn.test(bikeNumber) && !formatBn.test(bikeNumber)) {

            event.preventDefault();
            alert("Bike number format: Dhaka Metro-L-11-1229");
            return;

        }

    }


    // Password Length Validation
    if (password.length < 8) {

        event.preventDefault();
        alert("Password must contain at least 8 characters!");
        return;

    }


    // Password Matching
    if (password !== confirmPassword) {

        event.preventDefault();
        alert("Passwords do not match!");
        return;

    }

});

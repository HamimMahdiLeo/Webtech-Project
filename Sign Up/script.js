const storageKey = "threadedStoriesUsers";

const roleInfo = {
  customer: {
    tag: "JOIN THE CLUB",
    title: "Customer Sign Up",
    subtitle: "Find your colours. Wear your story. Create an account for your next jersey.",
    btn: "SIGN UP AS CUSTOMER &rarr;"
  },
  delivery: {
    tag: "ON THE MOVE",
    title: "Delivery Man Sign Up",
    subtitle: "Bring the game to their doorstep. Join our delivery team in Dhaka.",
    btn: "SIGN UP AS DELIVERY MAN &rarr;"
  },
  admin: {
    tag: "TEAM ACCESS",
    title: "Admin Sign Up",
    subtitle: "Behind every great match-day order is a great team. Join the workspace.",
    btn: "SIGN UP AS ADMIN &rarr;"
  }
};

const errorIds = [
  "fullNameError",
  "phoneError",
  "genderError",
  "emailError",
  "customerAddressError",
  "presentAddressError",
  "nidError",
  "bloodGroupError",
  "operatingAreaError",
  "bikeRegError",
  "passwordError",
  "confirmPasswordError"
];

// Switch between Customer, Delivery Man, and Admin
function setRole(role) {
  document.getElementById("role").value = role;

  document.getElementById("tabCustomer").className = "role-tab";
  document.getElementById("tabDelivery").className = "role-tab";
  document.getElementById("tabAdmin").className = "role-tab";

  if (role === "customer") {
    document.getElementById("tabCustomer").className = "role-tab active";
    document.getElementById("customerFields").style.display = "block";
    document.getElementById("deliveryFields").style.display = "none";
  } else if (role === "delivery") {
    document.getElementById("tabDelivery").className = "role-tab active";
    document.getElementById("customerFields").style.display = "none";
    document.getElementById("deliveryFields").style.display = "block";
  } else {
    document.getElementById("tabAdmin").className = "role-tab active";
    document.getElementById("customerFields").style.display = "none";
    document.getElementById("deliveryFields").style.display = "none";
  }

  clearErrors();

  document.getElementById("roleTag").innerHTML = roleInfo[role].tag;
  document.getElementById("formTitle").innerHTML = roleInfo[role].title;
  document.getElementById("formSubtitle").innerHTML = roleInfo[role].subtitle;
  document.getElementById("submitBtn").innerHTML = roleInfo[role].btn;
}

// Show bike registration box only when Bike is selected
function checkVehicle() {
  let vehicle = document.getElementById("vehicleType").value;
  let bikeBox = document.getElementById("bikeRegBox");

  if (vehicle === "Bike") {
    bikeBox.style.display = "block";
  } else {
    bikeBox.style.display = "none";
    document.getElementById("bikeRegError").innerHTML = "";
  }
}

document.getElementById("vehicleType").addEventListener("change", checkVehicle);

// Show or hide password
function togglePass(inputId, btnId) {
  let box = document.getElementById(inputId);
  let btn = document.getElementById(btnId);

  if (box.type === "password") {
    box.type = "text";
    btn.innerHTML = "Hide";
  } else {
    box.type = "password";
    btn.innerHTML = "Show";
  }
}

// Clear all error messages
function clearErrors() {
  for (let i = 0; i < errorIds.length; i++) {
    document.getElementById(errorIds[i]).innerHTML = "";
  }
}

// Show one error message
function showError(id, msg) {
  document.getElementById(id).innerHTML = msg;
}

// Check if a string has only digits (0-9)
function onlyDigits(text) {
  if (text.length === 0) {
    return false;
  }
  for (let i = 0; i < text.length; i++) {
    if (text[i] < "0" || text[i] > "9") {
      return false;
    }
  }
  return true;
}

// Validate form and save user to localStorage
function validateForm() {
  clearErrors();

  let role = document.getElementById("role").value;
  let name = document.getElementById("fullName").value.trim();
  let phone = document.getElementById("phone").value.trim();
  let gender = document.getElementById("gender").value;
  let email = document.getElementById("email").value.trim();
  let pass = document.getElementById("password").value;
  let cpass = document.getElementById("confirmPassword").value;

  let ok = true;

  // Common checks
  if (name.length < 3) {
    showError("fullNameError", "Enter your full name (minimum 3 characters).");
    ok = false;
  }

  let validPhone = phone.length === 11 &&
                   onlyDigits(phone) &&
                   phone.slice(0, 2) === "01" &&
                   phone[2] >= "3" &&
                   phone[2] <= "9";

  if (!validPhone) {
    showError("phoneError", "Enter a valid 11-digit BD phone number (01XXXXXXXXX).");
    ok = false;
  }

  if (gender === "") {
    showError("genderError", "Please select your gender.");
    ok = false;
  }

  let atPos = email.indexOf("@");
  let dotPos = email.lastIndexOf(".");
  let validEmail = atPos > 0 &&
                   dotPos > atPos + 1 &&
                   dotPos < email.length - 1 &&
                   email.indexOf(" ") === -1;

  if (!validEmail) {
    showError("emailError", "Enter a valid email address.");
    ok = false;
  }

  let user = {
    id: "user-" + Date.now(),
    role: role,
    fullName: name,
    phone: phone,
    gender: gender,
    email: email
  };

  // Customer checks
  if (role === "customer") {
    let addr = document.getElementById("customerAddress").value.trim();
    if (addr.length < 8) {
      showError("customerAddressError", "Enter your full delivery address.");
      ok = false;
    }
    user.address = addr;
  }

  // Delivery Man checks
  if (role === "delivery") {
    let addr = document.getElementById("presentAddress").value.trim();
    let nid = document.getElementById("nid").value.trim();
    let blood = document.getElementById("bloodGroup").value;
    let area = document.getElementById("operatingArea").value;
    let vehicle = document.getElementById("vehicleType").value;
    let bike = document.getElementById("bikeReg").value.trim();

    if (addr.length < 8) {
      showError("presentAddressError", "Enter your present address.");
      ok = false;
    }

    let validNid = onlyDigits(nid) &&
                   (nid.length === 10 || nid.length === 13 || nid.length === 17);

    if (!validNid) {
      showError("nidError", "Enter a valid 10, 13, or 17-digit NID number.");
      ok = false;
    }

    if (blood === "") {
      showError("bloodGroupError", "Select your blood group.");
      ok = false;
    }

    if (area === "") {
      showError("operatingAreaError", "Select your operating area.");
      ok = false;
    }

    if (vehicle === "Bike" && bike.length < 6) {
      showError("bikeRegError", "Enter your bike registration number.");
      ok = false;
    }

    user.address = addr;
    user.nid = nid;
    user.bloodGroup = blood;
    user.operatingArea = area;
    user.vehicleType = vehicle;
    user.bikeReg = vehicle === "Bike" ? bike : "";
  }

  // Password checks
  if (pass.length < 8) {
    showError("passwordError", "Password must be at least 8 characters.");
    ok = false;
  }

  if (cpass !== pass || cpass === "") {
    showError("confirmPasswordError", "Passwords do not match.");
    ok = false;
  }

  if (!ok) {
    return false;
  }

  // Save to localStorage and go to login page
  let saved = localStorage.getItem(storageKey);
  let users = saved ? JSON.parse(saved) : [];
  users.push(user);
  localStorage.setItem(storageKey, JSON.stringify(users));

  window.location.href = "login.html";
  return false;
}
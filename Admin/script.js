// Switch sidebar modules
function showModule(moduleId, btnId) {
  document.querySelectorAll(".module").forEach(function (item) {
    item.classList.remove("show");
  });
  document.querySelectorAll(".nav-btn").forEach(function (btn) {
    btn.classList.remove("active");
  });

  document.getElementById(moduleId).classList.add("show");
  document.getElementById(btnId).classList.add("active");

  history.replaceState(null, "", "?module=" + moduleId);
}

// Client-side validation before PHP submits the Add Jersey form
const form = document.getElementById("addJerseyForm");

if (form) {
  form.addEventListener("submit", function (event) {
    clearErrors();

    let name = document.getElementById("kitName");
    let price = document.getElementById("kitPrice");
    let img = document.getElementById("kitImg");

    let s = parseInt(document.getElementById("qtyS").value, 10) || 0;
    let m = parseInt(document.getElementById("qtyM").value, 10) || 0;
    let l = parseInt(document.getElementById("qtyL").value, 10) || 0;
    let xl = parseInt(document.getElementById("qtyXL").value, 10) || 0;
    let xxl = parseInt(document.getElementById("qtyXXL").value, 10) || 0;
    let totalUnits = s + m + l + xl + xxl;

    let valid = true;

    if (name.value.trim() === "") {
      showError(name, "kitNameError", "Team name is required.");
      valid = false;
    } else {
      showSuccess(name);
    }

    if (totalUnits < 1) {
      document.getElementById("qtyError").innerHTML = "Enter at least 1 size quantity.";
      valid = false;
    }

    if (price.value === "" || parseInt(price.value, 10) < 100) {
      showError(price, "kitPriceError", "Price must be at least 100 BDT.");
      valid = false;
    } else {
      showSuccess(price);
    }

    if (img.value === "") {
      showError(img, "kitImgError", "Please select a jersey image.");
      valid = false;
    } else {
      showSuccess(img);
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

  let fields = document.querySelectorAll("input, select");
  fields.forEach(function (field) {
    field.classList.remove("errorBorder");
    field.classList.remove("successBorder");
  });
}

const form = document.getElementById("trackForm");

form.addEventListener("submit", function (event) {
    event.preventDefault();
    clearErrors();

    let order = document.getElementById("orderId");
    let tracking = document.getElementById("trackingId");
    let valid = true;

    // A leading # is allowed, e.g. #TS-261102-084
    let orderValue = order.value.trim().toUpperCase();
    if (orderValue.charAt(0) === "#") {
        orderValue = orderValue.substring(1);
    }

    if (order.value.trim() === "") {
        showError(order, "orderError", "Order ID is required.");
        valid = false;
    } else if (!/^TS-[0-9]{6}-[0-9]{3}$/.test(orderValue)) {
        showError(order, "orderError", "Order ID must look like TS-261102-084.");
        valid = false;
    } else {
        showSuccess(order);
    }

    if (tracking.value.trim() === "") {
        showError(tracking, "trackingError", "Tracking ID is required.");
        valid = false;
    } else if (!/^[0-9]{8}$/.test(tracking.value.trim())) {
        showError(tracking, "trackingError", "Tracking ID must be exactly 8 digits.");
        valid = false;
    } else {
        showSuccess(tracking);
    }

    if (valid) {
        // Send the form data to PHP.
        // form.submit() bypasses this submit event, so it will not loop.
        form.submit();
    }
});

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

    let fields = document.querySelectorAll("input, select, textarea");
    fields.forEach(function (field) {
        field.classList.remove("errorBorder");
        field.classList.remove("successBorder");
    });
}

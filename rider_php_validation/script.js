const pageNames = {
    queue: "Delivery Queue",
    earnings: "Earnings & History Log",
    profile: "Rider Profile"
};

const app = document.querySelector(".app");
const pendingCount = parseInt(app.dataset.pending, 10);

const navButtons = document.querySelectorAll(".nav-btn");
const pages = document.querySelectorAll(".page");
const tabs = document.querySelectorAll(".tab");
const lists = document.querySelectorAll(".list");

const deliverForm = document.getElementById("deliverForm");
const contactForm = document.getElementById("contactForm");
const dutyForm = document.getElementById("dutyForm");
const handoverForm = document.getElementById("handoverForm");

let selectedPay = "COD";

// Confirm delivery form
deliverForm.addEventListener("submit", function (event) {
    event.preventDefault();
    clearErrors(deliverForm);

    let cash = document.getElementById("cashInput");
    let code = document.getElementById("codeInput");
    let handed = document.getElementById("handedBox");
    let valid = true;

    // Cash is needed only for COD orders
    if (selectedPay === "COD") {
        if (cash.value.trim() === "") {
            showError(cash, "cashError", "Enter the cash amount you collected.");
            valid = false;
        } else if (!/^[0-9]+$/.test(cash.value.trim())) {
            showError(cash, "cashError", "Cash must be a whole number.");
            valid = false;
        } else {
            showSuccess(cash);
        }
    }

    if (!/^[0-9]{4}$/.test(code.value.trim())) {
        showError(code, "codeError", "Code must be 4 digits.");
        valid = false;
    } else {
        showSuccess(code);
    }

    if (!handed.checked) {
        showError(handed, "handedError", "Please confirm the handover.");
        valid = false;
    }

    if (valid) {
        // Send the form data to PHP.
        // form.submit() bypasses this submit event, so it will not loop.
        deliverForm.submit();
    }
});

// Contact dispatch form
contactForm.addEventListener("submit", function (event) {
    event.preventDefault();
    clearErrors(contactForm);

    let reason = document.getElementById("reason");
    let phone = document.getElementById("cbPhone");
    let message = document.getElementById("cbMsg");
    let valid = true;

    if (reason.value === "") {
        showError(reason, "reasonError", "Select a reason.");
        valid = false;
    } else {
        showSuccess(reason);
    }

    if (!/^01[3-9][0-9]{8}$/.test(phone.value.trim())) {
        showError(phone, "phoneError", "Enter a valid 11-digit BD number.");
        valid = false;
    } else {
        showSuccess(phone);
    }

    if (message.value.trim().length < 10) {
        showError(message, "messageError", "Message must be at least 10 characters.");
        valid = false;
    } else {
        showSuccess(message);
    }

    if (valid) {
        contactForm.submit();
    }
});

// Show one page of the workspace
function showPage(name) {
    navButtons.forEach(function (btn) {
        if (btn.dataset.page === name) {
            btn.classList.add("active");
        } else {
            btn.classList.remove("active");
        }
    });

    pages.forEach(function (page) {
        if (page.id === name) {
            page.classList.add("show");
        } else {
            page.classList.remove("show");
        }
    });

    document.getElementById("crumbPage").textContent = pageNames[name];
}

// Show one list (pending or completed)
function showList(id) {
    lists.forEach(function (list) {
        if (list.id === id) {
            list.classList.add("show");
        } else {
            list.classList.remove("show");
        }
    });
}

// Open the confirm delivery popup for one order
function openDelivery(button) {
    selectedPay = button.dataset.pay;

    deliverForm.reset();
    clearErrors(deliverForm);

    // These values are sent to PHP
    document.getElementById("orderId").value = button.dataset.id;
    document.getElementById("deliverInfo").textContent = button.dataset.id + " · " + button.dataset.name;

    // bKash order: no cash box
    document.getElementById("cashBox").style.display = selectedPay === "COD" ? "block" : "none";
    openModal("deliverOverlay");
}

function openModal(id) {
    document.getElementById(id).classList.add("show");
}

function closeModal(id) {
    document.getElementById(id).classList.remove("show");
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

function clearErrors(form) {
    let errors = form.querySelectorAll(".error");
    errors.forEach(function (item) {
        item.innerHTML = "";
    });

    let fields = form.querySelectorAll("input, select, textarea");
    fields.forEach(function (field) {
        field.classList.remove("errorBorder");
        field.classList.remove("successBorder");
    });
}

navButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {
        showPage(btn.dataset.page);
    });
});

tabs.forEach(function (tab) {
    tab.addEventListener("click", function () {
        tabs.forEach(function (item) {
            item.classList.remove("active");
        });
        tab.classList.add("active");
        showList(tab.dataset.tab);
    });
});

document.getElementById("pendingList").addEventListener("click", function (e) {
    if (e.target.classList.contains("call-btn")) {
        alert("Calling " + e.target.dataset.name + " ...");
    }

    if (e.target.classList.contains("deliver-btn")) {
        openDelivery(e.target);
    }
});

document.querySelectorAll("[data-close]").forEach(function (btn) {
    btn.addEventListener("click", function () {
        closeModal(btn.dataset.close);
    });
});

// Click outside the box to close it
document.querySelectorAll(".overlay").forEach(function (overlay) {
    overlay.addEventListener("click", function (e) {
        if (e.target === overlay) {
            overlay.classList.remove("show");
        }
    });
});

document.getElementById("contactBtn").addEventListener("click", function () {
    contactForm.reset();
    clearErrors(contactForm);
    openModal("contactOverlay");
});

// On-duty switch: finish all drops first
document.getElementById("dutyToggle").addEventListener("change", function () {
    document.getElementById("dutyError").innerHTML = "";

    if (!this.checked && pendingCount > 0) {
        this.checked = true;
        document.getElementById("dutyError").innerHTML =
            "You still have " + pendingCount + " pending drop(s). Finish them before going off duty.";
        return;
    }

    dutyForm.submit();
});

// Cash handover (the button is missing after the handover is done)
if (handoverForm) {
    handoverForm.addEventListener("submit", function (event) {
        if (pendingCount > 0) {
            event.preventDefault();
            alert("Finish all pending drops before handing over cash.");
            return;
        }

        if (!confirm("Confirm that you returned all COD cash to dispatch?")) {
            event.preventDefault();
        }
    });
}

// Download the history log as a CSV file
document.getElementById("exportBtn").addEventListener("click", function () {
    let blob = new Blob([this.dataset.csv], { type: "text/csv" });
    let link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = "rider-log-2026-11-02.csv";
    link.click();
});

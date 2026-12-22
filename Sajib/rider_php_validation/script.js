const pageNames = {
    queue: "Delivery Queue",
    earnings: "Earnings & History Log",
    profile: "Delivery Man Profile"
};

const navButtons = document.querySelectorAll(".nav-btn");
const pages = document.querySelectorAll(".page");
const tabs = document.querySelectorAll(".tab");
const lists = document.querySelectorAll(".list");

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

function showList(id) {
    lists.forEach(function (list) {
        if (list.id === id) {
            list.classList.add("show");
        } else {
            list.classList.remove("show");
        }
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

// ORDERS DATA (still local until we connect orders table next)
const ORDERS_KEY = "threadedStoriesOrders";

let seedOrders = [
    {
        id: "ORD-9841",
        customer: "Tanvir Ahmed (Dhaka)",
        kit: "Bangladesh 26/27 Home (M)",
        print: "HAMZA #8",
        total: 1240,
        status: "Custom Printing"
    },
    {
        id: "ORD-9840",
        customer: "Md. Rafiul (Narayanganj)",
        kit: "Real Madrid 26/27 Home (L)",
        print: "MBAPPE #9",
        total: 1310,
        status: "Pending"
    },
    {
        id: "ORD-9839",
        customer: "Sabbir Hossain (Ctg)",
        kit: "AC Milan 2007 Retro Bwin (XL)",
        print: "KAKA #22",
        total: 1360,
        status: "Shipped"
    },
    {
        id: "ORD-9838",
        customer: "Farhan Sadik (Uttara)",
        kit: "Barcelona Full Sleeve (M)",
        print: "Standard Blank",
        total: 1290,
        status: "Delivered"
    },
    {
        id: "ORD-9837",
        customer: "Nafis Fuad (Sylhet)",
        kit: "Brazil 26/27 Seleção Home (L)",
        print: "VINICIUS #7",
        total: 1360,
        status: "Delivered"
    }
];

let statusCycle = ["Pending", "Custom Printing", "Shipped", "Delivered"];
let savedOrders = JSON.parse(localStorage.getItem(ORDERS_KEY)) || [];
let orders = savedOrders.concat(seedOrders);


// HELPER
function formatBDT(num) {
    return "৳" + num.toLocaleString("en-IN");
}


// SIDEBAR NAVIGATION
let navButtons = document.querySelectorAll(".nav-btn");
let modules = document.querySelectorAll(".module");

for (let i = 0; i < navButtons.length; i++) {
    navButtons[i].addEventListener("click", function () {
        for (let j = 0; j < navButtons.length; j++) {
            navButtons[j].classList.remove("active");
        }
        for (let k = 0; k < modules.length; k++) {
            modules[k].classList.remove("show");
        }

        this.classList.add("active");
        let targetId = this.getAttribute("data-module");
        document.getElementById(targetId).classList.add("show");
    });
}


// RENDER ORDERS TABLE
function renderOrders() {
    let body = document.getElementById("ordersBody");
    body.innerHTML = "";

    document.getElementById("orderCount").textContent = orders.length;

    for (let i = 0; i < orders.length; i++) {
        let ord = orders[i];
        let badgeClass = "pending";
        if (ord.status === "Custom Printing") {
            badgeClass = "printing";
        }
        if (ord.status === "Shipped") {
            badgeClass = "shipped";
        }
        if (ord.status === "Delivered") {
            badgeClass = "done";
        }

        let tr = document.createElement("tr");
        tr.innerHTML =
            '<td class="ord-id">' + ord.id + '</td>' +
            '<td>' + ord.customer + '</td>' +
            '<td>' + ord.kit + '</td>' +
            '<td>' + ord.print + '</td>' +
            '<td>' + formatBDT(ord.total) + '</td>' +
            '<td><button type="button" class="badge ' + badgeClass + '" onclick="cycleStatus(' + i + ')">' + ord.status + '</button></td>';
        body.appendChild(tr);
    }
}

function cycleStatus(index) {
    let current = orders[index].status;
    let nextIndex = (statusCycle.indexOf(current) + 1) % statusCycle.length;
    orders[index].status = statusCycle[nextIndex];
    renderOrders();
}


// JERSEY IMAGE PREVIEW
document.getElementById("kitImg").addEventListener("change", function () {
    let file = this.files[0];
    let preview = document.getElementById("kitPreview");

    if (!file) {
        preview.style.display = "none";
        return;
    }

    preview.src = URL.createObjectURL(file);
    preview.style.display = "block";
});


// ADD NEW JERSEY TO DATABASE
document.getElementById("addJerseyForm").addEventListener("submit", async function (event) {
    event.preventDefault();

    let name = document.getElementById("kitName").value.trim();
    let kit = document.getElementById("kitType").value;
    let price = Number(document.getElementById("kitPrice").value);
    let caption = document.getElementById("kitCaption").value.trim();
    let tag = document.getElementById("kitTag").value;
    let imgFile = document.getElementById("kitImg").files[0];
    let errEl = document.getElementById("formErr");
    let msgEl = document.getElementById("formMsg");

    let s = Math.max(0, Number(document.getElementById("qtyS").value) || 0);
    let m = Math.max(0, Number(document.getElementById("qtyM").value) || 0);
    let l = Math.max(0, Number(document.getElementById("qtyL").value) || 0);
    let xl = Math.max(0, Number(document.getElementById("qtyXL").value) || 0);
    let xxl = Math.max(0, Number(document.getElementById("qtyXXL").value) || 0);
    let totalUnits = s + m + l + xl + xxl;

    errEl.textContent = "";
    msgEl.textContent = "";

    if (!name || totalUnits < 1 || price < 100 || !imgFile) {
        errEl.textContent = "Enter team name, at least 1 size quantity, price (100+), and jersey image.";
        return;
    }

    let formData = new FormData();
    formData.append("name", name);
    formData.append("kit", kit);
    formData.append("qtyS", s);
    formData.append("qtyM", m);
    formData.append("qtyL", l);
    formData.append("qtyXL", xl);
    formData.append("qtyXXL", xxl);
    formData.append("price", price);
    formData.append("caption", caption);
    formData.append("tag", tag);
    formData.append("image", imgFile);

    let res = await fetch("../add_jersey.php", { method: "POST", body: formData });
    let result = await res.json();

    if (!result.ok) {
        errEl.textContent = result.error || "Could not save jersey.";
        return;
    }

    this.reset();
    document.getElementById("kitPreview").style.display = "none";
    msgEl.textContent = (caption || name + " (" + kit + ")") + " (" + totalUnits + " pcs) saved to database!";
    renderStock();
});


// RENDER CURRENT STOCK FROM DATABASE
async function renderStock() {
    let stockEl = document.getElementById("stockList");
    let res = await fetch("../get_jerseys.php");
    let catalog = await res.json();

    stockEl.innerHTML = "";

    if (catalog.length === 0) {
        stockEl.innerHTML = '<p style="color:#888; font-size:13px;">No jerseys published yet. Use the form to add stock.</p>';
        return;
    }

    for (let i = 0; i < catalog.length; i++) {
        let item = catalog[i];
        let displayTitle = item.caption ? item.caption : item.name + " (" + item.kit + ")";
        let total = 0;
        let sizeText = [];
        let keys = ["S", "M", "L", "XL", "XXL"];

        for (let s = 0; s < keys.length; s++) {
            let sz = keys[s];
            let qty = item.sizes[sz] || 0;
            total += qty;
            if (qty <= 4) {
                sizeText.push('<span class="low">' + sz + ":" + qty + "</span>");
            } else {
                sizeText.push(sz + ":" + qty);
            }
        }

        let row = document.createElement("div");
        row.className = "stock-row";
        row.innerHTML =
            '<div class="name">' +
                displayTitle + ' &mdash; ' + formatBDT(item.price) +
                '<small>' + total + ' pcs &bull; ' + sizeText.join(" | ") + '</small>' +
            '</div>' +
            '<button type="button" onclick="restockItem(' + item.id + ')">+10</button>' +
            '<button type="button" class="del-btn" onclick="removeItem(' + item.id + ')">Remove</button>';
        stockEl.appendChild(row);
    }
}

async function restockItem(id) {
    let data = new FormData();
    data.append("id", id);
    await fetch("../restock_jersey.php", { method: "POST", body: data });
    renderStock();
}

async function removeItem(id) {
    let data = new FormData();
    data.append("id", id);
    await fetch("../delete_jersey.php", { method: "POST", body: data });
    renderStock();
}


// INITIALIZE
renderOrders();
renderStock();
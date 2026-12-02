/* ===== DATA ===== */
const bdt = n => "৳" + n.toLocaleString("en-IN");   // 482500 -> ৳4,82,500

const categories = [
  { icon: "🌍", name: "National Team Kits (Bangladesh, Brazil, Argentina)", amount: 202650, pct: 42, color: "#10b981" },
  { icon: "⚽", name: "Football Club Kits (Real Madrid, Barcelona, Arsenal)", amount: 149575, pct: 31, color: "#e11d48" },
  { icon: "👕", name: "Full Sleeve Player Issue (26/27 Long Sleeve)", amount: 77200, pct: 16, color: "#38bdf8" },
  { icon: "🏆", name: "Retro Classics (AC Milan 07, Brazil 02)", amount: 53075, pct: 11, color: "#facc15" }
];
const payments = [
  { icon: "💵", name: "Cash on Delivery (54%)", amount: 260550, color: "#10b981" },
  { icon: "📱", name: "bKash Merchant (31%)", amount: 149575, color: "#f43f5e" },
  { icon: "🔥", name: "Nagad Instant Pay (15%)", amount: 72375, color: "#f59e0b" }
];
const orders = [
  { id: "#1001", customer: "John Doe",   item: "Argentina Home 26",    amount: 1450, done: true },
  { id: "#1002", customer: "Jane Roe",   item: "Real Madrid Away",     amount: 1650, done: false },
  { id: "#1003", customer: "Sam Smith",  item: "Brazil Retro 02",      amount: 1200, done: false },
  { id: "#1004", customer: "Ali Khan",   item: "Bangladesh Home 26",   amount: 1300, done: true },
  { id: "#1005", customer: "Rita Das",   item: "Arsenal Long Sleeve",  amount: 1850, done: false },
  { id: "#1006", customer: "Tom Lee",    item: "AC Milan 07",          amount: 1500, done: false }
];
const stock = [
  { name: "Argentina Home 26", qty: 24, supplier: "Supplier A" },
  { name: "Real Madrid Away",  qty: 5,  supplier: "Supplier B" },
  { name: "Brazil Retro 02",   qty: 12, supplier: "Supplier A" }
];
const reviews = [
  { user: "John Doe", stars: 5, text: "Fabric quality is excellent." },
  { user: "Jane Roe", stars: 4, text: "Fast delivery, size was perfect." },
  { user: "Sam Smith", stars: 3, text: "Print started peeling after wash." },
  { user: "Ali Khan", stars: 5, text: "Best retro kit I have bought." }
];
const users = [];

/* ===== 1. SIDEBAR (tab pattern: clean slate, then switch on) ===== */
const navButtons = document.querySelectorAll(".nav-btn");
const modules = document.querySelectorAll(".module");

navButtons.forEach(function (btn) {
  btn.addEventListener("click", function () {
    navButtons.forEach(b => b.classList.remove("active"));
    modules.forEach(m => m.classList.remove("show"));
    btn.classList.add("active");
    document.getElementById(btn.dataset.module).classList.add("show");
  });
});

/* ===== 2. SALES MODULE ===== */
function renderSales() {
  const total = categories.reduce((sum, c) => sum + c.amount, 0);   // 482,500
  const orderCount = 384;
  document.getElementById("totalRevenue").textContent = bdt(total);
  document.getElementById("completedOrders").textContent = orderCount + " Kits";
  document.getElementById("customPrints").textContent = "142 Kits (+৳250)";
  document.getElementById("avgOrder").textContent = bdt(Math.round(total / orderCount)); // ৳1,256

  let html = "";
  categories.forEach(function (c) {
    html += `<div class="cat">${c.icon} ${c.name} — ${bdt(c.amount)} (${c.pct}%)
      <div class="track"><div class="fill" style="width:${c.pct * 100 / 42 * 0.7}%;background:${c.color}"></div></div></div>`;
  });
  document.getElementById("categoryList").innerHTML = html;

  html = "";
  payments.forEach(function (p) {
    html += `<div class="pay"><p style="color:${p.color}">${p.icon} ${p.name}</p><strong>${bdt(p.amount)}</strong></div>`;
  });
  document.getElementById("paymentList").innerHTML = html;
}

/* ===== 3. ORDERS MODULE ===== */
function renderOrders() {
  const body = document.getElementById("orderBody");
  body.innerHTML = "";
  orders.forEach(function (o, i) {
    const tr = document.createElement("tr");
    tr.innerHTML = `<td>${o.id}</td><td>${o.customer}</td><td>${o.item}</td><td>${bdt(o.amount)}</td>
      <td><button class="badge ${o.done ? "done" : "pending"}" data-i="${i}">${o.done ? "Delivered" : "Pending"}</button></td>`;
    body.appendChild(tr);
  });
  document.getElementById("orderCount").textContent = orders.filter(o => !o.done).length;
}
document.getElementById("orderBody").addEventListener("click", function (e) {
  if (e.target.classList.contains("badge")) {          // event.target pattern
    const o = orders[Number(e.target.dataset.i)];
    o.done = !o.done;                                   // toggle
    renderOrders();
  }
});

/* ===== 4. STOCK MODULE ===== */
function renderStock() {
  const box = document.getElementById("stockList");
  box.innerHTML = "";
  stock.forEach(function (s, i) {
    const row = document.createElement("div");
    row.className = "stock-row";
    row.innerHTML = `<span class="name">${s.name}<br><small>${s.supplier}</small></span>
      <button data-i="${i}" data-d="-1">-</button>
      <strong class="${s.qty < 10 ? "low" : ""}">${s.qty}</strong>
      <button data-i="${i}" data-d="1">+</button>
      ${s.qty < 10 ? '<span class="low">Low stock!</span>' : ""}`;
    box.appendChild(row);
  });
}
document.getElementById("stockList").addEventListener("click", function (e) {
  if (e.target.tagName === "BUTTON") {
    const s = stock[Number(e.target.dataset.i)];
    s.qty = Math.max(0, s.qty + Number(e.target.dataset.d));   // never below 0
    renderStock();
  }
});

/* ===== 5. REVIEWS MODULE ===== */
function renderReviews(minStars) {
  const filters = document.getElementById("starFilters");
  filters.innerHTML = "";
  [0, 3, 4, 5].forEach(function (n) {
    const b = document.createElement("button");
    b.textContent = n === 0 ? "All" : n + "★ & up";
    if (n === minStars) b.classList.add("active");
    b.addEventListener("click", () => renderReviews(n));
    filters.appendChild(b);
  });
  let html = "";
  reviews.filter(r => r.stars >= minStars).forEach(function (r) {
    html += `<div class="review"><strong>${r.user}</strong>
      <span class="stars">${"★".repeat(r.stars)}${"☆".repeat(5 - r.stars)}</span><br>${r.text}</div>`;
  });
  document.getElementById("reviewList").innerHTML = html;
}

/* ===== 6. FORM VALIDATION ===== */
function showError(id, message) {
  document.getElementById(id).textContent = message;
}
function validateForm() {
  let ok = true;
  for (let i = 1; i <= 7; i++) showError("e" + i, "");        // clear old errors
  document.getElementById("formMsg").textContent = "";

  const name  = document.getElementById("uname").value.trim();
  const email = document.getElementById("email").value.trim();
  const phone = document.getElementById("phone").value.trim();
  const age   = Number(document.getElementById("age").value);
  const pass  = document.getElementById("pass").value;
  const cpass = document.getElementById("cpass").value;

  if (name === "") { showError("e1", "Name must not be empty"); ok = false; }

  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailPattern.test(email)) { showError("e2", "Enter a valid email"); ok = false; }

  const phonePattern = /^01[3-9][0-9]{8}$/;                    // BD mobile: 11 digits
  if (!phonePattern.test(phone)) { showError("e3", "Phone must be 11 digits (01XXXXXXXXX)"); ok = false; }

  if (age < 1 || age > 120) { showError("e4", "Age must be between 1 and 120"); ok = false; }

  if (pass.length < 8) { showError("e5", "Password must be at least 8 characters"); ok = false; }

  if (pass !== cpass) { showError("e6", "Passwords do not match"); ok = false; }

  if (!document.getElementById("terms").checked) { showError("e7", "You must accept the terms"); ok = false; }

  if (ok) {
    users.push(name + " (" + email + ")");
    const li = document.createElement("li");
    li.textContent = users[users.length - 1];
    document.getElementById("userList").appendChild(li);
    document.getElementById("formMsg").textContent = "User registered successfully!";
    document.forms["userForm"].reset();
  }
  return false;   // page reload hobe na (SPA-style); server-e pathate chaile `return ok;` dao
}

/* ===== START ===== */
renderSales();
renderOrders();
renderStock();
renderReviews(0);
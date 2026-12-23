const bdt = n => "৳" + n.toLocaleString("en-IN");
const COMMISSION = 60;     
const SHIFT_TARGET = 8;     

const pending = [
  { id: "#TS-261102-084", name: "Hamza Rahman", addr: "House 18, Road 7, Block F, Banani, Dhaka 1213", window: "14:00-15:00",
    item: "Argentina 2026 Home Jersey", detail: '1 kit / Size M / Print "HAMZA #8"', pay: "COD", amount: 1240,
    note: "Call on arrival • Apartment 4B, 4th floor", dist: "1.2 km from previous stop • Collect cash before confirming", code: "1111" },
  { id: "#TS-261102-089", name: "Nafisa Ahmed", addr: "House 42, Road 11, Banani, Dhaka 1213", window: "15:00-16:00",
    item: "Brazil 2026 Home Jersey", detail: '1 kit / Size M / Print "NAFISA #10"', pay: "bKash", amount: 0,
    note: "Hand over at reception • Do not leave unattended", dist: "2.1 km from previous stop • No cash to collect", code: "2222" },
  { id: "#TS-261102-093", name: "Tanvir Islam", addr: "Flat 3A, House 9, Road 24, Gulshan 1, Dhaka 1212", window: "16:00-17:00",
    item: "Portugal 2026 Home Jersey", detail: '1 kit / Size L / Print "TANVIR #7"', pay: "COD", amount: 1240,
    note: "Customer available after 16:00 • Call before arrival", dist: "3.4 km from previous stop • Collect cash before confirming", code: "3333" }
];
const completed = [
  { id: "#TS-261102-078", name: "Sadia Chowdhury", area: "Gulshan 2",      time: "13:18", pay: "COD",   amount: 1240, rating: "5.0" },
  { id: "#TS-261102-072", name: "Rifat Hossain",   area: "Banani",         time: "12:36", pay: "bKash", amount: 0,    rating: "5.0" },
  { id: "#TS-261102-065", name: "Mehedi Karim",    area: "Mohakhali DOHS", time: "11:52", pay: "COD",   amount: 1240, rating: "5.0" },
  { id: "#TS-261102-059", name: "Nusrat Jahan",    area: "Banani",         time: "10:47", pay: "bKash", amount: 0,    rating: "5.0" },
  { id: "#TS-261102-051", name: "Fahim Ahmed",     area: "Gulshan 1",      time: "09:58", pay: "COD",   amount: 1200, rating: "5.0" }
];
let activeTab = "pending";
let selectedOrder = null;  
let onDuty = true;
let handedOver = false;
let kitsTotal = 342;


const navButtons = document.querySelectorAll(".nav-btn");
const pages = document.querySelectorAll(".page");
const pageNames = { queue: "Delivery Queue", earnings: "Earnings & History Log", profile: "Rider Profile" };

navButtons.forEach(function (btn) {
  btn.addEventListener("click", function () {
    navButtons.forEach(b => b.classList.remove("active"));
    pages.forEach(p => p.classList.remove("show"));
    btn.classList.add("active");
    document.getElementById(btn.dataset.page).classList.add("show");
    document.getElementById("crumbPage").textContent = pageNames[btn.dataset.page];
  });
});

const tabs = document.querySelectorAll(".tab");
tabs.forEach(function (t) {
  t.addEventListener("click", function () {
    tabs.forEach(x => x.classList.remove("active"));
    t.classList.add("active");
    activeTab = t.dataset.tab;
    renderQueue();
  });
});

function renderQueue() {
  const list = document.getElementById("queueList");
  list.innerHTML = "";

  if (activeTab === "pending") {
    if (pending.length === 0) {
      list.innerHTML = '<div class="card muted">🎉 All drops are completed. Great work!</div>';
    }
    const tagText = ["NEXT DROP", "UP NEXT", "SCHEDULED"];
    pending.forEach(function (o, i) {
      const div = document.createElement("div");
      div.className = "order" + (i === 0 ? " first" : "");
      const payHtml = o.pay === "COD"
        ? `<span class="pay cod-bg">COD: ${bdt(o.amount)}</span>`
        : `<span class="pay bk-bg">bKash Paid</span>`;
      div.innerHTML = `
        <div class="o-top"><div><span class="o-id">${o.id}</span><span class="tag ${i === 0 ? "next" : ""}">${tagText[Math.min(i, 2)]}</span></div>
          <span class="muted">🕑 ${o.window} BDT</span></div>
        <div class="o-mid">
          <div><h3>${o.name}</h3><span class="muted small">📍 ${o.addr}</span></div>
          <div class="o-item">${o.item}<small>${o.detail}</small></div>
        </div>
        <div class="o-bot">
          ${payHtml}
          <div class="note">${o.note}<small>${o.dist}</small></div>
          <button class="btn" data-call="${i}">📞 Call</button>
          <button class="btn green-btn" data-deliver="${i}">✓ Mark Delivered</button>
        </div>`;
      list.appendChild(div);
    });
  } else {
    completed.forEach(function (o) {
      const div = document.createElement("div");
      div.className = "order";
      div.innerHTML = `<div class="o-top"><div><span class="o-id">${o.id}</span><span class="tag">DELIVERED</span></div>
        <span class="muted">🕑 ${o.time} BDT</span></div>
        <div class="o-mid" style="border:none;padding:0"><div><h3>${o.name}</h3><span class="muted small">📍 ${o.area}</span></div>
        <div class="o-item">${o.pay === "COD" ? "COD · " + bdt(o.amount) : "bKash Paid"}<small>Rating ${o.rating}</small></div></div>`;
      list.appendChild(div);
    });
  }
  updateCounters();
}

document.getElementById("queueList").addEventListener("click", function (e) {
  const callIdx = e.target.dataset.call;
  const delIdx = e.target.dataset.deliver;
  if (callIdx !== undefined) {
    alert("Calling " + pending[Number(callIdx)].name + " ...");
  }
  if (delIdx !== undefined) {
    openDelivery(Number(delIdx));
  }
});

function updateCounters() {
  document.getElementById("navCount").textContent = pending.length;
  document.getElementById("pendCount").textContent = pending.length;
  document.getElementById("doneCount").textContent = completed.length;
  document.getElementById("queueSub").textContent =
    pending.length === 0 ? "No pending stops. Check your history log."
      : pending.length + " stop" + (pending.length > 1 ? "s" : "") + " ahead. Check the kit, collect payment, then confirm the drop.";
  document.getElementById("shiftText").textContent = completed.length + " / " + SHIFT_TARGET + " kits";
  document.getElementById("shiftBar").style.width = (completed.length / SHIFT_TARGET * 100) + "%";
}

function renderEarnings() {
  const kits = completed.length;
  const commission = kits * COMMISSION;
  const codOrders = completed.filter(o => o.pay === "COD");
  const codTotal = codOrders.reduce((s, o) => s + o.amount, 0);

  document.getElementById("stCommission").textContent = bdt(commission);
  document.getElementById("stCommissionSub").textContent = kits + " completed kits × ৳" + COMMISSION + " per kit";
  document.getElementById("stKits").textContent = kits;
  document.getElementById("stKitsSub").textContent = kits >= SHIFT_TARGET ? "Shift target reached" : "Target today: " + SHIFT_TARGET + " kits";
  document.getElementById("stCod").textContent = bdt(codTotal);
  document.getElementById("stCodSub").textContent = codOrders.length + " cash orders · bKash excluded";
  document.getElementById("deliveredChip").textContent = kits + " delivered orders";
  document.getElementById("footTotal").textContent = bdt(commission);
  document.getElementById("cashFormula").textContent =
    codOrders.map(o => bdt(o.amount)).join(" + ") + " = " + bdt(codTotal);
  document.getElementById("payoutLine").textContent = bdt(commission) + " earned · Payout to bKash 019•• ••4821";
  document.getElementById("kitsTotal").textContent = kitsTotal;

  const body = document.getElementById("historyBody");
  body.innerHTML = "";
  completed.forEach(function (o) {
    const tr = document.createElement("tr");
    const payCell = o.pay === "COD"
      ? `<span class="cod">COD · ${bdt(o.amount)}</span><small>Cash collected</small>`
      : `<span class="bk">bKash Paid</span><small>Prepaid · ৳0 cash collected</small>`;
    tr.innerHTML = `<td>${o.id}<small style="font-size:13px;color:#aab3c2">${o.name} · ${o.area}</small></td>
      <td>${o.time} BDT<small>02 Nov 2026 · 1 kit</small></td>
      <td>${payCell}</td>
      <td><b>${o.rating}</b> <span class="gold">${o.rating === "—" ? "" : "★"}</span></td>
      <td class="r"><span class="earn">+৳${COMMISSION} Earned</span></td>`;
    body.appendChild(tr);
  });
}

document.getElementById("handoverBtn").addEventListener("click", function () {
  if (handedOver) return;
  if (pending.length > 0) {
    alert("Finish all pending drops before handing over cash.");
    return;
  }
  if (confirm("Confirm that you returned all COD cash to dispatch?")) {
    handedOver = true;
    this.textContent = "Handed over ✓";
    this.className = "status green-bg";
  }
});

document.getElementById("exportBtn").addEventListener("click", function () {
  let csv = "Order,Customer,Area,Time,Payment,Cash,Rating,Commission\n";
  completed.forEach(function (o) {
    csv += [o.id, o.name, o.area, o.time, o.pay, o.amount, o.rating, COMMISSION].join(",") + "\n";
  });
  const blob = new Blob([csv], { type: "text/csv" });
  const a = document.createElement("a");
  a.href = URL.createObjectURL(blob);
  a.download = "rider-log-2026-11-02.csv";
  a.click();
});

function openModal(id) { document.getElementById(id).classList.add("show"); }
function closeModal(id) { document.getElementById(id).classList.remove("show"); }

document.querySelectorAll("[data-close]").forEach(function (b) {
  b.addEventListener("click", () => closeModal(b.dataset.close));
});
document.querySelectorAll(".overlay").forEach(function (ov) {
  ov.addEventListener("click", function (e) {
    if (e.target === ov) ov.classList.remove("show");      // click outside the box
  });
});

function openDelivery(index) {
  selectedOrder = pending[index];
  document.getElementById("deliverForm").reset();
  for (let i = 1; i <= 3; i++) document.getElementById("dErr" + i).textContent = "";
  document.getElementById("deliverInfo").textContent = selectedOrder.id + " · " + selectedOrder.name;
  // bKash order: no cash box
  document.getElementById("cashBox").style.display = selectedOrder.pay === "COD" ? "block" : "none";
  openModal("deliverOverlay");
}

function validateDelivery() {
  let ok = true;
  for (let i = 1; i <= 3; i++) document.getElementById("dErr" + i).textContent = "";

  if (selectedOrder.pay === "COD") {
    const raw = document.getElementById("cashInput").value;
    if (raw === "") {
      document.getElementById("dErr1").textContent = "Enter the cash amount you collected"; ok = false;
    } else if (Number(raw) !== selectedOrder.amount) {
      document.getElementById("dErr1").textContent = "Amount must be exactly " + bdt(selectedOrder.amount); ok = false;
    }
  }

  const code = document.getElementById("codeInput").value.trim();
  if (!/^[0-9]{4}$/.test(code)) {
    document.getElementById("dErr2").textContent = "Code must be 4 digits"; ok = false;
  } else if (code !== selectedOrder.code) {
    document.getElementById("dErr2").textContent = "Wrong handover code (sample code: " + selectedOrder.code + ")"; ok = false;
  }

  if (!document.getElementById("handedBox").checked) {
    document.getElementById("dErr3").textContent = "Please confirm the handover"; ok = false;
  }

  if (ok) {
    const now = new Date();
    const hh = String(now.getHours()).padStart(2, "0");
    const mm = String(now.getMinutes()).padStart(2, "0");
    completed.unshift({
      id: selectedOrder.id, name: selectedOrder.name,
      area: selectedOrder.addr.split(",")[ selectedOrder.addr.split(",").length - 2 ].trim(),
      time: hh + ":" + mm, pay: selectedOrder.pay, amount: selectedOrder.amount, rating: "—"
    });
    pending.splice(pending.indexOf(selectedOrder), 1);
    kitsTotal++;
    closeModal("deliverOverlay");
    renderQueue();
    renderEarnings();
  }
  return false;   // stay on page
}

document.getElementById("contactBtn").addEventListener("click", function () {
  document.getElementById("contactForm").reset();
  for (let i = 1; i <= 3; i++) document.getElementById("cErr" + i).textContent = "";
  openModal("contactOverlay");
});

function validateContact() {
  let ok = true;
  for (let i = 1; i <= 3; i++) document.getElementById("cErr" + i).textContent = "";
  const reason = document.getElementById("reason").value;
  const phone = document.getElementById("cbPhone").value.trim();
  const msg = document.getElementById("cbMsg").value.trim();

  if (reason === "") { document.getElementById("cErr1").textContent = "Select a reason"; ok = false; }
  if (!/^01[3-9][0-9]{8}$/.test(phone)) { document.getElementById("cErr2").textContent = "Enter a valid 11-digit BD number"; ok = false; }
  if (msg.length < 10) { document.getElementById("cErr3").textContent = "Message must be at least 10 characters"; ok = false; }

  if (ok) {
    closeModal("contactOverlay");
    document.getElementById("contactOk").textContent = "Request sent to dispatch: " + reason;
  }
  return false;
}

document.getElementById("dutyToggle").addEventListener("change", function () {
  const err = document.getElementById("dutyErr");
  err.textContent = "";
  if (!this.checked && pending.length > 0) {           // rule: finish all drops first
    this.checked = true;
    err.textContent = "You still have " + pending.length + " pending drop(s). Finish them before going off duty.";
    return;
  }
  onDuty = this.checked;
  document.getElementById("dutyText").textContent = onDuty ? "Accepting delivery assignments" : "Not accepting assignments";
  document.getElementById("dutyText").className = (onDuty ? "green" : "muted") + " small";
  const top = document.getElementById("dutyTop");
  top.textContent = onDuty ? "● On duty" : "● Off duty";
  top.className = onDuty ? "green" : "muted";
});

renderQueue();
renderEarnings();
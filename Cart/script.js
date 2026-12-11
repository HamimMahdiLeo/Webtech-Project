const bagKey = "threadedStoriesBag";
const zoneKey = "threadedStoriesZone";
const printFee = 250;
const freeLimit = 2500;
let bag = [];
let zone = "dhaka";

const list = document.getElementById("bagItemsList");
const emptyView = document.getElementById("emptyBagView");
const activeView = document.getElementById("activeBagView");
const clearBtn = document.getElementById("clearBagBtn");
const dhakaBtn = document.getElementById("zoneDhaka");
const outsideBtn = document.getElementById("zoneOutside");

dhakaBtn.addEventListener("click", function () {
 setZone("dhaka");
});
outsideBtn.addEventListener("click", function () {
 setZone("outside");
});
clearBtn.addEventListener("click", function () {
 bag = [];
 saveBag();
 showBag();
});

loadBag();
if (localStorage.getItem(zoneKey) === "outside") {
 setZone("outside");
} else {
 setZone("dhaka");
}

function loadBag() {
 let saved = localStorage.getItem(bagKey);
 if (saved) {
 bag = JSON.parse(saved);
 } else {
 bag = [];
 }
}

function saveBag() {
 localStorage.setItem(bagKey, JSON.stringify(bag));
}

function taka(n) {
 return "\u09F3" + Math.round(n);
}

// make one element with a class and some text
function makeEl(tag, className, text) {
 let el = document.createElement(tag);
 if (className) {
 el.className = className;
 }
 if (text !== undefined) {
 el.textContent = text;
 }
 return el;
}

function setZone(z) {
 zone = z;
 localStorage.setItem(zoneKey, z);
 dhakaBtn.classList.remove("active");
 outsideBtn.classList.remove("active");
 if (z === "dhaka") {
 dhakaBtn.classList.add("active");
 } else {
 outsideBtn.classList.add("active");
 }
 showBag();
}

function getTotals() {
 let subtotal = 0;
 let printTotal = 0;
 let qty = 0;
 for (let i = 0; i < bag.length; i++) {
 subtotal += Number(bag[i].price) * Number(bag[i].qty);
 if (!bag[i].isCustomOrder && bag[i].hasPrint) {
 printTotal += printFee * Number(bag[i].qty);
 }
 qty += Number(bag[i].qty);
 }
 let merch = subtotal + printTotal;
 let delivery = 0;
 if (merch > 0) {
 if (zone === "outside") {
 delivery = 130;
 } else if (merch < freeLimit) {
 delivery = 70;
 }
 }
 return {
 subtotal: subtotal,
 printTotal: printTotal,
 merch: merch,
 delivery: delivery,
 grand: merch + delivery,
 qty: qty
 };
}

function showBag() {
 let totals = getTotals();
 document.getElementById("navCartCount").textContent = totals.qty;
 if (totals.qty === 1) {
 document.getElementById("bagItemsLabel").textContent = "1 ITEM";
 } else {
 document.getElementById("bagItemsLabel").textContent = totals.qty + " ITEMS";
 }
 if (bag.length === 0) {
 emptyView.style.display = "block";
 activeView.style.display = "none";
 clearBtn.style.display = "none";
 } else {
 emptyView.style.display = "none";
 activeView.style.display = "grid";
 clearBtn.style.display = "inline-block";
 showItems();
 showSummary(totals);
 }
}

// the picture, or a badge if the order has no image
function makeThumb(item) {
 let thumb = makeEl("div", "bag-item-thumb");
 if (item.image) {
 let img = document.createElement("img");
 img.src = item.image;
 img.alt = item.title;
 thumb.appendChild(img);
 } else {
 let badge = makeEl("div", "custom-kit-badge");
 badge.append("CUSTOM", document.createElement("br"), "STUDIO");
 thumb.appendChild(badge);
 }
 return thumb;
}

// the checkbox for name and number, plus the two text boxes when it is ticked
function makePrintBar(item, i) {
 let bar = makeEl("div", "kit-print-bar");
 let label = document.createElement("label");
 let checkbox = document.createElement("input");
 checkbox.type = "checkbox";
 checkbox.checked = item.hasPrint;
 checkbox.addEventListener("change", function () {
 togglePrint(i);
 });
 label.appendChild(checkbox);
 label.append(" Add Player Name & Number (+" + taka(printFee) + "/kit)");
 bar.appendChild(label);

 if (item.hasPrint) {
 let box = makeEl("div", "print-inputs");
 let nameInput = document.createElement("input");
 nameInput.type = "text";
 nameInput.maxLength = 14;
 nameInput.placeholder = "PLAYER NAME";
 nameInput.value = item.printName || "";
 nameInput.addEventListener("input", function () {
 updatePrint(i, "printName", nameInput.value);
 });
 let numberInput = document.createElement("input");
 numberInput.type = "text";
 numberInput.maxLength = 2;
 numberInput.placeholder = "NO.";
 numberInput.value = item.printNumber || "";
 numberInput.addEventListener("input", function () {
 updatePrint(i, "printNumber", numberInput.value);
 });
 box.appendChild(nameInput);
 box.appendChild(numberInput);
 bar.appendChild(box);
 }
 return bar;
}

// the - 1 + buttons
function makeQtyBox(item, i) {
 let minus = makeEl("button", "qty-btn", "-");
 minus.type = "button";
 minus.addEventListener("click", function () {
 changeQty(i, -1);
 });
 let plus = makeEl("button", "qty-btn", "+");
 plus.type = "button";
 plus.addEventListener("click", function () {
 changeQty(i, 1);
 });
 let box = makeEl("div", "qty-control");
 box.appendChild(minus);
 box.appendChild(makeEl("span", "qty-val", item.qty));
 box.appendChild(plus);
 return box;
}

function showItems() {
 list.textContent = "";
 for (let i = 0; i < bag.length; i++) {
 let item = bag[i];
 let rowTotal = Number(item.price) * Number(item.qty);

 let middle;
 let qtyBox;
 if (item.isCustomOrder) {
 middle = makeEl("div", "custom-roster-note");
 middle.appendChild(makeEl("strong", "", "Squad:"));
 middle.append(" " + item.roster);
 qtyBox = makeEl("div", "qty-control");
 qtyBox.appendChild(makeEl("span", "qty-val", item.qty + " pcs"));
 } else {
 if (item.hasPrint) {
 rowTotal += printFee * Number(item.qty);
 }
 middle = makePrintBar(item, i);
 qtyBox = makeQtyBox(item, i);
 }

 let meta = makeEl("p", "bag-item-meta");
 meta.append("Size: ");
 meta.appendChild(makeEl("strong", "", item.size));
 meta.append(" \u2022 Unit: " + taka(item.price));

 let info = document.createElement("div");
 info.appendChild(makeEl("span", "bag-item-edition", item.edition));
 info.appendChild(makeEl("h3", "bag-item-title", item.title));
 info.appendChild(meta);

 let removeBtn = makeEl("button", "remove-item-btn", "\u00D7");
 removeBtn.type = "button";
 removeBtn.addEventListener("click", function () {
 removeItem(i);
 });

 let top = makeEl("div", "bag-item-top");
 top.appendChild(info);
 top.appendChild(removeBtn);

 let bottom = makeEl("div", "bag-item-bottom");
 bottom.appendChild(qtyBox);
 bottom.appendChild(makeEl("div", "bag-item-price", taka(rowTotal)));

 let body = makeEl("div", "bag-item-body");
 body.appendChild(top);
 body.appendChild(middle);
 body.appendChild(bottom);

 let card = makeEl("div", "bag-item-card");
 card.appendChild(makeThumb(item));
 card.appendChild(body);
 list.appendChild(card);
 }
}

function showSummary(totals) {
 let meterText = document.getElementById("shippingMeterText");
 let meterFill = document.getElementById("shippingMeterFill");
 if (zone === "outside") {
 meterText.textContent = "Outside Dhaka Express Courier - Flat " + taka(130);
 meterFill.style.width = "100%";
 } else if (totals.merch >= freeLimit) {
 meterText.textContent = "FREE Inside Dhaka delivery unlocked!";
 meterFill.style.width = "100%";
 } else {
 meterText.textContent = "Add " + taka(freeLimit - totals.merch) + " more for FREE Inside Dhaka delivery";
 meterFill.style.width = (totals.merch / freeLimit) * 100 + "%";
 }
 document.getElementById("subtotalVal").textContent = taka(totals.subtotal);
 document.getElementById("printTotalVal").textContent = taka(totals.printTotal);
 document.getElementById("grandTotalVal").textContent = taka(totals.grand);
 let deliveryVal = document.getElementById("deliveryVal");
 if (totals.delivery === 0) {
 deliveryVal.textContent = "FREE";
 deliveryVal.classList.add("text-lime");
 } else {
 deliveryVal.textContent = taka(totals.delivery);
 deliveryVal.classList.remove("text-lime");
 }
}

function changeQty(index, change) {
 let newQty = Number(bag[index].qty) + change;
 if (newQty < 1) {
 removeItem(index);
 } else {
 bag[index].qty = newQty;
 saveBag();
 showBag();
 }
}

function removeItem(index) {
 bag.splice(index, 1);
 saveBag();
 showBag();
}

function togglePrint(index) {
 bag[index].hasPrint = !bag[index].hasPrint;
 saveBag();
 showBag();
}

function updatePrint(index, field, value) {
 bag[index][field] = value.replace(/[<>"]/g, "");
 saveBag();
}
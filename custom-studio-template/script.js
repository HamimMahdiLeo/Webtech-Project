const bagKey = "threadedStoriesBag";
const minRows = 8;

const fabricPrices = {
 box_mesh: { name: "Box Mesh Fabric", half: 450, full: 500 },
 pp_mesh: { name: "PP Mesh Fabric", half: 400, full: 450 },
 leaf_jacquard: { name: "Leaf Jacquard Fabric", half: 550, full: 600 },
 cube_jacquard: { name: "Cube Jacquard Fabric", half: 520, full: 570 }
};

const images = { player: "", gk: "", detail: "" };

const form = document.getElementById("studioForm");
const tbody = document.getElementById("rosterBody");
const amountInput = document.getElementById("jerseyAmount");
const fabricSelect = document.getElementById("fabric");

form.addEventListener("submit", function (event) {
 event.preventDefault(); // stops page reload on submit
 clearErrors();

 let team = document.getElementById("teamName");
 let rows = tbody.querySelectorAll("tr");
 let valid = true;

 // Team name validation
 if (team.value.trim() === "") {
 showError(team, "teamError", "Team name is required.");
 valid = false;
 } else if (team.value.trim().length < 3) {
 showError(team, "teamError", "Team name must be at least 3 characters.");
 valid = false;
 } else if (!/^[A-Za-z0-9 ]+$/.test(team.value.trim())) {
 showError(team, "teamError", "Only letters, numbers and spaces are allowed.");
 valid = false;
 } else {
 showSuccess(team);
 }

 // Jersey amount validation (minimum 8, must match the squad list)
 if (amountInput.value === "") {
 showError(amountInput, "amountError", "Enter the number of jerseys.");
 valid = false;
 } else if (parseInt(amountInput.value, 10) < minRows) {
 showError(amountInput, "amountError", "Minimum order is 8 jerseys.");
 valid = false;
 } else if (parseInt(amountInput.value, 10) !== rows.length) {
 showError(amountInput, "amountError", "Number of jerseys must match the squad list (" + rows.length + " rows).");
 valid = false;
 } else {
 showSuccess(amountInput);
 }

 // Fabric validation
 if (fabricSelect.value === "") {
 showError(fabricSelect, "fabricError", "Please select a fabric.");
 valid = false;
 } else {
 showSuccess(fabricSelect);
 }

 // Squad validation (name, number 0-99, no duplicate numbers)
 let rosterErrors = [];
 let usedNumbers = [];
 for (let i = 0; i < rows.length; i++) {
 let nameBox = rows[i].querySelector(".player-name");
 let numBox = rows[i].querySelector(".player-number");
 let rowNo = i + 1;
 let name = nameBox.value.trim();
 let num = numBox.value.trim();

 if (name === "") {
 nameBox.classList.add("errorBorder");
 rosterErrors.push("Row " + rowNo + ": player name is required.");
 } else if (!/^[A-Za-z .]+$/.test(name)) {
 nameBox.classList.add("errorBorder");
 rosterErrors.push("Row " + rowNo + ": name can only have letters, spaces and dots.");
 } else {
 nameBox.classList.add("successBorder");
 }

 if (num === "") {
 numBox.classList.add("errorBorder");
 rosterErrors.push("Row " + rowNo + ": squad number is required.");
 } else if (!/^[0-9]{1,2}$/.test(num)) {
 numBox.classList.add("errorBorder");
 rosterErrors.push("Row " + rowNo + ": number must be between 0 and 99.");
 } else if (usedNumbers.indexOf(num) !== -1) {
 numBox.classList.add("errorBorder");
 rosterErrors.push("Row " + rowNo + ": number " + num + " is already used.");
 } else {
 usedNumbers.push(num);
 numBox.classList.add("successBorder");
 }
 }
 if (rosterErrors.length > 0) {
 document.getElementById("rosterError").innerHTML = rosterErrors.join("<br>");
 valid = false;
 }

 // Player design is required
 if (images.player === "") {
 showError(document.getElementById("playerKit"), "playerError", "Please upload the player jersey design.");
 valid = false;
 }

 // Success
 if (valid) {
 saveToBag(team.value.trim());
 }
});

// ---------- Functions ----------

// Save the custom order to the bag and go to cart
function saveToBag(teamName) {
 let fabric = fabricPrices[fabricSelect.value];
 let rows = tbody.querySelectorAll("tr");
 let roster = [];
 let total = 0;

 for (let i = 0; i < rows.length; i++) {
 let name = rows[i].querySelector(".player-name").value.trim().toUpperCase();
 let num = rows[i].querySelector(".player-number").value.trim();
 let size = rows[i].querySelector(".player-size").value;
 let gk = rows[i].querySelector(".player-gk").checked;
 let sleeve = rows[i].querySelector(".player-sleeve").value;

 total += fabric[sleeve];
 roster.push(name + " #" + num + " (" + size + (gk ? " (GK)" : "") + ", " + (sleeve === "full" ? "Full" : "Half") + ")");
 }

 let saved = localStorage.getItem(bagKey);
 let bag = saved ? JSON.parse(saved) : [];

 bag.push({
 id: "custom-team-" + Date.now(),
 title: teamName + " Custom Team Kit",
 teamName: teamName,
 edition: "CUSTOM STUDIO",
 fabric: fabric.name,
 image: images.player,
 gkImage: images.gk,
 detailImage: images.detail,
 size: fabric.name + " (" + rows.length + " pcs)",
 price: total / rows.length,
 qty: rows.length,
 hasPrint: false,
 roster: roster.join(", "),
 printName: roster.join(", "),
 printNumber: "",
 isCustomOrder: true
 });

 try {
 localStorage.setItem(bagKey, JSON.stringify(bag));
 } catch (err) {
 document.getElementById("result").style.color = "#ff5a4f";
 document.getElementById("result").innerHTML = "Images are too large to save. Remove the optional images or use smaller files.";
 return;
 }

 document.getElementById("result").style.color = "#3ddc84";
 document.getElementById("result").innerHTML = "Order added: " + teamName + ", " + rows.length + " jerseys, " + formatTaka(total) + ". Going to payment...";
 setTimeout(function () {
 window.location.href = "../Cart/index.html";
 }, 1200);
}

// Add one player row
function addRow() {
 let row = document.createElement("tr");
 row.innerHTML =
 '<td class="row-no"></td>' +
 '<td><input type="text" class="player-name" maxlength="14" placeholder="Player name"></td>' +
 '<td><input type="number" class="player-number" min="0" max="99" placeholder="10"></td>' +
 '<td><select class="player-size">' +
 '<option value="S">S</option><option value="M">M</option><option value="L" selected>L</option>' +
 '<option value="XL">XL</option><option value="XXL">XXL</option></select></td>' +
 '<td><input type="checkbox" class="player-gk"></td>' +
 '<td><select class="player-sleeve"><option value="half">Half Sleeve</option>' +
 '<option value="full">Full Sleeve</option></select></td>' +
 '<td class="row-price"></td>' +
 '<td><button type="button" class="remove-btn">&times;</button></td>';
 tbody.appendChild(row);
}

// Remove a row (minimum 8 rows)
function removeRow(row) {
 if (tbody.querySelectorAll("tr").length <= minRows) {
 document.getElementById("rosterError").innerHTML = "Minimum 8 player rows are required.";
 return;
 }
 row.remove();
 document.getElementById("rosterError").innerHTML = "";
 refreshTable();
}

// Renumber rows, update prices and totals
function refreshTable() {
 let rows = tbody.querySelectorAll("tr");
 let fabric = fabricPrices[fabricSelect.value];
 let total = 0;
 let half = 0;
 let full = 0;

 for (let i = 0; i < rows.length; i++) {
 rows[i].querySelector(".row-no").innerHTML = i + 1;
 let sleeve = rows[i].querySelector(".player-sleeve").value;
 if (sleeve === "full") {
 full++;
 } else {
 half++;
 }
 if (fabric) {
 let price = fabric[sleeve];
 rows[i].querySelector(".row-price").innerHTML = formatTaka(price);
 total += price;
 } else {
 rows[i].querySelector(".row-price").innerHTML = "-";
 }
 }

 amountInput.value = rows.length;
 document.getElementById("totalPrice").innerHTML = formatTaka(total);
 document.getElementById("summaryText").innerHTML = rows.length + " jerseys (" + half + " half, " + full + " full sleeve)";
 document.getElementById("fabricHint").innerHTML = fabric
 ? "Half sleeve " + formatTaka(fabric.half) + " | Full sleeve " + formatTaka(fabric.full) + " per jersey"
 : "Half sleeve and full sleeve prices appear after you choose a fabric.";
}

// Make the row count match the typed jersey amount
function matchAmount() {
 let target = parseInt(amountInput.value, 10);
 if (isNaN(target) || target < minRows) {
 target = minRows;
 }
 while (tbody.querySelectorAll("tr").length < target) {
 addRow();
 }
 while (tbody.querySelectorAll("tr").length > target) {
 let last = tbody.lastElementChild;
 if (last.querySelector(".player-name").value.trim() !== "" || last.querySelector(".player-number").value.trim() !== "") {
 document.getElementById("rosterError").innerHTML = "Remove filled rows manually to go below " + tbody.querySelectorAll("tr").length + ".";
 break;
 }
 last.remove();
 }
 refreshTable();
}

// Resize the image so it fits in localStorage, then show a preview
function loadImage(inputId, previewId, errorId, key) {
 let file = document.getElementById(inputId).files[0];
 let preview = document.getElementById(previewId);
 document.getElementById(errorId).innerHTML = "";

 if (!file) {
 images[key] = "";
 preview.style.display = "none";
 return;
 }
 if (file.type.indexOf("image/") !== 0) {
 document.getElementById(errorId).innerHTML = "Please choose an image file (JPG, PNG or WebP).";
 document.getElementById(inputId).value = "";
 images[key] = "";
 preview.style.display = "none";
 return;
 }

 let reader = new FileReader();
 reader.onload = function (e) {
 let img = new Image();
 img.onload = function () {
 let scale = Math.min(1, 900 / Math.max(img.width, img.height));
 let canvas = document.createElement("canvas");
 canvas.width = Math.round(img.width * scale);
 canvas.height = Math.round(img.height * scale);
 canvas.getContext("2d").drawImage(img, 0, 0, canvas.width, canvas.height);
 images[key] = canvas.toDataURL("image/webp", 0.8);
 preview.src = images[key];
 preview.style.display = "block";
 };
 img.src = e.target.result;
 };
 reader.readAsDataURL(file);
}

function formatTaka(n) {
 return "\u09F3" + n.toLocaleString("en-IN");
}

// Show error
function showError(input, errorId, message) {
 input.classList.add("errorBorder");
 input.classList.remove("successBorder");
 document.getElementById(errorId).innerHTML = message;
}

// Show success
function showSuccess(input) {
 input.classList.remove("errorBorder");
 input.classList.add("successBorder");
}

// Clear all errors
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
 document.getElementById("result").innerHTML = "";
}

// ---------- Events ----------
amountInput.addEventListener("change", matchAmount);
fabricSelect.addEventListener("change", refreshTable);
document.getElementById("addRowBtn").addEventListener("click", function () {
 addRow();
 document.getElementById("rosterError").innerHTML = "";
 refreshTable();
});
tbody.addEventListener("change", function (e) {
 if (e.target.classList.contains("player-sleeve")) {
 refreshTable();
 }
});
tbody.addEventListener("click", function (e) {
 if (e.target.classList.contains("remove-btn")) {
 removeRow(e.target.closest("tr"));
 }
});
document.getElementById("playerKit").addEventListener("change", function () {
 loadImage("playerKit", "playerPreview", "playerError", "player");
});
document.getElementById("gkKit").addEventListener("change", function () {
 loadImage("gkKit", "gkPreview", "gkError", "gk");
});
document.getElementById("detailKit").addEventListener("change", function () {
 loadImage("detailKit", "detailPreview", "detailError", "detail");
});

// Start with 8 rows
for (let i = 0; i < minRows; i++) {
 addRow();
}
refreshTable();

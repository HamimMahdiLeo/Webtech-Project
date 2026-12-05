const bagKey = "threadedStoriesBag";
const minRows = 8;

const fabricPrices = {
  box_mesh: { name: "Box Mesh Fabric", half: 450, full: 500 },
  pp_mesh: { name: "PP Mesh Fabric", half: 400, full: 450 },
  leaf_jacquard: { name: "Leaf Jacquard Fabric", half: 550, full: 600 },
  cube_jacquard: { name: "Cube Jacquard Fabric", half: 520, full: 570 }
};

let playerImg = "";
let gkImg = "";
let detailImg = "";

// Preview uploaded images
function loadImage(inputId, previewId, placeholderId, setImg) {
  let file = document.getElementById(inputId).files[0];
  if (!file) {
    return;
  }

  let reader = new FileReader();
  reader.onload = function (event) {
    setImg(event.target.result);
    let preview = document.getElementById(previewId);
    preview.src = event.target.result;
    preview.style.display = "block";
    document.getElementById(placeholderId).style.display = "none";
  };
  reader.readAsDataURL(file);
}

// Keep jersey amount synced with total player rows
function syncRowCount() {
  let rows = document.querySelectorAll("#rosterTableBody tr");
  let amountInput = document.getElementById("jerseyAmount");

  if (amountInput) {
    amountInput.value = rows.length;
    amountInput.readOnly = true;
  }
}

// Update each row price and total price based on selected fabric and sleeve
function updatePrices() {
  let fabricKey = document.getElementById("fabricSelect").value;
  let fabric = fabricPrices[fabricKey];
  let rows = document.querySelectorAll("#rosterTableBody tr");
  let totalPrice = 0;

  for (let i = 0; i < rows.length; i++) {
    let sleeve = rows[i].querySelector(".sleeve-select-input").value;
    let rowPrice = fabric[sleeve];
    rows[i].querySelector(".row-price").textContent = "৳" + rowPrice;
    totalPrice += rowPrice;
  }

  document.getElementById("totalPriceDisplay").textContent =
    "Total: ৳" + totalPrice.toLocaleString("en-IN");

  return totalPrice;
}

// Add a new player row
function addRow() {
  let tbody = document.getElementById("rosterTableBody");
  let row = document.createElement("tr");

  row.innerHTML =
    '<td><input type="text" class="ts-input player-name-input" placeholder="Player name"></td>' +
    '<td><input type="number" class="ts-input squad-num-input" min="0" max="99" placeholder="7"></td>' +
    '<td>' +
      '<select class="ts-input size-select-input">' +
        '<option value="S">S</option>' +
        '<option value="M">M</option>' +
        '<option value="L" selected>L</option>' +
        '<option value="XL">XL</option>' +
        '<option value="XXL">XXL</option>' +
        '<option value="S (GK)">S (GK)</option>' +
        '<option value="M (GK)">M (GK)</option>' +
        '<option value="L (GK)">L (GK)</option>' +
        '<option value="XL (GK)">XL (GK)</option>' +
        '<option value="XXL (GK)">XXL (GK)</option>' +
      '</select>' +
    '</td>' +
    '<td>' +
      '<select class="ts-input sleeve-select-input" onchange="updatePrices()">' +
        '<option value="half">Half Sleeve</option>' +
        '<option value="full">Full Sleeve</option>' +
      '</select>' +
    '</td>' +
    '<td class="row-price"></td>' +
    '<td class="action-col"><button type="button" class="remove-row-btn" onclick="removeRow(this)">&times;</button></td>';

  tbody.appendChild(row);
  document.getElementById("studioFeedback").textContent = "";
  syncRowCount();
  updatePrices();
}

// Remove a player row (minimum 8 rows)
function removeRow(btn) {
  let rows = document.querySelectorAll("#rosterTableBody tr");
  let msg = document.getElementById("studioFeedback");

  if (rows.length <= minRows) {
    msg.textContent = "Minimum 8 player rows are required.";
    return;
  }

  btn.parentNode.parentNode.remove();
  msg.textContent = "";
  syncRowCount();
  updatePrices();
}

// Validate form and save custom order to bag
function validateForm() {
  let rows = document.querySelectorAll("#rosterTableBody tr");
  let amount = rows.length;
  let team = document.getElementById("teamNameInput").value.trim();
  let msg = document.getElementById("studioFeedback");
  let fabricKey = document.getElementById("fabricSelect").value;
  let fabric = fabricPrices[fabricKey];

  msg.textContent = "";

  if (amount < minRows) {
    msg.textContent = "Minimum order for custom team jerseys is 8 pieces.";
    return false;
  }

  if (team === "") {
    msg.textContent = "Please enter your Team name.";
    return false;
  }

  if (playerImg === "") {
    msg.textContent = "Please upload your Player Jersey Design image.";
    return false;
  }

  // Collect player list and calculate exact total price
  let roster = [];
  let totalPrice = 0;

  for (let i = 0; i < rows.length; i++) {
    let pName = rows[i].querySelector(".player-name-input").value.trim();
    let pNum = rows[i].querySelector(".squad-num-input").value.trim();
    let pSize = rows[i].querySelector(".size-select-input").value;
    let sleeve = rows[i].querySelector(".sleeve-select-input").value;
    let sleeveLabel = sleeve === "full" ? "Full" : "Half";

    totalPrice += fabric[sleeve];

    if (pName !== "" || pNum !== "") {
      let finalName = pName !== "" ? pName : "PLAYER";
      let finalNum = pNum !== "" ? pNum : "0";
      roster.push(finalName + " #" + finalNum + " (" + pSize + ", " + sleeveLabel + ")");
    }
  }

  let saved = localStorage.getItem(bagKey);
  let bag = saved ? JSON.parse(saved) : [];

  bag.push({
    id: "custom-team-" + Date.now(),
    title: team + " Custom Team Kit",
    teamName: team,
    edition: "CUSTOM STUDIO",
    fabric: fabric.name,
    image: playerImg,
    gkImage: gkImg,
    detailImage: detailImg,
    size: fabric.name + " (" + amount + " pcs)",
    price: totalPrice / amount,
    qty: amount,
    hasPrint: false,
    roster: roster.join(", "),
    printName: roster.join(", "),
    printNumber: "",
    isCustomOrder: true
  });

  try {
    localStorage.setItem(bagKey, JSON.stringify(bag));
  } catch (err) {
    msg.textContent = "Uploaded design image is too large. Please compress to WebP/JPG under 300KB.";
    return false;
  }

  window.location.href = "../Cart/index.html";
  return false;
}

// Connect upload, fabric, and button events
document.getElementById("playerKitUpload").addEventListener("change", function () {
  loadImage("playerKitUpload", "playerKitPreview", "playerKitPlaceholder", function (val) { playerImg = val; });
});

document.getElementById("gkKitUpload").addEventListener("change", function () {
  loadImage("gkKitUpload", "gkKitPreview", "gkKitPlaceholder", function (val) { gkImg = val; });
});

document.getElementById("additionalDetailUpload").addEventListener("change", function () {
  loadImage("additionalDetailUpload", "detailPreview", "detailPlaceholder", function (val) { detailImg = val; });
});

document.getElementById("fabricSelect").addEventListener("change", updatePrices);
document.getElementById("addPlayerRowBtn").addEventListener("click", addRow);

// Fill up to 8 default rows on page load
while (document.querySelectorAll("#rosterTableBody tr").length < minRows) {
  addRow();
}
syncRowCount();
updatePrices();
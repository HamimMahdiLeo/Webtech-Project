const bagKey = "threadedStoriesBag";
const unitPrice = 1150;

let playerImg = "";
let gkImg = "";

// Preview uploaded Player jersey image
function loadPlayerImg() {
  let file = document.getElementById("playerKitUpload").files[0];
  if (!file) {
    return;
  }

  let reader = new FileReader();
  reader.onload = function (event) {
    playerImg = event.target.result;
    let preview = document.getElementById("playerKitPreview");
    preview.src = playerImg;
    preview.style.display = "block";
    document.getElementById("playerKitPlaceholder").style.display = "none";
  };
  reader.readAsDataURL(file);
}

// Preview uploaded GK jersey image
function loadGkImg() {
  let file = document.getElementById("gkKitUpload").files[0];
  if (!file) {
    return;
  }

  let reader = new FileReader();
  reader.onload = function (event) {
    gkImg = event.target.result;
    let preview = document.getElementById("gkKitPreview");
    preview.src = gkImg;
    preview.style.display = "block";
    document.getElementById("gkKitPlaceholder").style.display = "none";
  };
  reader.readAsDataURL(file);
}

// Add a new player row to the table
function addRow() {
  let tbody = document.getElementById("rosterTableBody");
  let row = document.createElement("tr");

  row.innerHTML =
    '<td>' +
      '<input type="text" class="ts-input player-name-input" placeholder="Player name">' +
    '</td>' +
    '<td>' +
      '<input type="number" class="ts-input squad-num-input" min="0" max="99" placeholder="7">' +
    '</td>' +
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
    '<td class="action-col">' +
      '<button type="button" class="remove-row-btn" onclick="removeRow(this)">&times;</button>' +
    '</td>';

  tbody.appendChild(row);
}

// Remove a player row (keep at least 1 row)
function removeRow(btn) {
  let rows = document.querySelectorAll("#rosterTableBody tr");
  if (rows.length > 1) {
    let row = btn.parentNode.parentNode;
    row.remove();
  }
}

// Validate form and save custom order to bag
function validateForm() {
  let amount = Number(document.getElementById("jerseyAmount").value);
  let team = document.getElementById("teamNameInput").value.trim();
  let msg = document.getElementById("studioFeedback");

  msg.innerHTML = "";

  if (amount < 8) {
    msg.innerHTML = "Minimum order for custom team jerseys is 8 pieces.";
    return false;
  }

  if (team === "") {
    msg.innerHTML = "Please enter your Team name.";
    return false;
  }

  if (playerImg === "") {
    msg.innerHTML = "Please upload your Player Jersey Design image.";
    return false;
  }

  // Collect player list from table
  let rows = document.querySelectorAll("#rosterTableBody tr");
  let roster = [];

  for (let i = 0; i < rows.length; i++) {
    let pName = rows[i].querySelector(".player-name-input").value.trim();
    let pNum = rows[i].querySelector(".squad-num-input").value.trim();
    let pSize = rows[i].querySelector(".size-select-input").value;

    if (pName !== "" || pNum !== "") {
      let finalName = pName !== "" ? pName : "PLAYER";
      let finalNum = pNum !== "" ? pNum : "0";
      roster.push(finalName + " #" + finalNum + " (" + pSize + ")");
    }
  }

  let saved = localStorage.getItem(bagKey);
  let bag = saved ? JSON.parse(saved) : [];

  bag.push({
    id: "custom-team-" + Date.now(),
    title: team + " Custom Team Kit",
    edition: "CUSTOM STUDIO",
    image: playerImg,
    gkImage: gkImg,
    size: "Roster (" + amount + " pcs)",
    price: unitPrice,
    qty: amount,
    hasPrint: false,
    printName: roster.join(", "),
    printNumber: "",
    isCustomOrder: true
  });

  try {
    localStorage.setItem(bagKey, JSON.stringify(bag));
  } catch (err) {
    msg.innerHTML = "Uploaded design image is too large. Please compress to WebP/JPG under 300KB.";
    return false;
  }

  window.location.href = "../Cart/index.html";
  return false;
}

// Connect upload and button events
document.getElementById("playerKitUpload").addEventListener("change", loadPlayerImg);
document.getElementById("gkKitUpload").addEventListener("change", loadGkImg);
document.getElementById("addPlayerRowBtn").addEventListener("click", addRow);
const bagKey = "threadedStoriesBag";
const cards = document.querySelectorAll(".product-card");
const itemCount = document.getElementById("itemCount");
const emptyState = document.getElementById("emptyState");
const searchInput = document.getElementById("searchInput");
const catLinks = document.querySelectorAll(".cat-link");
const allJerseysBtn = document.getElementById("allJerseysBtn");
const cartCount = document.getElementById("cartCount");

let activeFilter = "";
let currentJersey = null;
let bag = [];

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

function updateCartCount() {
  let total = 0;
  for (let i = 0; i < bag.length; i++) {
    total += Number(bag[i].qty);
  }
  cartCount.textContent = total;
}

loadBag();
updateCartCount();

function filterProducts() {
  let query = searchInput.value.trim().toLowerCase();
  let visible = 0;

  for (let i = 0; i < cards.length; i++) {
    let card = cards[i];
    let name = card.dataset.name.toLowerCase();
    let collection = card.dataset.collection.toLowerCase();

    let matchesCategory = activeFilter === "" || collection.includes(activeFilter);
    let matchesSearch = query === "" || name.includes(query) || collection.includes(query);

    if (matchesCategory && matchesSearch) {
      card.style.display = "flex";
      visible++;
    } else {
      card.style.display = "none";
    }
  }

  itemCount.textContent = visible + " items";

  if (visible === 0) {
    emptyState.style.display = "block";
  } else {
    emptyState.style.display = "none";
  }
}

searchInput.addEventListener("input", filterProducts);

for (let i = 0; i < catLinks.length; i++) {
  catLinks[i].addEventListener("click", function () {
    activeFilter = this.dataset.filter.toLowerCase();
    filterProducts();
  });
}

allJerseysBtn.addEventListener("click", function () {
  activeFilter = "";
  searchInput.value = "";
  filterProducts();
});

// Modal elements
const modal = document.getElementById("productModal");
const closeModalBtn = document.getElementById("closeModalBtn");
const modalImg = document.getElementById("modalImg");
const modalEdition = document.getElementById("modalEdition");
const modalTitle = document.getElementById("modalTitle");
const modalCaption = document.getElementById("modalCaption");
const modalPrice = document.getElementById("modalPrice");
const modalQty = document.getElementById("modalQty");
const modalAddBtn = document.getElementById("modalAddBtn");
const sizeButtons = document.querySelectorAll(".size-btn");

for (let i = 0; i < cards.length; i++) {
  cards[i].addEventListener("click", function () {
    currentJersey = {
      id: Number(this.dataset.id),
      title: this.dataset.name,
      edition: this.dataset.collection,
      price: Number(this.dataset.price),
      image: this.dataset.img
    };

    modalImg.src = currentJersey.image;
    modalEdition.textContent = currentJersey.edition;
    modalTitle.textContent = currentJersey.title;
    modalCaption.textContent = this.dataset.caption;

    if (this.dataset.caption) {
      modalCaption.style.display = "block";
    } else {
      modalCaption.style.display = "none";
    }

    modalPrice.textContent = currentJersey.price;
    modalQty.textContent = "1";
    modal.classList.add("show");
  });
}

closeModalBtn.addEventListener("click", function () {
  modal.classList.remove("show");
});

modal.addEventListener("click", function (event) {
  if (event.target === modal) {
    modal.classList.remove("show");
  }
});

for (let i = 0; i < sizeButtons.length; i++) {
  sizeButtons[i].addEventListener("click", function () {
    for (let j = 0; j < sizeButtons.length; j++) {
      sizeButtons[j].classList.remove("selected");
    }
    this.classList.add("selected");
  });
}

document.getElementById("modalMinusBtn").addEventListener("click", function () {
  let qty = Number(modalQty.textContent);
  if (qty > 1) {
    modalQty.textContent = qty - 1;
  }
});

document.getElementById("modalPlusBtn").addEventListener("click", function () {
  let qty = Number(modalQty.textContent);
  modalQty.textContent = qty + 1;
});

// Add to Bag
modalAddBtn.addEventListener("click", function () {
  if (currentJersey === null) {
    return;
  }

  loadBag();

  let selectedSize = document.querySelector(".size-btn.selected");
  let size = "M";
  if (selectedSize) {
    size = selectedSize.textContent.trim();
  }

  let qty = Number(modalQty.textContent);
  let found = false;

  for (let i = 0; i < bag.length; i++) {
    if (bag[i].id === currentJersey.id && bag[i].size === size) {
      bag[i].qty = Number(bag[i].qty) + qty;
      found = true;
      break;
    }
  }

  if (found === false) {
    let newItem = {
      id: currentJersey.id,
      title: currentJersey.title,
      edition: currentJersey.edition,
      price: currentJersey.price,
      image: currentJersey.image,
      size: size,
      qty: qty,
      isCustomOrder: false,
      hasPrint: false,
      printName: "",
      printNumber: ""
    };

    bag[bag.length] = newItem;
  }

  saveBag();
  updateCartCount();
  modal.classList.remove("show");
  alert(currentJersey.title + " (" + size + ") added to your bag!");
});

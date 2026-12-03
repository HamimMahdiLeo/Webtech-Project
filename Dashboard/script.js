// STORAGE KEY FOR BAG
const BAG_KEY = "threadedStoriesBag";


// STATE
let bag = JSON.parse(localStorage.getItem(BAG_KEY)) || [];
let currentItem = null;


// CART COUNTER
function updateCart() {
    let qty = 0;
    let total = 0;

    for (let i = 0; i < bag.length; i++) {
        qty += bag[i].qty;
        total += (bag[i].price + (bag[i].hasPrint ? 250 : 0)) * bag[i].qty;
    }

    document.getElementById("cartTotal").textContent = total.toLocaleString("en-IN");
    document.getElementById("cartCount").textContent = qty;
}


// RENDER CATALOG FROM DATABASE
async function renderCatalog() {
    let catalog = document.getElementById("catalog");
    let empty = document.getElementById("emptyState");

    let res = await fetch("../get_jerseys.php");
    let products = await res.json();

    let oldCards = catalog.querySelectorAll(".product-card");
    for (let i = 0; i < oldCards.length; i++) {
        oldCards[i].remove();
    }

    document.getElementById("itemCount").textContent = products.length + " items";

    if (products.length === 0) {
        empty.querySelector("h3").textContent = "No jerseys available yet";
        empty.querySelector("p").textContent = "New season drops will appear here once added by the admin.";
        empty.style.display = "block";
        return;
    }

    empty.style.display = "none";

    for (let i = 0; i < products.length; i++) {
        let item = products[i];
        let title = item.kit ? item.name + " (" + item.kit + ")" : item.name;

        let card = document.createElement("div");
        card.className = "product-card";
        card.innerHTML =
            '<div class="card-img">' +
                '<img src="' + item.image + '" alt="' + title + '">' +
                '<span class="preview-badge">QUICK PREVIEW</span>' +
            '</div>' +
            '<div class="card-info">' +
                '<small class="tag">' + item.tag.toUpperCase() + '</small>' +
                '<h3>' + title + '</h3>' +
                '<p class="price-row">&#2547;<span>' + item.price + '</span></p>' +
            '</div>';

        card.addEventListener("click", function () {
            openModal(item, title);
        });

        catalog.insertBefore(card, empty);
    }
}


// SEARCH AND FILTER
function filterJerseys() {
    let query = document.getElementById("searchInput").value.trim().toLowerCase();
    let cards = document.querySelectorAll(".product-card");
    let empty = document.getElementById("emptyState");
    let visible = 0;

    if (cards.length === 0) {
        document.getElementById("itemCount").textContent = "0 items";
        empty.querySelector("h3").textContent = "No jerseys available yet";
        empty.querySelector("p").textContent = "New season drops will appear here once added by the admin.";
        empty.style.display = "block";
        return;
    }

    for (let i = 0; i < cards.length; i++) {
        let title = cards[i].querySelector("h3").textContent.toLowerCase();
        let tag = cards[i].querySelector(".tag").textContent.toLowerCase();

        if (title.indexOf(query) !== -1 || tag.indexOf(query) !== -1) {
            cards[i].style.display = "flex";
            visible++;
        } else {
            cards[i].style.display = "none";
        }
    }

    document.getElementById("itemCount").textContent = visible + " items";

    if (visible === 0) {
        empty.querySelector("h3").textContent = "No jerseys matched your search";
        empty.querySelector("p").textContent = "Try searching for another team, club, or collection.";
        empty.style.display = "block";
    } else {
        empty.style.display = "none";
    }
}


// PRODUCT MODAL
function openModal(item, title) {
    currentItem = {
        title: title,
        edition: item.tag.toUpperCase(),
        price: Number(item.price),
        image: item.image
    };

    document.getElementById("modalImg").src = item.image;
    document.getElementById("modalImg").alt = title;
    document.getElementById("modalEdition").textContent = currentItem.edition;
    document.getElementById("modalTitle").textContent = title;
    document.getElementById("modalPrice").textContent = currentItem.price;
    document.getElementById("modalQty").textContent = 1;

    let caption = document.getElementById("modalCaption");
    if (item.caption) {
        caption.textContent = item.caption;
        caption.style.display = "block";
    } else {
        caption.textContent = "";
        caption.style.display = "none";
    }

    let sizeBtns = document.querySelectorAll("#productModal .size-btn");
    let picked = false;

    for (let i = 0; i < sizeBtns.length; i++) {
        let sz = sizeBtns[i].textContent;
        let inStock = item.sizes ? (item.sizes[sz] || 0) > 0 : true;

        sizeBtns[i].disabled = !inStock;
        sizeBtns[i].style.opacity = inStock ? "1" : "0.35";
        sizeBtns[i].style.cursor = inStock ? "pointer" : "not-allowed";

        if (inStock && !picked) {
            sizeBtns[i].className = "size-btn selected";
            picked = true;
        } else {
            sizeBtns[i].className = "size-btn";
        }
    }

    document.getElementById("productModal").classList.add("show");
}

function closeModal() {
    document.getElementById("productModal").classList.remove("show");
}

let sizeButtons = document.querySelectorAll("#productModal .size-btn");
for (let i = 0; i < sizeButtons.length; i++) {
    sizeButtons[i].addEventListener("click", function () {
        if (this.disabled) {
            return;
        }
        for (let j = 0; j < sizeButtons.length; j++) {
            sizeButtons[j].classList.remove("selected");
        }
        this.classList.add("selected");
    });
}

document.getElementById("modalMinusBtn").addEventListener("click", function () {
    let qtyEl = document.getElementById("modalQty");
    let qty = Number(qtyEl.textContent);
    if (qty > 1) {
        qtyEl.textContent = qty - 1;
    }
});

document.getElementById("modalPlusBtn").addEventListener("click", function () {
    let qtyEl = document.getElementById("modalQty");
    qtyEl.textContent = Number(qtyEl.textContent) + 1;
});

document.getElementById("modalAddBtn").addEventListener("click", function () {
    let activeSize = document.querySelector("#productModal .size-btn.selected");
    if (!activeSize || !currentItem) {
        return;
    }

    let qty = Number(document.getElementById("modalQty").textContent);
    let size = activeSize.textContent;
    let id = currentItem.title.toLowerCase().replace(/[^a-z0-9]+/g, "-") + "-" + size.toLowerCase();

    let found = false;
    for (let i = 0; i < bag.length; i++) {
        if (bag[i].id === id) {
            bag[i].qty += qty;
            found = true;
            break;
        }
    }

    if (!found) {
        bag.push({
            id: id,
            title: currentItem.title,
            edition: currentItem.edition,
            image: currentItem.image,
            size: size,
            price: currentItem.price,
            qty: qty,
            hasPrint: false,
            printName: "",
            printNumber: "",
            isCustomOrder: false
        });
    }

    localStorage.setItem(BAG_KEY, JSON.stringify(bag));
    updateCart();
    closeModal();
});

document.getElementById("closeModalBtn").addEventListener("click", closeModal);
document.getElementById("productModal").addEventListener("click", function (event) {
    if (event.target.id === "productModal") {
        closeModal();
    }
});


// NAVIGATION AND SEARCH
document.getElementById("allJerseysBtn").addEventListener("click", function () {
    document.getElementById("searchInput").value = "";
    filterJerseys();
});

let catLinks = document.querySelectorAll(".cat-link");
for (let i = 0; i < catLinks.length; i++) {
    catLinks[i].addEventListener("click", function () {
        document.getElementById("searchInput").value = this.getAttribute("data-filter");
        filterJerseys();
    });
}

document.getElementById("searchInput").addEventListener("keyup", filterJerseys);

window.addEventListener("storage", function (event) {
    if (event.key === BAG_KEY) {
        bag = JSON.parse(localStorage.getItem(BAG_KEY)) || [];
        updateCart();
    }
});


// INITIALIZE
renderCatalog();
updateCart();
const BAG_KEY = "coffeeBag";
const COUPON_KEY = "coffeeBagCoupon";
const COUPONS = {
    BREW10: { type: "percent", value: 10 },
    BEANS5: { type: "flat", value: 5 }
};

function getBag() {
    const saved = localStorage.getItem(BAG_KEY);
    return saved ? JSON.parse(saved) : {};
}

function saveBag(bag) {
    localStorage.setItem(BAG_KEY, JSON.stringify(bag));
}

function getActiveCoupon() {
    const code = localStorage.getItem(COUPON_KEY);
    return code && COUPONS[code] ? code : null;
}

function setActiveCoupon(code) {
    if (code && COUPONS[code]) {
        localStorage.setItem(COUPON_KEY, code);
    } else {
        localStorage.removeItem(COUPON_KEY);
    }
}

function updateBagCount() {
    const bag = getBag();
    const totalQty = Object.values(bag).reduce((sum, item) => sum + item.quantity, 0);
    const countEl = document.getElementById("bag-count");
    if (countEl) {
        countEl.textContent = totalQty;
    }
}

function addToBag(item) {
    const bag = getBag();

    if (bag[item.id]) {
        bag[item.id].quantity += 1;
    } else {
        bag[item.id] = {
            id: item.id,
            name: item.name,
            price: Number(item.price),
            image: item.image,
            quantity: 1
        };
    }

    saveBag(bag);
    updateBagCount();
}

function bindAddButtons() {
    const buttons = document.querySelectorAll(".add-to-bag");

    buttons.forEach((button) => {
        button.addEventListener("click", () => {
            addToBag({
                id: button.dataset.id,
                name: button.dataset.name,
                price: button.dataset.price,
                image: button.dataset.image
            });

            const originalText = button.textContent;
            button.textContent = "Added";
            button.disabled = true;

            setTimeout(() => {
                button.textContent = originalText;
                button.disabled = false;
            }, 700);
        });
    });
}

function removeItem(itemId) {
    const bag = getBag();
    delete bag[itemId];
    saveBag(bag);
    renderBagPage();
    updateBagCount();
}

function updateItemQuantity(itemId, newQty) {
    const bag = getBag();

    if (!bag[itemId]) {
        return;
    }

    if (newQty <= 0) {
        delete bag[itemId];
    } else {
        bag[itemId].quantity = newQty;
    }

    saveBag(bag);
    renderBagPage();
    updateBagCount();
}

function renderBagPage() {
    const tableBody = document.getElementById("bag-items");
    const subTotalEl = document.getElementById("bag-subtotal");
    const discountEl = document.getElementById("bag-discount");
    const totalEl = document.getElementById("bag-grand-total");
    const emptyMessage = document.getElementById("empty-bag-message");
    const tableWrapper = document.getElementById("bag-table-wrapper");
    const couponMessage = document.getElementById("coupon-message");
    const couponInput = document.getElementById("coupon-code");
    const applyCouponButton = document.getElementById("apply-coupon");
    const clearBagButton = document.getElementById("clear-bag");

    if (!tableBody || !totalEl || !emptyMessage || !tableWrapper || !subTotalEl || !discountEl) {
        return;
    }

    const bag = getBag();
    const items = Object.values(bag);

    tableBody.innerHTML = "";

    if (items.length === 0) {
        tableWrapper.style.display = "none";
        emptyMessage.style.display = "block";
        subTotalEl.textContent = "$0.00";
        discountEl.textContent = "$0.00";
        totalEl.textContent = "$0.00";
        setActiveCoupon(null);
        if (couponMessage) {
            couponMessage.textContent = "";
        }
        return;
    }

    tableWrapper.style.display = "block";
    emptyMessage.style.display = "none";

    let subTotal = 0;

    items.forEach((item) => {
        const lineTotal = item.price * item.quantity;
        subTotal += lineTotal;

        const row = document.createElement("tr");
        row.innerHTML = `
            <td>${item.name}</td>
            <td>$${item.price.toFixed(2)}</td>
            <td>
                <input
                    class="qty-input"
                    type="number"
                    min="0"
                    value="${item.quantity}"
                    data-qty-id="${item.id}"
                >
            </td>
            <td>$${lineTotal.toFixed(2)}</td>
            <td>
                <button class="remove-btn" data-remove-id="${item.id}" type="button">Remove</button>
            </td>
        `;

        tableBody.appendChild(row);
    });

    const activeCoupon = getActiveCoupon();
    let discountAmount = 0;

    if (activeCoupon) {
        const coupon = COUPONS[activeCoupon];
        if (coupon.type === "percent") {
            discountAmount = subTotal * (coupon.value / 100);
        } else {
            discountAmount = coupon.value;
        }
    }

    if (discountAmount > subTotal) {
        discountAmount = subTotal;
    }

    const grandTotal = subTotal - discountAmount;

    subTotalEl.textContent = `$${subTotal.toFixed(2)}`;
    discountEl.textContent = `-$${discountAmount.toFixed(2)}`;
    totalEl.textContent = `$${grandTotal.toFixed(2)}`;

    if (couponInput && activeCoupon) {
        couponInput.value = activeCoupon;
    }

    if (couponMessage && activeCoupon) {
        couponMessage.textContent = `${activeCoupon} applied successfully.`;
    }

    document.querySelectorAll("[data-remove-id]").forEach((button) => {
        button.addEventListener("click", () => removeItem(button.dataset.removeId));
    });

    document.querySelectorAll("[data-qty-id]").forEach((input) => {
        input.addEventListener("change", () => {
            const qty = Number(input.value);
            const validQty = Number.isFinite(qty) && qty >= 0 ? Math.floor(qty) : 1;
            updateItemQuantity(input.dataset.qtyId, validQty);
        });
    });

    if (applyCouponButton && couponInput) {
        applyCouponButton.onclick = () => {
            const enteredCode = couponInput.value.trim().toUpperCase();
            if (COUPONS[enteredCode]) {
                setActiveCoupon(enteredCode);
                if (couponMessage) {
                    couponMessage.textContent = `${enteredCode} applied successfully.`;
                }
            } else {
                setActiveCoupon(null);
                if (couponMessage) {
                    couponMessage.textContent = "Invalid coupon code.";
                }
            }
            renderBagPage();
        };
    }

    if (clearBagButton) {
        clearBagButton.onclick = () => {
            localStorage.removeItem(BAG_KEY);
            setActiveCoupon(null);
            renderBagPage();
            updateBagCount();
        };
    }
}

function bindShopFilters() {
    const roastFilter = document.getElementById("roast-filter");
    const sortFilter = document.getElementById("sort-filter");
    const maxPrice = document.getElementById("max-price");
    const maxPriceValue = document.getElementById("max-price-value");
    const clearFilters = document.getElementById("clear-filters");
    const grid = document.querySelector(".product-grid");

    if (!roastFilter || !sortFilter || !maxPrice || !maxPriceValue || !clearFilters || !grid) {
        return;
    }

    const allCards = Array.from(grid.querySelectorAll(".product-card[data-id]"));

    function sortCards(order) {
        const cards = [...allCards];
        cards.sort((a, b) => {
            const priceA = Number(a.dataset.price);
            const priceB = Number(b.dataset.price);
            const ratingA = Number(a.dataset.rating);
            const ratingB = Number(b.dataset.rating);
            const nameA = a.dataset.name || "";
            const nameB = b.dataset.name || "";

            if (order === "price-low") {
                return priceA - priceB;
            }
            if (order === "price-high") {
                return priceB - priceA;
            }
            if (order === "rating-high") {
                return ratingB - ratingA;
            }
            if (order === "name-asc") {
                return nameA.localeCompare(nameB);
            }
            return 0;
        });

        cards.forEach((card) => grid.appendChild(card));
    }

    function filterCards() {
        const roastValue = roastFilter.value;
        const maxPriceValueNumber = Number(maxPrice.value);

        maxPriceValue.textContent = `$${maxPriceValueNumber.toFixed(2)}`;

        allCards.forEach((card) => {
            const price = Number(card.dataset.price);
            const roast = card.dataset.roast;
            const roastMatch = roastValue === "all" || roast === roastValue;
            const priceMatch = price <= maxPriceValueNumber;

            card.classList.toggle("hidden-card", !(roastMatch && priceMatch));
        });

        sortCards(sortFilter.value);
    }

    roastFilter.addEventListener("change", filterCards);
    sortFilter.addEventListener("change", filterCards);
    maxPrice.addEventListener("input", filterCards);

    clearFilters.addEventListener("click", () => {
        roastFilter.value = "all";
        sortFilter.value = "featured";
        maxPrice.value = "8";
        filterCards();
    });

    filterCards();
}

function bindQuickViewModal() {
    const modal = document.getElementById("quick-view-modal");
    const closeBtn = document.getElementById("close-quick-view");
    const imageEl = document.getElementById("quick-view-image");
    const nameEl = document.getElementById("quick-view-name");
    const priceEl = document.getElementById("quick-view-price");
    const metaEl = document.getElementById("quick-view-meta");
    const descEl = document.getElementById("quick-view-description");

    if (!modal || !closeBtn || !imageEl || !nameEl || !priceEl || !metaEl || !descEl) {
        return;
    }

    function closeModal() {
        modal.classList.remove("open");
        modal.setAttribute("aria-hidden", "true");
    }

    document.querySelectorAll(".quick-view").forEach((button) => {
        button.addEventListener("click", () => {
            imageEl.src = button.dataset.image || "https://via.placeholder.com/200";
            imageEl.alt = button.dataset.name || "Coffee";
            nameEl.textContent = button.dataset.name || "Coffee";
            priceEl.textContent = `$${Number(button.dataset.price || 0).toFixed(2)}`;
            metaEl.innerHTML = `
                <span>${button.dataset.roast || "Unknown"} Roast</span>
                <span>${button.dataset.origin || "Unknown"}</span>
                <span>${button.dataset.rating || "0"}★</span>
                <span>Intensity ${button.dataset.intensity || "0"}/5</span>
            `;
            descEl.textContent = button.dataset.description || "";

            modal.classList.add("open");
            modal.setAttribute("aria-hidden", "false");
        });
    });

    closeBtn.addEventListener("click", closeModal);
    modal.addEventListener("click", (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeModal();
        }
    });
}

function bindNewsletterForm() {
    const form = document.getElementById("newsletter-form");
    const message = document.getElementById("newsletter-message");
    const emailInput = document.getElementById("newsletter-email");

    if (!form || !message || !emailInput) {
        return;
    }

    form.addEventListener("submit", (event) => {
        event.preventDefault();
        const email = emailInput.value.trim();

        if (!email || !email.includes("@")) {
            message.textContent = "Please enter a valid email address.";
            return;
        }

        localStorage.setItem("newsletterEmail", email);
        message.textContent = "Thanks for subscribing. Check your inbox for a welcome offer.";
        form.reset();
    });
}

document.addEventListener("DOMContentLoaded", () => {
    updateBagCount();
    bindAddButtons();
    renderBagPage();
    bindShopFilters();
    bindQuickViewModal();
    bindNewsletterForm();
});

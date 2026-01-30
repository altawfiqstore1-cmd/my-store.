let cart = [];
const productGrid = document.querySelector(".product-grid");
const cartModal = document.getElementById("cartModal");
const orderFormModal = document.getElementById("orderFormModal");

/* THEME TOGGLE */
document.getElementById("themeToggle").addEventListener("click", () => {
    document.body.classList.toggle("dark");
    document.body.classList.toggle("light");
});

/* LOAD PRODUCTS */
fetch("products.php")
    .then(res => res.json())
    .then(data => {
        data.forEach(p => {
            const box = document.createElement("div");
            box.className = "product-card";

            box.innerHTML = `
                <img src="${p.image}">
                <h3>${p.name}</h3>
                <p>$${p.price}</p>
                <button onclick="addToCart(${p.id}, '${p.name}', ${p.price})">
                    Add to Cart
                </button>
            `;

            productGrid.appendChild(box);
        });
    });

/* ADD TO CART */
function addToCart(id, name, price) {
    const existing = cart.find(i => i.id === id);
    if (existing) {
        existing.quantity++;
    } else {
        cart.push({ id, name, price, quantity: 1 });
    }
    updateCartUI();
}

/* UPDATE CART */
function updateCartUI() {
    const count = cart.reduce((a, b) => a + b.quantity, 0);
    const total = cart.reduce((a, b) => a + b.price * b.quantity, 0);

    document.getElementById("cartCount").textContent = count;
    document.getElementById("cartTotal").textContent = "$" + total.toFixed(2);
}

/* SHOW CART */
document.getElementById("floatingCart").onclick = () => {
    cartModal.style.display = "flex";
    renderCart();
};

document.getElementById("closeCart").onclick = () => {
    cartModal.style.display = "none";
};

/* RENDER CART ITEMS */
function renderCart() {
    const container = document.getElementById("cartItems");
    container.innerHTML = "";

    cart.forEach((item, i) => {
        const row = document.createElement("div");
        row.innerHTML = `
            <strong>${item.name}</strong><br>
            Quantity: ${item.quantity}<br>
            Total: $${(item.price * item.quantity).toFixed(2)}
            <br>
            <button onclick="removeItem(${i})">Remove</button>
        `;
        container.appendChild(row);
    });
}

/* REMOVE ITEM */
function removeItem(i) {
    cart.splice(i, 1);
    updateCartUI();
    renderCart();
}

/* OPEN ORDER FORM */
document.getElementById("placeOrderBtn").onclick = () => {
    cartModal.style.display = "none";
    orderFormModal.style.display = "flex";
};

/* CLOSE ORDER FORM */
document.getElementById("closeOrderForm").onclick = () => {
    orderFormModal.style.display = "none";
};

/* SUBMIT ORDER */
document.getElementById("orderForm").onsubmit = async (e) => {
    e.preventDefault();

    const form = new FormData(e.target);

    const orderData = {
        full_name: form.get("full_name"),
        phone: form.get("phone"),
        address: form.get("address"),
        notes: form.get("notes"),
        total_price: cart.reduce((a, b) => a + b.price * b.quantity, 0),
        items: cart
    };

    const res = await fetch("cart.php", {
        method: "POST",
        body: JSON.stringify(orderData)
    });

    const data = await res.json();

    if (data.success) {
        cart = [];
        window.location.href = "order-success.php";
    }
};
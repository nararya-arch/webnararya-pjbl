let cart = JSON.parse(localStorage.getItem("cart")) || [];

const cartItems = document.getElementById("cartItems");
const totalPrice = document.getElementById("totalPrice");
const cartCount = document.getElementById("cartCount");
const welcomeUser = document.getElementById("welcomeUser");
const cartSidebar = document.getElementById("cartSidebar");
const cartOverlay = document.getElementById("cartOverlay");
const orderNote = document.getElementById("orderNote");
const clickSound = document.getElementById("clickSound");

/* USER */
const currentUser = JSON.parse(localStorage.getItem("currentUser"));
if (currentUser && currentUser.username && welcomeUser) {
  welcomeUser.textContent = `Hi, ${currentUser.username} 👋`;
}

/* NOTE */
const savedNote = localStorage.getItem("orderNote");
if (savedNote && orderNote) {
  orderNote.value = savedNote;
}

if (orderNote) {
  orderNote.addEventListener("input", () => {
    localStorage.setItem("orderNote", orderNote.value);
  });
}

/* SOUND */
function playClick() {
  if (!clickSound) return;
  clickSound.currentTime = 0;
  clickSound.play().catch(() => {});
}

document.addEventListener("click", function (e) {
  if (
    e.target.tagName === "BUTTON" ||
    e.target.closest(".cart-icon-wrap")
  ) {
    playClick();
  }
});

/* HELPER */
function formatRupiah(number) {
  return "Rp" + number.toLocaleString("id-ID");
}

function saveCart() {
  localStorage.setItem("cart", JSON.stringify(cart));
}

/* CART */
function addToCart(name, price) {
  const item = cart.find(product => product.name === name);

  if (item) {
    item.qty += 1;
  } else {
    cart.push({ name, price, qty: 1 });
  }

  saveCart();
  updateCart();
  openCart();
}

function updateCart() {
  if (!cartItems || !totalPrice || !cartCount) return;

  cartItems.innerHTML = "";

  let total = 0;
  let totalQty = 0;

  cart.forEach((item, index) => {
    total += item.price * item.qty;
    totalQty += item.qty;

    const li = document.createElement("li");
    li.innerHTML = `
      <div class="cart-text">
        <strong>${item.name}</strong><br>
        ${formatRupiah(item.price)} x ${item.qty}
      </div>
      <div class="cart-actions">
        <button type="button" onclick="changeQty(${index}, -1)">-</button>
        <button type="button" onclick="changeQty(${index}, 1)">+</button>
        <button type="button" class="remove-btn" onclick="removeItem(${index})">x</button>
      </div>
    `;
    cartItems.appendChild(li);
  });

  totalPrice.textContent = formatRupiah(total);
  cartCount.textContent = totalQty;
}

function changeQty(index, change) {
  cart[index].qty += change;

  if (cart[index].qty <= 0) {
    cart.splice(index, 1);
  }

  saveCart();
  updateCart();
}

function removeItem(index) {
  cart.splice(index, 1);
  saveCart();
  updateCart();
}

function clearCart() {
  cart = [];
  saveCart();
  updateCart();
}

/* SIDEBAR */
function toggleCart() {
  if (cartSidebar) cartSidebar.classList.toggle("show");
  if (cartOverlay) cartOverlay.classList.toggle("show");
}

function openCart() {
  if (cartSidebar) cartSidebar.classList.add("show");
  if (cartOverlay) cartOverlay.classList.add("show");
}

/* CHECKOUT */
function checkout() {
  if (cart.length === 0) {
    alert("Keranjang kosong!");
    return;
  }

  const data = {
    items: cart,
    total: cart.reduce((sum, item) => sum + item.price * item.qty, 0),
    note: orderNote.value
  };

  fetch("checkout.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json"
    },
    body: JSON.stringify(data)
  })
  .then(res => res.json())
  .then(res => {
    if (res.status === "success") {
      alert("Order berhasil disimpan!");
      clearCart();
    }
  });
}
/* NAVIGATION */
function goHome() {
  window.location.href = "index.html";
}

/* INIT */
updateCart();

function loadProfileStatus() {
  const currentUser = JSON.parse(localStorage.getItem("currentUser"));
  const profileText = document.getElementById("profileText");
  const profileCircle = document.getElementById("profileCircle");

  if (!profileText || !profileCircle) return;

  if (currentUser && currentUser.username) {
    profileText.textContent = currentUser.username;
    profileCircle.textContent = currentUser.username.charAt(0).toUpperCase();
  } else {
    profileText.textContent = "Login";
    profileCircle.textContent = "👤";
  }
}
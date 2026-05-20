const summaryItems = document.getElementById("summaryItems");
const summaryTotal = document.getElementById("summaryTotal");
const savedOrderNote = document.getElementById("savedOrderNote");

const cart = JSON.parse(localStorage.getItem("cart")) || [];
const orderNote = localStorage.getItem("orderNote") || "-";

function formatRupiah(number) {
  return "Rp" + number.toLocaleString("id-ID");
}

function loadSummary() {
  summaryItems.innerHTML = "";

  let total = 0;

  cart.forEach(item => {
    const subtotal = item.price * item.qty;
    total += subtotal;

    const li = document.createElement("li");
    li.innerHTML = `
      <span>${item.name} x ${item.qty}</span>
      <strong>${formatRupiah(subtotal)}</strong>
    `;
    summaryItems.appendChild(li);
  });

  summaryTotal.textContent = formatRupiah(total);
  savedOrderNote.textContent = orderNote;
}

function goBack() {
  window.location.href = "order.html";
}

function payNow() {
  const customerName = document.getElementById("customerName").value.trim();
  const paymentMethod = document.getElementById("paymentMethod").value;
  const paymentNote = document.getElementById("paymentNote").value.trim();

  if (cart.length === 0) {
    alert("Keranjang kosong.");
    return;
  }

  if (customerName === "") {
    alert("Nama lengkap harus diisi.");
    return;
  }

  if (paymentMethod === "") {
    alert("Pilih metode pembayaran.");
    return;
  }

  let total = 0;
  cart.forEach(item => {
    total += item.price * item.qty;
  });

  const paymentData = {
    id: "SB-" + Date.now(),
    name: customerName,
    method: paymentMethod,
    orderItems: cart,
    orderNote: orderNote,
    paymentNote: paymentNote || "-",
    total: total,
    status: "Lunas",
    date: new Date().toLocaleDateString("id-ID"),
    time: new Date().toLocaleTimeString("id-ID")
  };

  localStorage.setItem("paymentData", JSON.stringify(paymentData));

  window.location.href = "receipt.html";
}

loadSummary();
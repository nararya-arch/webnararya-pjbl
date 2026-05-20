const summaryItems = document.getElementById("summaryItems");
const summaryTotal = document.getElementById("summaryTotal");
const savedOrderNote = document.getElementById("savedOrderNote");

const cart = JSON.parse(localStorage.getItem("cart")) || [];
const orderNote = localStorage.getItem("orderNote") || "-";

/* ===============================
   FORMAT RUPIAH
================================= */
function formatRupiah(number) {
  return "Rp" + Number(number).toLocaleString("id-ID");
}

/* ===============================
   LOAD SUMMARY
================================= */
function loadSummary() {
  summaryItems.innerHTML = "";
  let total = 0;

  if (cart.length === 0) {
    summaryItems.innerHTML = "<li>Keranjang kosong</li>";
  }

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

/* ===============================
   BACK BUTTON
================================= */
function goBack() {
  window.location.href = "order.html";
}

/* ===============================
   SHOW PAYMENT INFO + WHATSAPP FIELD
================================= */
document.getElementById("paymentMethod").addEventListener("change", function () {
  const method = this.value.toLowerCase();

  const whatsappGroup = document.getElementById("whatsappGroup");
  const customerWhatsapp = document.getElementById("customerWhatsapp");
  const buktiGroup = document.getElementById("buktiGroup");
  const buktiInput = document.getElementById("buktiTransfer");

  if (method === "ovo" || method === "bank") {
    whatsappGroup.style.display = "block";
    buktiGroup.style.display = "block";
  } else {
    whatsappGroup.style.display = "none";
    buktiGroup.style.display = "none";

    if (buktiInput) buktiInput.value = "";
    if (customerWhatsapp) customerWhatsapp.value = "";
  }

  const oldBox = document.getElementById("paymentInfoBox");
  if (oldBox) oldBox.remove();

  let info = "";

  if (method === "ovo") {
    info = `
      Nomor OVO tujuan: <strong>0812-2526-3243</strong><br>
      Atas nama: <strong>Senja Bakehouse</strong><br><br>
      Upload screenshot bukti transfer di atas, lalu klik <strong>Pay Now</strong>.
      Status pembayaran akan menjadi <strong>Payment Successful</strong>
      setelah admin melakukan ACC.
    `;
  } else if (method === "bank") {
    info = `
      Bank BCA<br>
      Nomor Rekening: <strong>081225263243</strong><br>
      Atas nama: <strong>Senja Bakehouse</strong><br><br>
      Upload screenshot bukti transfer di atas, lalu klik <strong>Pay Now</strong>.
      Status pembayaran akan menjadi <strong>Payment Successful</strong>
      setelah admin melakukan ACC.
    `;
  } else if (method === "cash") {
    info = `
      Pembayaran dilakukan secara tunai.<br>
      Status pembayaran tetap <strong>Pending</strong> sampai admin mengonfirmasi pembayaran cash.
    `;
  }

  if (info !== "") {
    const box = document.createElement("div");
    box.id = "paymentInfoBox";
    box.className = "payment-info-box";
    box.innerHTML = `<strong>Informasi Pembayaran</strong><br>${info}`;
    document.getElementById("paymentMethod").parentElement.appendChild(box);
  }
});

/* ===============================
   PAY NOW
================================= */
async function payNow() {
  const customerName = document.getElementById("customerName").value.trim();
  const paymentMethod = document.getElementById("paymentMethod").value.toLowerCase();
  const paymentNote = document.getElementById("paymentNote").value.trim();

  const whatsappInput = document.getElementById("customerWhatsapp");
  const customerWhatsapp = whatsappInput ? whatsappInput.value.trim() : "";

  const buktiInput = document.getElementById("buktiTransfer");
  const buktiFile = buktiInput ? buktiInput.files[0] : null;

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

  if ((paymentMethod === "ovo" || paymentMethod === "bank") && customerWhatsapp === "") {
    alert("Nomor WhatsApp wajib diisi untuk pembayaran OVO atau Bank Transfer.");
    return;
  }

  if ((paymentMethod === "ovo" || paymentMethod === "bank") && !buktiFile) {
    alert("Bukti transfer wajib diupload untuk pembayaran OVO atau Bank Transfer.");
    return;
  }

  let total = 0;
  cart.forEach(item => {
    total += item.price * item.qty;
  });

  const formData = new FormData();
  formData.append("name", customerName);
  formData.append("customer_whatsapp", customerWhatsapp || "-");
  formData.append("payment_method", paymentMethod);
  formData.append("paymentNote", paymentNote || "-");
  formData.append("orderNote", orderNote);
  formData.append("total", total);
  formData.append("orderItems", JSON.stringify(cart));

  if (buktiFile) {
    formData.append("bukti_transfer", buktiFile);
  }

  try {
    const response = await fetch("save_order.php", {
      method: "POST",
      body: formData
    });

    const result = await response.json();

    if (result.success) {
      const now = new Date();

      let displayMethod = "Cash";

      if (paymentMethod === "ovo") {
        displayMethod = "OVO";
      } else if (paymentMethod === "bank") {
        displayMethod = "Bank Transfer";
      }

      const paymentData = {
        db_order_id: result.order_id,
        id: "SB-" + result.order_id,
        name: customerName,
        method: displayMethod,
        payment_method: paymentMethod,
        customer_whatsapp: customerWhatsapp || "-",
        orderItems: cart,
        orderNote: orderNote,
        paymentNote: paymentNote || "-",
        total: total,
        payment_status: "pending",
        status: "Menunggu Konfirmasi Admin",
        date: now.toLocaleDateString("id-ID"),
        time: now.toLocaleTimeString("id-ID")
      };

      localStorage.setItem("paymentData", JSON.stringify(paymentData));
      localStorage.removeItem("cart");
      localStorage.removeItem("orderNote");

      window.location.href = "proses-pembayaran.html";
    } else {
      alert(result.message || "Gagal menyimpan pesanan.");
    }
  } catch (error) {
    alert("Terjadi kesalahan saat mengirim pesanan.");
    console.error(error);
  }
}

/* ===============================
   INIT
================================= */
loadSummary();
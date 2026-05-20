function getEl(id) {
  return document.getElementById(id);
}

const paymentData = JSON.parse(localStorage.getItem("paymentData"));

function formatRupiah(number) {
  return "Rp" + Number(number).toLocaleString("id-ID");
}

function setPendingStatus() {
  if (getEl("receiptIcon")) getEl("receiptIcon").textContent = "⌛";
  if (getEl("receiptTitle")) getEl("receiptTitle").textContent = "Menunggu Konfirmasi Admin";
  if (getEl("receiptMessage")) getEl("receiptMessage").textContent = "Pesanan berhasil dibuat. Pembayaran akan sukses setelah admin melakukan ACC.";
  if (getEl("receiptStatus")) { getEl("receiptStatus").textContent = "Menunggu Konfirmasi Admin"; getEl("receiptStatus").className = "pending"; }
}

function setSuccessStatus() {
  if (getEl("receiptIcon")) getEl("receiptIcon").textContent = "✓";
  if (getEl("receiptTitle")) getEl("receiptTitle").textContent = "Payment Successful";
  if (getEl("receiptMessage")) getEl("receiptMessage").textContent = "Thank you for ordering at Senja Bakehouse 💕";
  if (getEl("receiptStatus")) { getEl("receiptStatus").textContent = "Payment Successful"; getEl("receiptStatus").className = "paid"; }
}

function setRejectedStatus() {
  if (getEl("receiptIcon")) getEl("receiptIcon").textContent = "✕";
  if (getEl("receiptTitle")) getEl("receiptTitle").textContent = "Payment Rejected";
  if (getEl("receiptMessage")) getEl("receiptMessage").textContent = "Pembayaran ditolak. Silakan hubungi admin Senja Bakehouse.";
  if (getEl("receiptStatus")) { getEl("receiptStatus").textContent = "Payment Rejected"; getEl("receiptStatus").className = "rejected"; }
}

function loadReceipt() {
  if (!paymentData) {
    alert("Data pembayaran tidak ditemukan.");
    window.location.href = "payment.html";
    return;
  }

  // WhatsApp row
  const whatsappRow = getEl("whatsappReceiptRow");
  const waBtn = getEl("waProofBtn");
  if (paymentData.payment_method === "ovo") {
    if (whatsappRow) whatsappRow.style.display = "flex";
    if (getEl("receiptWhatsapp")) getEl("receiptWhatsapp").textContent = paymentData.customer_whatsapp || "-";
    if (waBtn) waBtn.style.display = "block";
  } else {
    if (whatsappRow) whatsappRow.style.display = "none";
    if (waBtn) waBtn.style.display = "none";
  }

  // Isi data
  if (getEl("receiptId")) getEl("receiptId").textContent = paymentData.db_order_id ? "SB-" + paymentData.db_order_id : (paymentData.id || "-");
  if (getEl("receiptName")) getEl("receiptName").textContent = paymentData.name || "-";
  if (getEl("receiptMethod")) getEl("receiptMethod").textContent = paymentData.method || "-";
  if (getEl("receiptDate")) getEl("receiptDate").textContent = paymentData.date || "-";
  if (getEl("receiptTime")) getEl("receiptTime").textContent = paymentData.time || "-";
  if (getEl("receiptOrderNote")) getEl("receiptOrderNote").textContent = paymentData.orderNote || "-";
  if (getEl("receiptPaymentNote")) getEl("receiptPaymentNote").textContent = paymentData.paymentNote || "-";
  if (getEl("receiptTotal")) getEl("receiptTotal").textContent = formatRupiah(paymentData.total);

  // Items
  const receiptItems = getEl("receiptItems");
  if (receiptItems && paymentData.orderItems) {
    receiptItems.innerHTML = "";
    paymentData.orderItems.forEach(item => {
      const li = document.createElement("li");
      li.innerHTML = `
        <span>${item.name} x ${item.qty}</span>
        <strong>${formatRupiah(item.price * item.qty)}</strong>
      `;
      receiptItems.appendChild(li);
    });
  }

  // Status
  if (paymentData.payment_status === "success") {
    setSuccessStatus();
  } else if (paymentData.payment_status === "rejected") {
    setRejectedStatus();
  } else {
    setPendingStatus();
  }

  checkPaymentStatus();
}

async function checkPaymentStatus() {
  if (!paymentData || !paymentData.db_order_id) return;

  try {
    const response = await fetch("check_payment_status.php?order_id=" + paymentData.db_order_id);
    const result = await response.json();

    if (result.success) {
      paymentData.payment_status = result.payment_status;
      if (result.payment_status === "success") {
        paymentData.status = "Payment Successful";
        setSuccessStatus();
      } else if (result.payment_status === "rejected") {
        paymentData.status = "Payment Rejected";
        setRejectedStatus();
      } else {
        paymentData.status = "Menunggu Konfirmasi Admin";
        setPendingStatus();
      }
      localStorage.setItem("paymentData", JSON.stringify(paymentData));
    }
  } catch (error) {
    console.error("Gagal cek status pembayaran:", error);
  }
}

function printReceipt() {
  window.print();
}

function goHome() {
  window.location.href = "index.html";
}

function sendProofWhatsapp() {
  const adminWhatsapp = "6281234567890";
  const orderId = paymentData.db_order_id ? "SB-" + paymentData.db_order_id : paymentData.id;
  const message = `
Halo Admin Senja Bakehouse, saya ingin mengirim bukti transfer OVO.

Order ID: ${orderId}
Nama: ${paymentData.name}
Nomor WhatsApp: ${paymentData.customer_whatsapp || "-"}
Total: ${formatRupiah(paymentData.total)}

Saya akan kirim screenshot bukti transfer setelah pesan ini.
  `;
  window.open(`https://wa.me/${adminWhatsapp}?text=${encodeURIComponent(message)}`, "_blank");
}

loadReceipt();

setInterval(checkPaymentStatus, 5000);
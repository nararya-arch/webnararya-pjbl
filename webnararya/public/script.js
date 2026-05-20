document.addEventListener("DOMContentLoaded", function () {

  /* =========================
     SOUND
  ========================= */
  const clickSound = document.getElementById("clickSound");
  function playClick() {
    if (!clickSound) return;
    clickSound.currentTime = 0;
    clickSound.play().catch(() => {});
  }

  document.addEventListener("click", function (e) {
    if (
      e.target.tagName === "BUTTON" ||
      e.target.classList.contains("btn") ||
      e.target.classList.contains("order-btn") ||
      e.target.closest(".contact-btn") ||
      e.target.closest(".profile-box")
    ) {
      playClick();
    }
  });

  /* =========================
     PROFILE LOGIN STATUS
  ========================= */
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

  function handleProfileClick() {
    const currentUser = JSON.parse(localStorage.getItem("currentUser"));
    if (currentUser && currentUser.username) {
      // Sudah login — tampilkan popup logout
      document.getElementById("profilePopup").style.display = "flex";
    } else {
      // Belum login — ke halaman login
      window.location.href = "login.html";
    }
  }

  window.handleProfileClick = handleProfileClick;

  window.closePopup = function () {
    document.getElementById("profilePopup").style.display = "none";
  };

  window.logoutUser = function () {
    localStorage.removeItem("currentUser");
    window.closePopup();
    alert("Berhasil logout!");
    location.reload();
  };

  loadProfileStatus();

  /* =========================
     ORDER BUTTON — CEK LOGIN
  ========================= */
  window.goToOrder = function (event) {
    event.preventDefault();
    const currentUser = JSON.parse(localStorage.getItem("currentUser"));
    const transition = document.getElementById("pageTransition");

    if (transition) transition.classList.add("show");

    setTimeout(() => {
      if (currentUser && currentUser.username) {
        window.location.href = "order.html";
      } else {
        window.location.href = "login.html";
      }
    }, 450);
  };

  /* =========================
     HAMBURGER TOGGLE MENU
  ========================= */
  const hamburger = document.getElementById("hamburger");
  const navMenu = document.getElementById("nav-links");

  if (hamburger && navMenu) {
    hamburger.addEventListener("click", () => {
      navMenu.classList.toggle("show");
    });
  }

  /* =========================
     SCROLL TO TOP
  ========================= */
  const scrollBtn = document.getElementById("scrollTopBtn");

  window.scrollToTop = function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
  };

  window.addEventListener("scroll", function () {
    if (!scrollBtn) return;
    scrollBtn.style.display = window.scrollY > 300 ? "block" : "none";
  });

  /* =========================
     NAVBAR ACTIVE SAAT SCROLL
  ========================= */
  const sections = document.querySelectorAll("section");
  const navLinks = document.querySelectorAll("nav ul li a");

  window.addEventListener("scroll", () => {
    let current = "";
    sections.forEach((section) => {
      const sectionTop = section.offsetTop - 150;
      if (window.scrollY >= sectionTop) current = section.getAttribute("id");
    });

    navLinks.forEach((link) => {
      link.classList.remove("active");
      if (link.getAttribute("href") === "#" + current) link.classList.add("active");
    });
  });

  /* =========================
     REVEAL ON SCROLL
  ========================= */
  function revealOnScroll() {
    const reveals = document.querySelectorAll(".reveal, .reveal-right");
    const windowHeight = window.innerHeight;
    reveals.forEach((el) => {
      const elementTop = el.getBoundingClientRect().top;
      if (elementTop < windowHeight - 120) el.classList.add("active");
    });
  }
  window.addEventListener("scroll", revealOnScroll);

});

document.addEventListener("DOMContentLoaded", function () {
  const currentUser = JSON.parse(localStorage.getItem("currentUser"));
  const adminBtn = document.getElementById("adminBtnWrap");

  if (currentUser && currentUser.role === "admin") {
    if (adminBtn) adminBtn.style.display = "block";
  }
});
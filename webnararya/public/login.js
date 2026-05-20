document.addEventListener("DOMContentLoaded", function () {

    const signUpButton = document.getElementById("signUp");
    const signInButton = document.getElementById("signIn");
    const signUpOverlay = document.getElementById("signUpOverlay");
    const signInOverlay = document.getElementById("signInOverlay");
    const container = document.getElementById("container");

    const loginForm = document.getElementById("loginForm");
    const signupForm = document.getElementById("signupForm");

    /* ===============================
       PANEL ANIMATION
    =============================== */

    signUpButton.addEventListener("click", function () {
        container.classList.add("right-panel-active");
    });

    signInButton.addEventListener("click", function () {
        container.classList.remove("right-panel-active");
    });

    signUpOverlay.addEventListener("click", function () {
        container.classList.add("right-panel-active");
    });

    signInOverlay.addEventListener("click", function () {
        container.classList.remove("right-panel-active");
    });

    /* ===============================
       LOGIN FORM
    =============================== */

    document.getElementById("loginBtn").addEventListener("click", function () {

        const username = document.getElementById("loginUsername").value.trim();
        const password = document.getElementById("loginPassword").value.trim();

        if (username === "" || password === "") {
            alert("Username dan password wajib diisi!");
            return;
        }

        fetch("login.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "username=" + encodeURIComponent(username) +
                  "&password=" + encodeURIComponent(password)
        })
        .then(response => response.json())
        .then(data => {

            if (data.status === "success") {

                localStorage.setItem("currentUser", JSON.stringify({
    username: data.username,
    role: data.role || 'user'
}));

                alert("Login berhasil!");
                window.location.href = data.redirect || "order.html";

            } else {
                alert(data.message);
            }

        })
        .catch(error => {
            console.error(error);
            alert("Terjadi kesalahan saat login.");
        });
    });

    /* ===============================
       SIGN UP FORM
    =============================== */

    signupForm.addEventListener("submit", function (e) {
        e.preventDefault();

        const username = document.getElementById("signupUsername").value.trim();
        const email = document.getElementById("signupEmail").value.trim();
        const password = document.getElementById("signupPassword").value.trim();

        if (username === "" || email === "" || password === "") {
            alert("Semua field wajib diisi!");
            return;
        }

        fetch("signup.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "username=" + encodeURIComponent(username) +
                  "&email=" + encodeURIComponent(email) +
                  "&password=" + encodeURIComponent(password)
        })
        .then(response => response.json())
        .then(data => {

            if (data.status === "success") {

                alert("Akun berhasil dibuat!");
                signupForm.reset();
                container.classList.remove("right-panel-active");

            } else {
                alert(data.message);
            }

        })
        .catch(error => {
            console.error(error);
            alert("Terjadi kesalahan saat daftar akun.");
        });
    });

});


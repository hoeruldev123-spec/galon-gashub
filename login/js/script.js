// Login
const loginForm = document.getElementById("loginForm");
if (loginForm) {
  loginForm.addEventListener("submit", function (event) {
    event.preventDefault(); // Mencegah form untuk submit

    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();

    // Validasi untuk username dan password
    if (
      (username === "admin" && password === "password") ||
      (username === "maria" && password === "undira")
    ) {
      // Tampilkan loading
      const loadingSpinner = document.createElement("div");
      loadingSpinner.classList.add("loading-spinner");
      document.body.appendChild(loadingSpinner);

      // Simpan nama pengguna di localStorage
      localStorage.setItem("loggedInUser", username);

      // Redirect ke halaman index.html setelah 3 detik
      setTimeout(() => {
        window.location.href = "../dashboard.html";
      }, 1000); // 3000 ms = 3 detik
    } else {
      alert("Username atau password salah.");
    }
  });
}

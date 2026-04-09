// File: assets/js/main.js

// Fungsi untuk menutup Alert
function closeAlert() {
  const alertBox = document.getElementById("alertBox");
  const overlay = document.getElementById("alertOverlay");

  if (alertBox && overlay) {
    alertBox.classList.remove("show");
    setTimeout(() => {
      overlay.style.display = "none";
      // Bersihkan parameter dari URL agar lebih rapi
      window.history.replaceState({}, document.title, window.location.pathname);
    }, 300);
  }
}

// Fungsi untuk memunculkan Alert secara dinamis
function showAlert(type, title, message) {
  const overlay = document.getElementById("alertOverlay");
  const alertBox = document.getElementById("alertBox");
  const alertIcon = document.querySelector(".custom-alert-icon");

  document.getElementById("alertTitle").innerText = title;
  document.getElementById("alertMessage").innerText = message;

  // Sesuaikan icon berdasarkan tipe (error/warning/success)
  if (type === "warning") {
    alertIcon.innerText = "⚠️"; // Warning
  } else if (type === "success") {
    alertIcon.innerText = "✅"; // Success
  } else {
    alertIcon.innerText = "❌"; // Error
  }

  overlay.style.display = "flex";
  setTimeout(() => {
    alertBox.classList.add("show");
  }, 10);
}

// ... (fungsi showAlert dan closeAlert sebelumnya) ...

// FUNGSI UNTUK MENAMPILKAN CUSTOM CONFIRM BOX
function showConfirm(url_tujuan, pesan) {
  // 1. Ubah teks pesan
  document.getElementById("confirmMessage").innerText = pesan;

  // 2. Ubah href tombol Hapus menuju URL controller yang sesuai
  document.getElementById("confirmActionBtn").href = url_tujuan;

  // 3. Tampilkan kotak dengan animasi
  const overlay = document.getElementById("confirmOverlay");
  const box = document.getElementById("confirmBox");

  overlay.style.display = "flex";
  setTimeout(() => {
    box.classList.add("show");
  }, 10);
}

// FUNGSI UNTUK MENUTUP CUSTOM CONFIRM BOX
function closeConfirm() {
  const box = document.getElementById("confirmBox");
  const overlay = document.getElementById("confirmOverlay");

  box.classList.remove("show");
  setTimeout(() => {
    overlay.style.display = "none";
  }, 300);
}

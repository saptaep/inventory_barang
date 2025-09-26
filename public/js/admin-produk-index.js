// // =======================
// // File: admin-produk-index.js
// // Khusus untuk halaman INDEX PRODUK (Mobile Fixed)
// // =======================
// console.log("admin-produk-index.js loaded");

// // Ensure DOM is ready before executing functions
// document.addEventListener("DOMContentLoaded", function () {
//     console.log("DOM ready - initializing mobile fixes");

//     // Apply mobile-specific fixes
//     if (isMobileDevice()) {
//         applyMobileFixes();
//     }
// });

// // Check if device is mobile
// function isMobileDevice() {
//     return (
//         /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(
//             navigator.userAgent
//         ) ||
//         "ontouchstart" in window ||
//         navigator.maxTouchPoints > 0
//     );
// }

// // Apply mobile-specific fixes
// function applyMobileFixes() {
//     console.log("Applying mobile fixes");

//     // Fix touch action for all interactive elements
//     const interactiveElements = document.querySelectorAll(
//         "button, [onclick], a"
//     );
//     interactiveElements.forEach((element) => {
//         element.style.touchAction = "manipulation";
//         element.style.webkitTapHighlightColor = "rgba(0,0,0,0.1)";
//     });

//     // Prevent double-tap zoom on buttons
//     const buttons = document.querySelectorAll("button");
//     buttons.forEach((button) => {
//         button.addEventListener(
//             "touchend",
//             function (e) {
//                 e.preventDefault();
//                 // Trigger click event manually for better mobile compatibility
//                 setTimeout(() => {
//                     button.click();
//                 }, 10);
//             },
//             { passive: false }
//         );
//     });
// }

// // Modal Tambah/Edit Produk (unchanged to preserve functionality)
// function openModal(mode, produk = null) {
//     const modal = document.getElementById("modalProduk");
//     const form = document.getElementById("formProduk");
//     const modalTitle = document.getElementById("modalTitle");
//     const methodField = document.getElementById("methodField");
//     const container = document.getElementById("hargaKategoriContainer");
//     const namaInput = document.getElementById("nama");
//     const idInput = document.getElementById("produkId");
//     const statusInput = document.getElementById("status");

//     // Reset form sebelum dipakai
//     form.reset();
//     container.innerHTML = "";

//     if (mode === "tambah") {
//         modalTitle.innerHTML =
//             '<i class="fas fa-plus mr-1 sm:mr-2"></i> Tambah Produk';
//         form.action = "/admin/produk";
//         methodField.value = "POST";
//         statusInput.value = "tersedia";
//     } else {
//         modalTitle.innerHTML =
//             '<i class="fas fa-edit mr-1 sm:mr-2"></i> Edit Produk';
//         form.action = "/admin/produk/" + produk.id;
//         methodField.value = "PUT";
//         namaInput.value = produk.nama;
//         idInput.value = produk.id;
//         statusInput.value = produk.status;

//         // isi harga kategori
//         produk.hargaKategori.forEach((row) => {
//             tambahHargaKategoriRow(row.harga, row.kategori);
//         });
//     }

//     modal.classList.remove("hidden");
//     document.body.classList.add("modal-open");
//     document.body.style.overflow = "hidden";

//     // fokus ke input nama
//     setTimeout(() => {
//         namaInput.focus();
//         const modalContent = document.getElementById("modalContent");
//         modalContent.style.animation = "modalSlideInMobile 0.25s ease-out";
//         modalContent.style.transform = "scale(1)";
//         modalContent.style.opacity = "1";
//     }, 100);
// }

// // Konfirmasi Hapus (enhanced for mobile)
// function confirmDelete(actionUrl) {
//     console.log("confirmDelete called:", actionUrl);

//     const form = document.getElementById("confirmForm");
//     const modal = document.getElementById("modalConfirm");

//     if (!form || !modal) {
//         console.error("Modal elements not found!");
//         return;
//     }

//     form.action = actionUrl;
//     modal.classList.remove("hidden");
//     document.body.classList.add("overflow-hidden");
//     document.body.style.overflow = "hidden";

//     // Prevent scrolling on mobile
//     if (isMobileDevice()) {
//         document.body.style.position = "fixed";
//         document.body.style.width = "100%";
//     }
// }

// function closeConfirm() {
//     console.log("closeConfirm called");

//     const modal = document.getElementById("modalConfirm");
//     if (modal) {
//         modal.classList.add("hidden");
//         document.body.classList.remove("overflow-hidden");
//         document.body.style.overflow = "auto";

//         // Reset mobile fixes
//         if (isMobileDevice()) {
//             document.body.style.position = "";
//             document.body.style.width = "";
//         }
//     }
// }

// // Tutup Modal Produk (unchanged)
// function hideModal() {
//     const modal = document.getElementById("modalProduk");
//     const modalContent = document.getElementById("modalContent");
//     document.body.classList.remove("modal-open");

//     modalContent.style.animation = "none";
//     modalContent.style.transform = "scale(0.98)";
//     modalContent.style.opacity = "0";

//     setTimeout(() => {
//         modal.classList.add("hidden");
//         document.body.style.overflow = "auto";
//     }, 250);
// }

// // Buka Modal Produk manual (unchanged)
// function showModal() {
//     const modal = document.getElementById("modalProduk");
//     const modalContent = document.getElementById("modalContent");

//     modal.classList.remove("hidden");
//     document.body.classList.add("modal-open");
//     document.body.style.overflow = "hidden";

//     setTimeout(() => {
//         modalContent.style.animation = "modalSlideInMobile 0.25s ease-out";
//         modalContent.style.transform = "scale(1)";
//         modalContent.style.opacity = "1";
//     }, 10);
// }

// // Import Produk (enhanced for mobile)
// function openImportModal() {
//     console.log("openImportModal called");

//     const modal = document.getElementById("modalImport");
//     if (!modal) {
//         console.error("Import modal not found!");
//         return;
//     }

//     modal.classList.remove("hidden");
//     document.body.classList.add("overflow-hidden");
//     document.body.style.overflow = "hidden";

//     // Mobile-specific fixes
//     if (isMobileDevice()) {
//         document.body.style.position = "fixed";
//         document.body.style.width = "100%";
//     }
// }

// function closeImportModal() {
//     console.log("closeImportModal called");

//     const modal = document.getElementById("modalImport");
//     if (modal) {
//         modal.classList.add("hidden");
//         document.body.classList.remove("overflow-hidden");
//         document.body.style.overflow = "auto";

//         // Reset mobile fixes
//         if (isMobileDevice()) {
//             document.body.style.position = "";
//             document.body.style.width = "";
//         }
//     }
// }

// // Reset Produk (enhanced for mobile)
// function openResetModal() {
//     console.log("openResetModal called");

//     const modal = document.getElementById("modalReset");
//     if (!modal) {
//         console.error("Reset modal not found!");
//         return;
//     }

//     modal.classList.remove("hidden");
//     document.body.classList.add("overflow-hidden");
//     document.body.style.overflow = "hidden";

//     // Mobile-specific fixes
//     if (isMobileDevice()) {
//         document.body.style.position = "fixed";
//         document.body.style.width = "100%";
//     }
// }

// function closeResetModal() {
//     console.log("closeResetModal called");

//     const modal = document.getElementById("modalReset");
//     if (modal) {
//         modal.classList.add("hidden");
//         document.body.classList.remove("overflow-hidden");
//         document.body.style.overflow = "auto";

//         // Reset mobile fixes
//         if (isMobileDevice()) {
//             document.body.style.position = "";
//             document.body.style.width = "";
//         }
//     }
// }

// // Helper function for tambahHargaKategoriRow (if needed)
// function tambahHargaKategoriRow(harga = "", kategori = "") {
//     // Implementation if this function is used elsewhere
//     console.log("tambahHargaKategoriRow called");
// }

// // Make functions globally accessible (crucial for onclick handlers)
// window.openModal = openModal;
// window.confirmDelete = confirmDelete;
// window.closeConfirm = closeConfirm;
// window.hideModal = hideModal;
// window.showModal = showModal;
// window.openImportModal = openImportModal;
// window.closeImportModal = closeImportModal;
// window.openResetModal = openResetModal;
// window.closeResetModal = closeResetModal;
// window.tambahHargaKategoriRow = tambahHargaKategoriRow;

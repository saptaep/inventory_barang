// =======================
// File: admin-produk-index.js
// Khusus untuk halaman INDEX PRODUK
// =======================
console.log("admin-produk-index.js loaded");

// Modal Tambah/Edit Produk
function openModal(mode, produk = null) {
    const modal = document.getElementById("modalProduk");
    const form = document.getElementById("formProduk");
    const modalTitle = document.getElementById("modalTitle");
    const methodField = document.getElementById("methodField");
    const container = document.getElementById("hargaKategoriContainer");
    const namaInput = document.getElementById("nama");
    const idInput = document.getElementById("produkId");
    const statusInput = document.getElementById("status");

    // Reset form sebelum dipakai
    form.reset();
    container.innerHTML = "";

    if (mode === "tambah") {
        modalTitle.innerHTML =
            '<i class="fas fa-plus mr-1 sm:mr-2"></i> Tambah Produk';
        form.action = "/admin/produk";
        methodField.value = "POST";
        statusInput.value = "tersedia";
    } else {
        modalTitle.innerHTML =
            '<i class="fas fa-edit mr-1 sm:mr-2"></i> Edit Produk';
        form.action = "/admin/produk/" + produk.id;
        methodField.value = "PUT";
        namaInput.value = produk.nama;
        idInput.value = produk.id;
        statusInput.value = produk.status;

        // isi harga kategori
        produk.hargaKategori.forEach((row) => {
            tambahHargaKategoriRow(row.harga, row.kategori);
        });
    }

    modal.classList.remove("hidden");
    document.body.classList.add("modal-open");
    document.body.style.overflow = "hidden";

    // fokus ke input nama
    setTimeout(() => {
        namaInput.focus();
        const modalContent = document.getElementById("modalContent");
        modalContent.style.animation = "modalSlideInMobile 0.25s ease-out";
        modalContent.style.transform = "scale(1)";
        modalContent.style.opacity = "1";
    }, 100);
}

// Konfirmasi Hapus
function confirmDelete(actionUrl) {
    const form = document.getElementById("confirmForm");
    form.action = actionUrl;
    document.getElementById("modalConfirm").classList.remove("hidden");
    document.body.classList.add("overflow-hidden");
}
function closeConfirm() {
    document.getElementById("modalConfirm").classList.add("hidden");
    document.body.classList.remove("overflow-hidden");
}

// Tutup Modal Produk
function hideModal() {
    const modal = document.getElementById("modalProduk");
    const modalContent = document.getElementById("modalContent");
    document.body.classList.remove("modal-open");

    modalContent.style.animation = "none";
    modalContent.style.transform = "scale(0.98)";
    modalContent.style.opacity = "0";

    setTimeout(() => {
        modal.classList.add("hidden");
        document.body.style.overflow = "auto";
    }, 250);
}

// Buka Modal Produk manual
function showModal() {
    const modal = document.getElementById("modalProduk");
    const modalContent = document.getElementById("modalContent");

    modal.classList.remove("hidden");
    document.body.classList.add("modal-open");
    document.body.style.overflow = "hidden";

    setTimeout(() => {
        modalContent.style.animation = "modalSlideInMobile 0.25s ease-out";
        modalContent.style.transform = "scale(1)";
        modalContent.style.opacity = "1";
    }, 10);
}

// Import Produk
function openImportModal() {
    document.getElementById("modalImport").classList.remove("hidden");
}
function closeImportModal() {
    document.getElementById("modalImport").classList.add("hidden");
}

// Reset Produk
function openResetModal() {
    document.getElementById("modalReset").classList.remove("hidden");
}
function closeResetModal() {
    document.getElementById("modalReset").classList.add("hidden");
}

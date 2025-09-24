// Script Modal
console.log('JavaScript file loaded successfully!');

function openModal(mode, produk = null) {
    console.log('openModal called with mode:', mode);

    const modal = document.getElementById('modalProduk');
    const form = document.getElementById('formProduk');
    const modalTitle = document.getElementById('modalTitle');
    const methodField = document.getElementById('methodField');
    const container = document.getElementById('hargaKategoriContainer');
    const namaInput = document.getElementById('nama');
    const idInput = document.getElementById('produkId');
    const statusInput = document.getElementById('status');

    console.log('Elements found:', {
        modal: !!modal,
        form: !!form,
        modalTitle: !!modalTitle,
        methodField: !!methodField,
        container: !!container,
        namaInput: !!namaInput,
        idInput: !!idInput,
        statusInput: !!statusInput
    });

    // Add modal-open class to body and prevent scroll
    document.body.classList.add('modal-open');
    document.body.style.overflow = 'hidden';

    form.reset();
    container.innerHTML = '';

    if (mode === 'tambah') {
        modalTitle.innerHTML = '<i class="fas fa-plus mr-1 sm:mr-2 text-sm sm:text-base"></i>Tambah Produk';
        form.action = '/admin/produk';
        methodField.value = 'POST';
        statusInput.value = 'tersedia';
    } else {
        modalTitle.innerHTML = '<i class="fas fa-edit mr-1 sm:mr-2 text-sm sm:text-base"></i>Edit Produk';
        form.action = '/admin/produk/' + produk.id;
        methodField.value = 'PUT';
        namaInput.value = produk.nama;
        idInput.value = produk.id;
        statusInput.value = produk.status;

        produk.hargaKategori.forEach(row => {
            tambahHargaKategoriRow(row.harga, row.kategori);
        });
    }

    modal.classList.remove('hidden');

    // Focus on first input with enhanced timing
    setTimeout(() => {
        namaInput.focus();
        // Trigger enhanced animation
        const modalContent = document.getElementById('modalContent');
        modalContent.style.animation = 'modalSlideInMobile 0.25s ease-out';
        modalContent.style.transform = 'scale(1)';
        modalContent.style.opacity = '1';
    }, 100);
}

function convertToInput(button) {
    const wrapper = button.parentElement;
    const select = wrapper.querySelector('select');
    const currentValue = select.value;

    const input = document.createElement('input');
    input.type = 'text';
    input.name = 'kategori_harga[]';
    input.className = 'p-2 border rounded w-full';
    input.value = currentValue;
    input.required = true;
    input.placeholder = "Tulis satuan baru";

    wrapper.replaceChild(input, select);
}

function confirmDelete(actionUrl) {
    const form = document.getElementById('confirmForm');
    form.action = actionUrl;
    document.getElementById('modalConfirm').classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeConfirm() {
    document.getElementById('modalConfirm').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function hideModal() {
    const modal = document.getElementById('modalProduk');
    const modalContent = document.getElementById('modalContent');

    // Remove modal-open class from body
    document.body.classList.remove('modal-open');

    // Animate out with enhanced animation
    modalContent.style.animation = 'none';
    modalContent.style.transform = 'scale(0.98)';
    modalContent.style.opacity = '0';

    setTimeout(() => {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto'; // Restore body scroll
    }, 250);
}

function showModal() {
    const modal = document.getElementById('modalProduk');
    const modalContent = document.getElementById('modalContent');

    modal.classList.remove('hidden');
    document.body.classList.add('modal-open');
    document.body.style.overflow = 'hidden';

    // Trigger animation after a brief delay
    setTimeout(() => {
        modalContent.style.animation = 'modalSlideInMobile 0.25s ease-out';
        modalContent.style.transform = 'scale(1)';
        modalContent.style.opacity = '1';
    }, 10);
}



function tambahHargaKategoriRow(harga = '', kategori = '') {
    const container = document.getElementById('hargaKategoriContainer');
    const row = document.createElement('div');
    row.className = 'harga-row-mobile bg-white border border-blue-200 rounded-md p-2 sm:p-3 shadow-sm hover:shadow-md transition-shadow duration-200';

    let formattedHarga = harga ? new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(harga) : '';

    row.innerHTML = `
        <div class="flex items-center justify-between mb-2 sm:mb-3">
            <label class="form-label-mobile text-green-700 font-medium text-xs sm:text-sm">
                <i class="fas fa-money-bill text-green-500 text-xs sm:text-sm"></i>Harga
            </label>
            <button type="button" class="mobile-touch-target text-red-500 hover:text-red-700 hover:bg-red-50 transition-colors duration-200 rounded-full p-1" onclick="hapusRow(this)" title="Hapus">
                <i class="fas fa-trash text-xs sm:text-sm"></i>
            </button>
        </div>
        <input type="text" name="harga_kategori[]" class="form-input-mobile mb-2 sm:mb-3 border-blue-200 focus:border-blue-400 focus:ring-blue-200 text-xs sm:text-sm" placeholder="Masukkan harga (Rp)" value="${formattedHarga}" oninput="formatRupiah(this)" required>

        <div>
            <label class="form-label-mobile mb-1 sm:mb-2 text-blue-700 font-medium text-xs sm:text-sm">
                <i class="fas fa-tag text-blue-500 text-xs sm:text-sm"></i>Satuan
            </label>
            <div class="flex gap-1 sm:gap-2">
                <select name="kategori_harga[]" class="form-input-mobile flex-1 kategoriSelect border-blue-200 focus:border-blue-400 focus:ring-blue-200 text-xs sm:text-sm" required>
                    <option value="" disabled ${kategori === '' ? 'selected' : ''}>📋 Pilih Satuan</option>
                    <option value="Bungkus" ${kategori === 'Bungkus' ? 'selected' : ''}>📦 Bungkus</option>
                    <option value="Batang" ${kategori === 'Batang' ? 'selected' : ''}>🪵 Batang</option>
                    <option value="Botol" ${kategori === 'Botol' ? 'selected' : ''}>🍶 Botol</option>
                    <option value="Slop" ${kategori === 'Slop' ? 'selected' : ''}>📚 Slop</option>
                    <option value="Rtg" ${kategori === 'Rtg' ? 'selected' : ''}>📦 Rtg</option>
                    <option value="Butir" ${kategori === 'Butir' ? 'selected' : ''}>⚪ Butir</option>
                    <option value="Dus" ${kategori === 'Dus' ? 'selected' : ''}>📦 Dus</option>
                    <option value="Kg" ${kategori === 'Kg' ? 'selected' : ''}>⚖️ Kg</option>
                </select>
                <button type="button" onclick="convertToInput(this)" class="mobile-touch-target bg-blue-50 text-blue-600 hover:bg-blue-100 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 rounded-md border border-blue-200 p-1" title="Edit Satuan">
                    <i class="fas fa-edit text-xs sm:text-sm"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(row);
}

function hapusRow(btn) {
    btn.closest('.harga-row').remove();
}

function formatRupiah(input) {
    let angka = input.value.replace(/[^,\d]/g, '');
    if (!angka) {
        input.value = '';
        return;
    }
    input.value = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(angka);
}

function capitalizeFirstLetter(input) {
    let val = input.value;
    if (val.length > 0) {
        input.value = val.charAt(0).toUpperCase() + val.slice(1);
    }
}

function openImportModal() {
    document.getElementById('modalImport').classList.remove('hidden');
}

function closeImportModal() {
    document.getElementById('modalImport').classList.add('hidden');
}

function openResetModal() {
    document.getElementById('modalReset').classList.remove('hidden');
}

function closeResetModal() {
    document.getElementById('modalReset').classList.add('hidden');
}

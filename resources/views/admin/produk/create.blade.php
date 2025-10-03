@extends('layouts.admin')

@section('content')
<div class="w-full max-w-7xl mx-auto bg-white rounded-xl shadow-xl p-4 sm:p-6 lg:p-8">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 text-white p-4 rounded-t-lg -mx-4 -mt-4 mb-6 sm:-mx-6 lg:-mx-8 sm:rounded-t-xl lg:rounded-t-2xl">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center shadow-md">
                    <i class="fas fa-box text-white text-lg"></i>
                </div>
                <div>
                    <h2 class="text-l font-bold leading-tight">Tambah Produk</h2>
                    <!-- <p class="text-blue-100 text-xs">Kelola data produk dengan mudah</p> -->
                </div>
            </div>
            <a href="{{ route('admin.produk.index') }}" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg transition font-semibold text-sm">
                <i class="fas fa-arrow-left mr-1 text-xs"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Form --}}
    <form method="POST" action="{{ route('admin.produk.store') }}">
        @csrf
        <div class="space-y-5">
            {{-- Barcode --}}
            <div class="form-group">
                <label for="barcode" class="block text-sm font-bold text-gray-800 mb-2">
                    <i class="fas fa-barcode mr-2 text-green-500"></i> Barcode
                </label>
                <div class="relative flex gap-2">
                    <input type="text" name="barcode" id="barcode"
                           class="flex-1 pl-10 pr-3 py-3 border-2 border-gray-200 rounded-lg
                                  focus:ring-4 focus:ring-green-500/20 focus:border-green-500
                                  transition-all duration-300 bg-gray-50 focus:bg-white shadow-sm"
                           placeholder="Masukkan atau scan barcode...">
                    <i class="fas fa-barcode absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <button type="button" id="scan-barcode-btn"
                            class="px-4 py-3 bg-green-500 hover:bg-green-600 text-white rounded-lg
                                   focus:ring-4 focus:ring-green-500/30 transition font-semibold shadow-sm">
                        <i class="fas fa-camera mr-1"></i> Scan
                    </button>
                </div>
            </div>

            {{-- Nama Produk --}}
            <div class="form-group">
                <label for="nama" class="block text-sm font-bold text-gray-800 mb-2">
                    <i class="fas fa-tag mr-2 text-blue-500"></i> Nama Produk
                </label>
                <div class="relative">
                    <input type="text" name="nama" id="nama"
                           class="w-full pl-10 pr-3 py-3 border-2 border-gray-200 rounded-lg
                                  focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500
                                  transition-all duration-300 bg-gray-50 focus:bg-white shadow-sm"
                           placeholder="Masukkan nama produk..." required>
                    <i class="fas fa-tag absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>

            {{-- Harga & Satuan --}}
            <div class="form-group">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-tags mr-2 text-green-500"></i> Daftar Harga & Satuan
                </label>

                {{-- Container Harga --}}
                    <div id="hargaKategoriContainer" 
                        class="space-y-3 max-h-72 overflow-y-auto border-2 border-blue-100 rounded-lg p-3 bg-gradient-to-br from-blue-50 to-indigo-50">
                        {{-- Row harga akan ditambahkan via JS --}}
                    </div>

                    {{-- Tombol Tambah --}}
                    <button type="button" id="tambah-harga-btn"
                            class="w-full mt-3 mb-3 bg-green-50 border-2 border-dashed border-green-300 
                            text-green-700 px-3 py-2 rounded-lg flex items-center justify-center
                            transition-colors duration-200 hover:bg-green-100 hover:border-green-400 
                            hover:text-green-800 focus:ring-2 focus:ring-green-500">
                        <i class="fas fa-plus"></i> Tambah Harga & Satuan
                    </button>

            {{-- Status Produk --}}
            <div class="form-group">
                <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-info-circle mr-2 text-purple-500"></i> Status Produk
                </label>
                <select name="status" id="status"
                        class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg 
                               focus:ring-2 focus:ring-purple-500 focus:border-transparent 
                               bg-white transition-all duration-200" required>
                    <option value="tersedia">✅ Tersedia</option>
                    <option value="tidak tersedia">❌ Tidak Tersedia</option>
                </select>
            </div>
        </div>

        {{-- Footer --}}
        <div class="flex flex-col sm:flex-row gap-3 mt-8">
            <a href="{{ route('admin.produk.index') }}"
               class="flex-1 sm:flex-none bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 
                      px-4 py-3 rounded-lg hover:from-gray-200 hover:to-gray-300 
                      focus:ring-4 focus:ring-gray-500/30 transition font-semibold text-sm 
                      shadow-md hover:shadow-lg flex items-center justify-center"
               style="min-height: 50px;">
                Batal
            </a>
            <button type="submit"
                    class="flex-1 sm:flex-none bg-gradient-to-r from-blue-600 to-purple-600 text-white 
                           px-4 py-3 rounded-lg hover:from-blue-700 hover:to-purple-700 
                           focus:ring-4 focus:ring-blue-500/30 transition font-semibold text-sm 
                           shadow-md hover:shadow-lg flex items-center justify-center"
                    style="min-height: 50px;">
                <i class="fas fa-save mr-2"></i> Simpan Produk
            </button>
        </div>
    </form>
</div>

{{-- Modal Scan Barcode --}}
<div id="scan-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Scan Barcode</h3>
            <button id="close-scan-modal" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="scanner-container" class="relative">
            <div id="interactive" class="viewport"></div>
            <div class="text-center mt-4">
                <p class="text-sm text-gray-600">Arahkan kamera ke barcode</p>
            </div>
        </div>
    </div>
</div>

{{-- Mobile CSS --}}
<style>
    button, .btn, [role="button"] {
        min-height: 44px !important;
        min-width: 44px !important;
        touch-action: manipulation !important;
        -webkit-user-select: none !important;
        user-select: none !important;
    }
    
    input, select, textarea {
        font-size: 16px !important;
    }
    
    button:active, .btn:active {
        transform: scale(0.95) !important;
        transition: transform 0.1s ease !important;
    }
    
    .harga-row {
    border: 1px solid #e2e8f0;
    background: white;
    border-radius: 12px;
    padding: 12px;
    display: grid;
    grid-template-columns: 1fr auto auto; /* desktop */
    gap: 10px;
    align-items: center;
    }

    /* Tablet */
    @media (max-width: 1024px) {
        .harga-row {
            grid-template-columns: 1fr auto;
        }
    }

    /* HP */
    @media (max-width: 640px) {
    /* Card form full screen */
    .card-produk {
        width: 100% !important;
        max-width: 100% !important;
        border-radius: 0 !important; /* biar rapih full edge */
        margin: 0 !important;
        padding: 12px !important;
        box-shadow: none !important; /* opsional, biar flat */
    }

    /* Header card jangan ada -mx biar ga overflow */
    .card-header {
        margin-left: 0 !important;
        margin-right: 0 !important;
        border-radius: 0 !important;
    }

    /* Input & select biar full */
    input, select, textarea {
        width: 100% !important;
        font-size: 16px !important; /* anti zoom di iOS */
    }

    /* Baris harga jadi 1 kolom */
    .harga-row {
        grid-template-columns: 1fr !important;
    }

    /* Wrapper kategori jadi vertikal */
    .kategori-wrapper {
        flex-direction: column !important;
        align-items: stretch !important;
        width: 100% !important;
    }

    /* Tombol dalam row biar full */
    .hapus-btn, .edit-btn {
        width: 100% !important;
    }

    /* Pastikan scroll jalan */
    html, body {
        height: 100% !important;
        overflow-x: hidden !important;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch !important;
    }
}
</style>
@endsection

@push('head')
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
@endpush

@push('scripts')
<script>
// === GLOBAL VARIABEL ===
let rowCounter = 0;

// Format Rupiah (input langsung)
function formatRupiah(input) {
    if (!input?.value) return;
    let angka = input.value.replace(/[^,\d]/g, "");
    input.value = angka ? "Rp " + angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".") : "";
}

// Format Rupiah (value langsung)
function formatRupiahValue(value) {
    if (!value) return "";
    let angka = value.toString().replace(/[^,\d]/g, "");
    return "Rp " + angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Capitalize first letter
function capitalizeFirstLetter(input) {
    if (!input?.value) return;
    input.value = input.value.charAt(0).toUpperCase() + input.value.slice(1);
}

// Tambah row harga
function tambahHargaKategoriRow(harga = "", kategori = "") {
    rowCounter++;
    const container = document.getElementById("hargaKategoriContainer");
    if (!container) return;

    const row = document.createElement("div");
    row.className = "harga-row";
    row.id = "harga-row-" + rowCounter;

    const formattedHarga = harga ? formatRupiahValue(harga) : "";

    row.innerHTML = `
    <input type="text" name="harga_kategori[]" 
           class="harga-input w-full px-3 py-2 border border-gray-300 rounded-lg text-sm sm:text-base" 
           placeholder="Masukkan harga (Rp)" value="${formattedHarga}">
    
    <div class="kategori-wrapper flex gap-2 items-center">
        <select name="kategori_harga[]" 
                class="kategori-select flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm sm:text-base" 
                required>
            <option value="" disabled ${kategori === "" ? "selected" : ""}>Pilih Satuan</option>
            ${["Bungkus","Batang","Botol","Slop","Rtg","Butir","Dus","Kg"].map(opt => 
                `<option value="${opt}" ${kategori === opt ? "selected" : ""}>${opt}</option>`
            ).join("")}
        </select>
        <button type="button" class="edit-btn flex items-center justify-center px-3 py-2 rounded-lg border border-blue-300 bg-blue-50 text-blue-600">
            <i class="fas fa-edit"></i>
        </button>
    </div>

    <button type="button" class="hapus-btn flex items-center justify-center px-3 py-2 rounded-lg border border-red-300 bg-red-50 text-red-600">
        <i class="fas fa-trash"></i>
    </button>
`;

    container.appendChild(row);
    setupRowEvents(row);
}

// Setup event untuk row baru
function setupRowEvents(row) {
    const hargaInput = row.querySelector('.harga-input');
    const hapusBtn = row.querySelector('.hapus-btn');
    const editBtn = row.querySelector('.edit-btn');

    if (hargaInput) {
        hargaInput.addEventListener('input', () => formatRupiah(hargaInput));
    }
    if (hapusBtn) {
        hapusBtn.addEventListener('click', () => row.remove());
    }
    if (editBtn) {
        editBtn.addEventListener('click', () => toggleEditKategori(editBtn));
    }
}

// Toggle edit kategori (select <-> input)
function toggleEditKategori(btn) {
    const wrapper = btn.closest('.kategori-wrapper');
    if (!wrapper) return;

    const select = wrapper.querySelector('.kategori-select');
    const input = wrapper.querySelector('.kategori-input');

    if (select && !input) {
        const newInput = document.createElement("input");
        newInput.type = "text";
        newInput.name = "kategori_harga[]";
        newInput.value = select.value;
        newInput.className = "kategori-input";
        newInput.required = true;
        wrapper.replaceChild(newInput, select);
        btn.innerHTML = '<i class="fas fa-save"></i>';
        newInput.focus();
    } else if (input && !select) {
        const newValue = input.value.trim();
        const newSelect = document.createElement("select");
        newSelect.name = "kategori_harga[]";
        newSelect.className = "kategori-select";
        newSelect.required = true;

        const options = ["", "Bungkus","Batang","Botol","Slop","Rtg","Butir","Dus","Kg"];
        options.forEach(opt => {
            const option = document.createElement("option");
            option.value = opt;
            option.textContent = opt || "Pilih Satuan";
            if (!opt) option.disabled = true;
            if (opt === newValue) option.selected = true;
            newSelect.appendChild(option);
        });

        if (newValue && !options.includes(newValue)) {
            const customOption = document.createElement("option");
            customOption.value = newValue;
            customOption.textContent = newValue;
            customOption.selected = true;
            newSelect.appendChild(customOption);
        }

        wrapper.replaceChild(newSelect, input);
        btn.innerHTML = '<i class="fas fa-edit"></i>';
    }
}

// Init saat halaman ready
function initializeApp() {
    const tambahBtn = document.getElementById('tambah-harga-btn');
    const namaInput = document.getElementById('nama');
    const form = document.querySelector('form');
    const container = document.getElementById("hargaKategoriContainer");

    if (tambahBtn) {
        tambahBtn.addEventListener('click', () => tambahHargaKategoriRow());
    }
    if (namaInput) {
        namaInput.addEventListener('input', () => capitalizeFirstLetter(namaInput));
    }
    if (form) {
        form.addEventListener('submit', e => {
            const hargaInputs = document.querySelectorAll('input[name="harga_kategori[]"]');
            hargaInputs.forEach(input => {
                if (input.value) input.value = input.value.replace(/[^0-9]/g, "");
            });
            if (hargaInputs.length === 0) {
                e.preventDefault();
                alert("Minimal tambahkan satu harga dan satuan!");
            }
        });
    }
    if (container && container.children.length === 0) {
        tambahHargaKategoriRow();
    }
}

// DOM Ready
document.addEventListener("DOMContentLoaded", initializeApp);
</script>
@endpush

@extends('layouts.admin')

@section('content')
<div class="w-full max-w-7xl mx-auto bg-white rounded-xl shadow-xl p-4 sm:p-6 lg:p-8">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-yellow-500 via-yellow-600 to-orange-600 text-white p-4 rounded-t-lg -mx-4 -mt-4 mb-6 sm:-mx-6 lg:-mx-8 sm:rounded-t-xl lg:rounded-t-2xl">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold">Edit Produk</h2>
            <a href="{{ route('admin.produk.index') }}" 
               class="bg-white/20 px-4 py-2 rounded-lg text-gray-800 hover:bg-white/30 transition">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Form --}}
    <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            {{-- Nama Produk --}}
            <div>
                <label class="block text-sm font-bold text-gray-800 mb-2">Nama Produk</label>
                <input type="text" name="nama" id="nama"
                       class="w-full px-3 py-2 border rounded-lg"
                       value="{{ old('nama', $produk->nama) }}" required>
            </div>

            {{-- Harga & Satuan --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Daftar Harga & Satuan
                </label>

                <div id="hargaKategoriContainer" 
                     class="space-y-3 max-h-72 overflow-y-auto border-2 border-blue-100 rounded-lg p-3 bg-gradient-to-br from-blue-50 to-indigo-50">
                    {{-- Row harga akan diisi via JS --}}
                </div>

                <button type="button" id="tambah-harga-btn"
                        class="w-full mt-3 bg-green-50 border-2 border-dashed border-green-300 
                               text-green-700 px-3 py-2 rounded-lg flex items-center justify-center
                               transition-colors duration-200 hover:bg-green-100 hover:border-green-400 
                               hover:text-green-800 focus:ring-2 focus:ring-green-500">
                    <i class="fas fa-plus mr-2"></i> Tambah Harga & Satuan
                </button>
            </div>

            {{-- Status Produk --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-3 py-2 border rounded-lg">
                    <option value="tersedia" {{ $produk->status=='tersedia'?'selected':'' }}>✅ Tersedia</option>
                    <option value="tidak tersedia" {{ $produk->status=='tidak tersedia'?'selected':'' }}>❌ Tidak Tersedia</option>
                </select>
            </div>
        </div>

        {{-- Footer --}}
        <div class="flex gap-3 mt-6">
            <a href="{{ route('admin.produk.index') }}" 
               class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-center">Batal</a>
            <button type="submit" 
                    class="flex-1 bg-yellow-500 text-white px-4 py-2 rounded-lg">Update</button>
        </div>
    </form>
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
        grid-template-columns: 1fr auto auto; /* Desktop */
        gap: 10px;
        align-items: center;
    }

    @media (max-width: 1024px) {
        .harga-row {
            grid-template-columns: 1fr auto;
        }
    }

    @media (max-width: 640px) {
        .harga-row {
            grid-template-columns: 1fr !important;
        }
        .kategori-wrapper {
            flex-direction: column !important;
            align-items: stretch !important;
            width: 100% !important;
        }
        .hapus-btn, .edit-btn {
            width: 100% !important;
        }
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
@endpush

@push('scripts')
<script>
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

// Toggle edit kategori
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
        newInput.className = "kategori-input w-full px-3 py-2 border border-gray-300 rounded-lg";
        newInput.required = true;
        wrapper.replaceChild(newInput, select);
        btn.innerHTML = '<i class="fas fa-save"></i>';
        newInput.focus();
    } else if (input && !select) {
        const newValue = input.value.trim();
        const newSelect = document.createElement("select");
        newSelect.name = "kategori_harga[]";
        newSelect.className = "kategori-select w-full px-3 py-2 border border-gray-300 rounded-lg";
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

// Init
document.addEventListener("DOMContentLoaded", () => {
    const tambahBtn = document.getElementById('tambah-harga-btn');
    const form = document.querySelector('form');

    if (tambahBtn) {
        tambahBtn.addEventListener('click', () => tambahHargaKategoriRow());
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

    // Inject data dari backend
    const hargaData = @json($produk->hargaKategori->map(fn($h) => [
        'harga' => $h->harga,
        'kategori' => $h->kategori,
    ]));

    if (hargaData.length > 0) {
        hargaData.forEach(item => tambahHargaKategoriRow(item.harga, item.kategori));
    } else {
        tambahHargaKategoriRow();
    }
});
</script>
@endpush

@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto p-3 sm:p-4 lg:p-6 bg-white shadow-lg rounded-xl">
    {{-- Header --}}
    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.produk.index') }}" class="inline-block">
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 hover:text-green-600 transition-colors duration-200">
                        Tabel Produk
                    </h1>
                </a>
                <p class="text-sm text-gray-600 mt-1">Kelola data produk dengan mudah</p>
            </div>
            <div class="text-sm text-gray-500">
                Total: <span class="font-semibold text-gray-700">{{ $produk->total() }}</span> produk
            </div>
        </div>
    </div>

    {{-- Filter dan Action Buttons --}}
    <div class="mb-6 space-y-4">
        {{-- Search and Filter Form --}}
        <form method="GET" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="sm:col-span-2 lg:col-span-2">
                    <input
                        type="text"
                        name="search"
                        placeholder="🔍 Cari nama produk..."
                        value="{{ request('search') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition-all duration-200"
                    >
                </div>
                <div>
                    <select name="status_filter" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm bg-white">
                        <option value="">📋 Semua Status</option>
                        <option value="tersedia" {{ request('status_filter') == 'tersedia' ? 'selected' : '' }}>✅ Tersedia</option>
                        <option value="tidak tersedia" {{ request('status_filter') == 'tidak tersedia' ? 'selected' : '' }}>❌ Tidak Tersedia</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-search mr-2"></i>Cari
                    </button>
                    <a href="{{ route('admin.produk.index') }}" class="px-3 py-3 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition-colors duration-200 text-sm">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>

        {{-- Action Buttons --}}
        <div class="flex flex-wrap gap-3">
            <button onclick="openModal('tambah')" class="flex-1 sm:flex-none bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 text-sm font-medium min-h-[44px] flex items-center justify-center">
                <i class="fas fa-plus mr-2"></i>
                <span class="hidden sm:inline">Tambah Produk</span>
                <span class="sm:hidden">Tambah</span>
            </button>
            <a href="{{ route('admin.produk.export') }}" class="flex-1 sm:flex-none bg-blue-500 text-white px-4 py-3 rounded-lg hover:bg-blue-600 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 text-sm font-medium min-h-[44px] flex items-center justify-center">
                <i class="fas fa-download mr-2"></i>
                <span class="hidden sm:inline">Download Excel</span>
                <span class="sm:hidden">Download</span>
            </a>
            <button onclick="openImportModal()" class="flex-1 sm:flex-none bg-purple-600 text-white px-4 py-3 rounded-lg hover:bg-purple-700 focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-all duration-200 text-sm font-medium min-h-[44px] flex items-center justify-center">
                <i class="fas fa-upload mr-2"></i>
                <span class="hidden sm:inline">Upload Excel</span>
                <span class="sm:hidden">Upload</span>
            </button>
            <button onclick="openResetModal()" class="flex-1 sm:flex-none bg-red-600 text-white px-4 py-3 rounded-lg hover:bg-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 text-sm font-medium min-h-[44px] flex items-center justify-center">
                <i class="fas fa-trash mr-2"></i>
                <span class="hidden sm:inline">Reset Produk</span>
                <span class="sm:hidden">Reset</span>
            </button>
        </div>
    </div>

    {{-- Flash Success --}}
    @if(session('success'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-transition.opacity.duration.500ms
            x-init="setTimeout(() => show = false, 4000)"
            class="mb-6 flex items-center justify-between p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 shadow-sm"
        >
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-3 text-green-500"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button
                type="button"
                @click="show = false"
                class="text-green-500 hover:text-green-700 font-bold p-1 rounded-full hover:bg-green-100 transition-colors duration-200"
            >
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    {{-- Responsive Table/Card Layout --}}
    {{-- Desktop Table View --}}
    <div class="hidden lg:block overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">#</th>
                    <th class="border-b border-gray-200 px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Produk</th>
                    <th class="border-b border-gray-200 px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Harga & Satuan</th>
                    <th class="border-b border-gray-200 px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="border-b border-gray-200 px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($produk as $index => $item)
                @php
                    $hargaKategoriArray = $item->hargaKategori->map(function ($h) {
                        return [
                            'kategori' => $h->kategori,
                            'harga' => $h->harga,
                        ];
                    })->values();

                    $produkJson = htmlspecialchars(json_encode([
                        "id" => $item->id,
                        "nama" => $item->nama,
                        "status" => $item->status,
                        "hargaKategori" => $hargaKategoriArray
                    ]), ENT_QUOTES, 'UTF-8');
                @endphp
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-semibold text-gray-900">{{ $item->nama }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="space-y-2">
                            @foreach ($item->hargaKategori as $harga)
                                <div class="flex items-center justify-between bg-gray-50 rounded-lg px-3 py-2">
                                    <span class="text-sm font-semibold text-gray-900">Rp {{ number_format($harga->harga, 0, ',', '.') }}</span>
                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full font-medium">{{ $harga->kategori }}</span>
                                </div>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @if($item->status === 'tersedia')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Tersedia
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-1"></i>Tidak Tersedia
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <div class="flex justify-center space-x-2">
                            <button
                                onclick='openModal("edit", {!! $produkJson !!})'
                                class="p-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition-all duration-200"
                                title="Edit Produk"
                            >
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="button"
                                    onclick="confirmDelete('{{ route('admin.produk.destroy', $item->id) }}')"
                                    class="p-2 bg-red-500 text-white rounded-lg hover:bg-red-600 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200"
                                    title="Hapus Produk"
                                >
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Mobile Card View --}}
    <div class="lg:hidden space-y-4">
        @foreach ($produk as $index => $item)
        @php
            $hargaKategoriArray = $item->hargaKategori->map(function ($h) {
                return [
                    'kategori' => $h->kategori,
                    'harga' => $h->harga,
                ];
            })->values();

            $produkJson = htmlspecialchars(json_encode([
                "id" => $item->id,
                "nama" => $item->nama,
                "status" => $item->status,
                "hargaKategori" => $hargaKategoriArray
            ]), ENT_QUOTES, 'UTF-8');
        @endphp
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 overflow-hidden">
            {{-- Card Header --}}
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-4 py-3 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm font-bold">
                            {{ $index + 1 }}
                        </div>
                        <h3 class="font-semibold text-gray-900 text-lg">{{ $item->nama }}</h3>
                    </div>
                    @if($item->status === 'tersedia')
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Tersedia
                        </span>
                    @else
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <i class="fas fa-times-circle mr-1"></i>Tidak Tersedia
                        </span>
                    @endif
                </div>
            </div>

            {{-- Card Body --}}
            <div class="px-4 py-4 space-y-4">
                {{-- Price Information --}}
                <div>
                    <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                        <i class="fas fa-tags mr-2 text-blue-500"></i>
                        Daftar Harga
                    </h4>
                    <div class="space-y-2">
                        @foreach ($item->hargaKategori as $harga)
                            <div class="flex items-center justify-between bg-gray-50 rounded-lg px-3 py-2">
                                <span class="text-lg font-bold text-gray-900">Rp {{ number_format($harga->harga, 0, ',', '.') }}</span>
                                <span class="text-sm bg-blue-100 text-blue-800 px-2 py-1 rounded-full font-medium">{{ $harga->kategori }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex space-x-2 pt-2">
                    <button
                        onclick='openModal("edit", {!! $produkJson !!})'
                        class="flex-1 bg-yellow-500 text-white px-4 py-3 rounded-lg hover:bg-yellow-600 focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition-all duration-200 font-medium min-h-[44px] flex items-center justify-center"
                    >
                        <i class="fas fa-edit mr-2"></i>Edit
                    </button>
                    <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button
                            type="button"
                            onclick="confirmDelete('{{ route('admin.produk.destroy', $item->id) }}')"
                            class="w-full bg-red-500 text-white px-4 py-3 rounded-lg hover:bg-red-600 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 font-medium min-h-[44px] flex items-center justify-center"
                        >
                            <i class="fas fa-trash mr-2"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="text-sm text-gray-600">
                Menampilkan <span class="font-semibold">{{ $produk->firstItem() }}</span> -
                <span class="font-semibold">{{ $produk->lastItem() }}</span> dari
                <span class="font-semibold">{{ $produk->total() }}</span> produk
            </div>
            <div class="flex justify-center">
                {{ $produk->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>

{{-- Modal Form Produk --}}
<div id="modalProduk" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        {{-- Modal Header --}}
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-6 rounded-t-xl">
            <div class="flex items-center justify-between">
                <h2 id="modalTitle" class="text-xl font-bold flex items-center">
                    <i class="fas fa-box mr-3"></i>
                    <span>Tambah Produk</span>
                </h2>
                <button type="button" onclick="hideModal()" class="text-white hover:text-gray-200 transition-colors duration-200 p-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        {{-- Modal Body --}}
        <div class="p-6">
            <form id="formProduk" method="POST" action="{{ route('admin.produk.store') }}">
                @csrf
                <input type="hidden" name="_method" id="methodField">
                <input type="hidden" name="id" id="produkId">

                <div class="space-y-6">
                    {{-- Nama Produk --}}
                    <div>
                        <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-tag mr-2 text-blue-500"></i>Nama Produk
                        </label>
                        <input
                            type="text"
                            name="nama"
                            id="nama"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                            placeholder="Masukkan nama produk..."
                            required
                            oninput="capitalizeFirstLetter(this)"
                        >
                    </div>

                    {{-- Harga Kategori Container --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-tags mr-2 text-green-500"></i>Daftar Harga & Satuan
                        </label>
                        <div id="hargaKategoriContainer" class="space-y-4"></div>

                        <button
                            type="button"
                            onclick="tambahHargaKategoriRow()"
                            class="w-full mt-3 bg-green-50 border-2 border-dashed border-green-300 text-green-700 px-4 py-3 rounded-lg hover:bg-green-100 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 flex items-center justify-center"
                        >
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Harga & Satuan
                        </button>
                    </div>

                    {{-- Status Produk --}}
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-info-circle mr-2 text-purple-500"></i>Status Produk
                        </label>
                        <select
                            name="status"
                            id="status"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent bg-white transition-all duration-200"
                            required
                        >
                            <option value="tersedia">✅ Tersedia</option>
                            <option value="tidak tersedia">❌ Tidak Tersedia</option>
                        </select>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="flex flex-col-reverse sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">
                    <button
                        type="button"
                        onclick="hideModal()"
                        class="flex-1 sm:flex-none bg-gray-100 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-200 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 font-medium"
                    >
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button
                        type="submit"
                        class="flex-1 sm:flex-none bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 font-medium"
                    >
                        <i class="fas fa-save mr-2"></i>Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script Modal --}}
<script>
    function openModal(mode, produk = null) {
        const modal = document.getElementById('modalProduk');
        const form = document.getElementById('formProduk');
        const modalTitle = document.getElementById('modalTitle');
        const methodField = document.getElementById('methodField');
        const container = document.getElementById('hargaKategoriContainer');
        const namaInput = document.getElementById('nama');
        const idInput = document.getElementById('produkId');
        const statusInput = document.getElementById('status');

        // Prevent body scroll when modal is open
        document.body.style.overflow = 'hidden';

        form.reset();
        container.innerHTML = '';

        if (mode === 'tambah') {
            modalTitle.innerHTML = '<i class="fas fa-plus mr-3"></i>Tambah Produk';
            form.action = "{{ route('admin.produk.store') }}";
            methodField.value = 'POST';
            statusInput.value = 'tersedia';
        } else {
            modalTitle.innerHTML = '<i class="fas fa-edit mr-3"></i>Edit Produk';
            form.action = `/admin/produk/${produk.id}`;
            methodField.value = 'PUT';
            namaInput.value = produk.nama;
            idInput.value = produk.id;
            statusInput.value = produk.status;

            produk.hargaKategori.forEach(row => {
                tambahHargaKategoriRow(row.harga, row.kategori);
            });
        }

        modal.classList.remove('hidden');

        // Focus on first input
        setTimeout(() => namaInput.focus(), 100);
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
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto'; // Restore body scroll
    }

    function tambahHargaKategoriRow(harga = '', kategori = '') {
        const container = document.getElementById('hargaKategoriContainer');
        const row = document.createElement('div');
        row.className = 'bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-3 harga-row';

        let formattedHarga = harga ? new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(harga) : '';

        row.innerHTML = `
            <div class="flex items-center justify-between">
                <label class="block text-sm font-medium text-gray-700">
                    <i class="fas fa-money-bill mr-2 text-green-500"></i>Harga
                </label>
                <button type="button" class="text-red-500 hover:text-red-700 p-1 rounded-full hover:bg-red-50 transition-colors duration-200" onclick="hapusRow(this)" title="Hapus">
                    <i class="fas fa-trash text-sm"></i>
                </button>
            </div>
            <input type="text" name="harga_kategori[]" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Masukkan harga (Rp)" value="${formattedHarga}" oninput="formatRupiah(this)" required>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-tag mr-2 text-blue-500"></i>Satuan
                </label>
                <div class="flex gap-2">
                    <select name="kategori_harga[]" class="kategoriSelect flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white transition-all duration-200" required>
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
                    <button type="button" onclick="convertToInput(this)" class="px-3 py-3 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 whitespace-nowrap" title="Edit Satuan">
                        <i class="fas fa-edit text-sm"></i>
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

    // Show reset modal if there are errors
    @if(session('showResetModal') && $errors->getBag('reset')->has('password'))
        document.addEventListener('DOMContentLoaded', function() {
            openResetModal();
        });
    @endif

    // Show import modal if there are errors
    @if($errors->has('file'))
        document.addEventListener('DOMContentLoaded', function() {
            openImportModal();
        });
    @endif
</script>

<!-- Modal Import Excel -->
<div id="modalImport" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md">
        {{-- Modal Header --}}
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 text-white p-6 rounded-t-xl">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold flex items-center">
                    <i class="fas fa-upload mr-3"></i>
                    Import Data Produk
                </h2>
                <button type="button" onclick="closeImportModal()" class="text-white hover:text-gray-200 transition-colors duration-200 p-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        {{-- Modal Body --}}
        <div class="p-6">
            <form method="POST" action="{{ route('admin.produk.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-file-excel mr-2 text-green-500"></i>Pilih File Excel
                        </label>
                        <div class="relative">
                            <input
                                type="file"
                                name="file"
                                id="file"
                                accept=".xlsx,.xls"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-medium file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 {{ $errors->has('file') ? 'border-red-500' : '' }}"
                                required
                            >
                        </div>
                        @error('file')
                            <p class="text-sm text-red-600 mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h4 class="text-sm font-semibold text-blue-800 mb-2 flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>Format File
                        </h4>
                        <p class="text-sm text-blue-700">
                            Pastikan file Excel memiliki kolom: <strong>Nama, Harga, Satuan, Status</strong>
                        </p>
                        <p class="text-sm text-blue-600 mt-1">
                            Format yang didukung: .xlsx atau .xls
                        </p>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="flex flex-col-reverse sm:flex-row gap-3 mt-6 pt-4 border-t border-gray-200">
                    <button
                        type="button"
                        onclick="closeImportModal()"
                        class="flex-1 sm:flex-none bg-gray-100 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-200 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 font-medium"
                    >
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button
                        type="submit"
                        class="flex-1 sm:flex-none bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-all duration-200 font-medium"
                    >
                        <i class="fas fa-upload mr-2"></i>Import Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Reset Produk -->
<div id="modalReset" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md">
        {{-- Modal Header --}}
        <div class="bg-gradient-to-r from-yellow-500 to-orange-500 text-white p-6 rounded-t-xl">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold flex items-center">
                    <i class="fas fa-exclamation-triangle mr-3"></i>
                    Konfirmasi Reset
                </h2>
                <button type="button" onclick="closeResetModal()" class="text-white hover:text-gray-200 transition-colors duration-200 p-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        {{-- Modal Body --}}
        <div class="p-6">
            <div class="mb-6">
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-circle text-red-500 mt-1 mr-3"></i>
                        <div>
                            <h4 class="text-sm font-semibold text-red-800 mb-1">Peringatan Penting!</h4>
                            <p class="text-sm text-red-700">
                                Tindakan ini akan menghapus <strong>semua data produk</strong> secara permanen dan tidak dapat dibatalkan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                        <div>
                            <h4 class="text-sm font-semibold text-blue-800 mb-1">Rekomendasi</h4>
                            <p class="text-sm text-blue-700">
                                Pastikan Anda sudah mencetak laporan produk sebelum melakukan reset untuk backup data.
                            </p>
                        </div>
                    </div>
                </div>

                <p class="text-gray-700 text-sm">
                    Untuk melanjutkan, silakan masukkan password akun Anda untuk konfirmasi.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.produk.reset') }}">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-gray-500"></i>Password Konfirmasi
                    </label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password akun Anda..."
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 {{ $errors->getBag('reset')->has('password') ? 'border-red-500' : '' }}"
                    >
                    @error('password', 'reset')
                        <p class="text-sm text-red-600 mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Modal Footer --}}
                <div class="flex flex-col-reverse sm:flex-row gap-3 pt-4 border-t border-gray-200">
                    <button
                        type="button"
                        onclick="closeResetModal()"
                        class="flex-1 sm:flex-none bg-gray-100 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-200 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 font-medium"
                    >
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button
                        type="submit"
                        class="flex-1 sm:flex-none bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 font-medium"
                    >
                        <i class="fas fa-trash mr-2"></i>Reset Semua Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="modalConfirm" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999] p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md">
        {{-- Modal Header --}}
        <div class="bg-gradient-to-r from-red-600 to-pink-600 text-white p-6 rounded-t-xl">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold flex items-center">
                    <i class="fas fa-exclamation-triangle mr-3"></i>
                    Konfirmasi Hapus
                </h2>
                <button type="button" onclick="closeConfirm()" class="text-white hover:text-gray-200 transition-colors duration-200 p-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        {{-- Modal Body --}}
        <div class="p-6 text-center">
            <div class="mb-6">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-trash text-2xl text-red-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Hapus Produk</h3>
                <p class="text-gray-600 text-sm">
                    Apakah Anda yakin ingin menghapus produk ini? Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-yellow-500 mt-1 mr-3"></i>
                    <div class="text-left">
                        <h4 class="text-sm font-semibold text-yellow-800 mb-1">Catatan</h4>
                        <p class="text-sm text-yellow-700">
                            Produk yang dihapus akan hilang permanen dari sistem beserta semua data terkait.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="flex flex-col-reverse sm:flex-row gap-3">
                <button
                    onclick="closeConfirm()"
                    class="flex-1 sm:flex-none bg-gray-100 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-200 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 font-medium"
                >
                    <i class="fas fa-times mr-2"></i>Batal
                </button>
                <form id="confirmForm" method="POST" class="flex-1 sm:flex-none">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="w-full bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 font-medium"
                    >
                        <i class="fas fa-trash mr-2"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

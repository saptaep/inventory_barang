@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto p-2 sm:p-4 lg:p-6 bg-white shadow rounded-lg">
    {{-- Header & Filter --}}
    <div class=" mb-4">
        <a href="{{ route('admin.produk.index') }}">
            <h1 class="text-lg sm:text-xl md:text-2xl font-semibold hover:text-green-600 transition">
                Tabel Produk
            </h1>
        </a>
    </div>

    {{-- Filter dan Tambah Produk --}}
    <div class="flex flex-col sm:flex-row gap-2 mb-4 text-sm">
    <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full">
        <input type="text" name="search" placeholder="Cari nama produk..." value="{{ request('search') }}" class="border px-3 py-2 rounded w-full sm:w-64 text-sm">
        <select name="status_filter" class="border px-3 py-2 rounded text-sm">
            <option value="">-- Semua Status --</option>
            <option value="tersedia" {{ request('status_filter') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="tidak tersedia" {{ request('status_filter') == 'tidak tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">Cari</button>
        </button>
    </form>
    <button onclick="openModal('tambah')" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 w-full sm:w-auto text-center text-sm ml-auto">
            + Tambah Produk
</div>

    {{-- Flash Success --}}
    @if(session('success'))
        <div 
            x-data="{ show: true }" 
            x-show="show" 
            x-transition.opacity.duration.500ms
            x-init="setTimeout(() => show = false, 4000)" 
            class="mb-4 flex items-center justify-between p-3 rounded-lg bg-green-100 border border-green-300 text-green-700 text-sm shadow-sm"
        >
            <span class="break-words">{{ session('success') }}</span>
            <button 
                type="button"
                @click="show = false" 
                class="text-green-700 hover:text-green-900 font-bold px-2"
            >
                ✕
            </button>
        </div>
    @endif


    {{-- Tabel Responsive --}}
    <div class="overflow-x-auto">
        <table class="min-w-full border text-left text-xs sm:text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-2 sm:px-4 py-2 w-10">#</th>
                    <th class="border px-2 sm:px-4 py-2">Nama</th>
                    <th class="border px-2 sm:px-4 py-2" colspan="2">Harga & Satuan</th>
                    <th class="border px-2 sm:px-4 py-2 text-center">Status</th>
                    <th class="border px-2 sm:px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white">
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
                <tr class="hover:bg-gray-50 even:bg-gray-50">
                    <td class="border px-2 sm:px-4 py-2">{{ $index + 1 }}</td>
                    <td class="border px-2 sm:px-4 py-2">{{ $item->nama }}</td>
                    <td class="border px-2 sm:px-4 py-2" colspan="2">
                        @foreach ($item->hargaKategori as $harga)
                            <div class="flex justify-between items-center border-b border-gray-400 py-1">
                                <span class="text-gray-700">Rp {{ number_format($harga->harga, 0, ',', '.') }}</span>
                                <span class="text-gray-500">{{ $harga->kategori }}</span>
                            </div>
                        @endforeach
                    </td>
                    <td class="border px-2 sm:px-4 py-2 text-center">
                        @if($item->status === 'tersedia')
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Tersedia</span>
                        @else
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Tidak Tersedia</span>
                        @endif
                    </td>
                    <td class="border px-2 py-2 text-center">
                        <div class="flex flex-wrap justify-center gap-2">
                            <!-- Edit -->
                            <button 
                                onclick='openModal("edit", {!! $produkJson !!})'
                                class="p-2 bg-yellow-400 text-white rounded hover:bg-yellow-500 transition flex items-center justify-center" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m2 0h2m-6 0h.01M4 21h16M4 17h16M4 13h16M4 9h16M4 5h4" />
                                    </svg> 
                            </button>

                            <!-- Hapus -->
                            <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="button"
                                    onclick="confirmDelete('{{ route('admin.produk.destroy', $item->id) }}')"
                                    class="p-2 bg-red-500 text-white rounded hover:bg-red-600 transition flex items-center justify-center"
                                    title="Hapus"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $produk->withQueryString()->links() }}
    </div>
</div>

{{-- Modal Form Produk --}}
<div id="modalProduk" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg w-[95%] sm:w-[90%] md:w-[75%] lg:w-[50%] shadow-lg overflow-y-auto max-h-[90vh]">
        <h2 id="modalTitle" class="text-xl font-semibold text-center mb-4">Tambah Produk</h2>
        <form id="formProduk" method="POST" action="{{ route('admin.produk.store') }}">
            @csrf
            <input type="hidden" name="_method" id="methodField">
            <input type="hidden" name="id" id="produkId">

            <div class="mb-4">
                <label for="nama" class="block text-gray-700 font-medium mb-1">Nama Produk</label>
                <input type="text" name="nama" id="nama" class="w-full p-2 border rounded" required oninput="capitalizeFirstLetter(this)">
            </div>

            <div id="hargaKategoriContainer" class="space-y-3 mb-4"></div>

            <div class="mb-4 text-right">
                <button type="button" onclick="tambahHargaKategoriRow()" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">+ Tambah Harga</button>
            </div>

            <div class="mb-4">
                <label for="status" class="block text-gray-700 font-medium mb-1">Status Produk</label>
                <select name="status" id="status" class="w-full p-2 border rounded" required>
                    <option value="tersedia">Tersedia</option>
                    <option value="tidak tersedia">Tidak Tersedia</option>
                </select>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="hideModal()" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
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

        form.reset();
        container.innerHTML = '';

        if (mode === 'tambah') {
            modalTitle.textContent = 'Tambah Produk';
            form.action = "{{ route('admin.produk.store') }}";
            methodField.value = 'POST';
            statusInput.value = 'tersedia';
        } else {
            modalTitle.textContent = 'Edit Produk';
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
        modal.classList.add('flex');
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
        const modal = document.getElementById('modalConfirm');
        const form = document.getElementById('confirmForm');
        form.action = actionUrl;
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeConfirm() {
        document.getElementById('modalConfirm').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function hideModal() {
        const modal = document.getElementById('modalProduk');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function tambahHargaKategoriRow(harga = '', kategori = '') {
        const container = document.getElementById('hargaKategoriContainer');
        const row = document.createElement('div');
        row.className = 'flex flex-col sm:flex-row gap-2 harga-row';

        let formattedHarga = harga ? new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(harga) : '';

        row.innerHTML = `
            <input type="text" name="harga_kategori[]" class="w-full sm:w-1/2 p-2 border rounded" placeholder="Harga (Rp)" value="${formattedHarga}" oninput="formatRupiah(this)" required>
            <div class="w-full sm:w-1/2 flex gap-2">
                <select name="kategori_harga[]" class="kategoriSelect p-2 border rounded w-full" required>
                    <option value="" disabled ${kategori === '' ? 'selected' : ''}>Pilih Satuan </option>
                    <option value="Bungkus" ${kategori === 'Bungkus' ? 'selected' : ''}>Bungkus</option>
                    <option value="Batang" ${kategori === 'Batang' ? 'selected' : ''}>Batang</option>
                    <option value="Botol" ${kategori === 'Botol' ? 'selected' : ''}>Botol</option>
                    <option value="Slop" ${kategori === 'Slop' ? 'selected' : ''}>Slop</option>
                    <option value="Rtg" ${kategori === 'Rtg' ? 'selected' : ''}>Rtg</option>
                    <option value="Butir" ${kategori === 'Butir' ? 'selected' : ''}>Butir</option>
                    <option value="Dus" ${kategori === 'Dus' ? 'selected' : ''}>Dus</option>
                    <option value="Kg" ${kategori === 'Kg' ? 'selected' : ''}>Kg</option>
                </select>
                <button type="button" class="text-red-500 hover:text-red-700 text-xl font-bold" onclick="hapusRow(this)">×</button>
                <button type="button" onclick="convertToInput(this)" class="text-blue-600 text-sm hover:underline">Edit</button>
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
</script>

<!-- Modal Konfirmasi Hapus -->
<div id="modalConfirm" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-[9999]">
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-sm text-center">
        <p class="text-lg text-gray-800 mb-4">Yakin ingin menghapus produk ini?</p>
        <div class="flex justify-center gap-4">
            <button onclick="closeConfirm()" class="px-4 py-2 bg-gray-400 text-white rounded">Batal</button>
            <form id="confirmForm" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection

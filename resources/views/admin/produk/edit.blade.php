@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-10">
    <h1 class="text-3xl font-semibold mb-6">Edit Produk</h1>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Nama Produk -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Produk</label>
                    <input type="text" name="nama" id="nama" required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500"
                        value="{{ old('nama', $produk->nama) }}">
                    @error('nama')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" id="status" required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
                        <option value="tersedia" {{ old('status', $produk->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="tidak tersedia" {{ old('status', $produk->status) == 'tidak tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Harga Kategori -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Harga per Kategori</label>
                <div id="hargaKategoriContainer" class="space-y-3">
                    @foreach($produk->hargaKategori as $harga)
                    <div class="flex flex-col md:flex-row gap-3 harga-row">
                        <div class="flex-1">
                            <input type="number" name="harga[]" placeholder="Harga (Rp)" required
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500"
                                value="{{ $harga->harga }}">
                        </div>
                        <div class="flex-1">
                            <select name="kategori[]" required
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
                                <option value="">Pilih Kategori</option>
                                <option value="Bungkus" {{ $harga->kategori == 'Bungkus' ? 'selected' : '' }}>Bungkus</option>
                                <option value="Batang" {{ $harga->kategori == 'Batang' ? 'selected' : '' }}>Batang</option>
                                <option value="Botol" {{ $harga->kategori == 'Botol' ? 'selected' : '' }}>Botol</option>
                                <option value="Slop" {{ $harga->kategori == 'Slop' ? 'selected' : '' }}>Slop</option>
                                <option value="Rtg" {{ $harga->kategori == 'Rtg' ? 'selected' : '' }}>Rtg</option>
                                <option value="Butir" {{ $harga->kategori == 'Butir' ? 'selected' : '' }}>Butir</option>
                                <option value="Dus" {{ $harga->kategori == 'Dus' ? 'selected' : '' }}>Dus</option>
                                <option value="Kg" {{ $harga->kategori == 'Kg' ? 'selected' : '' }}>Kg</option>
                            </select>
                        </div>
                        <button type="button" onclick="hapusRow(this)" class="text-red-500 hover:text-red-700 px-3">
                            ×
                        </button>
                    </div>
                    @endforeach
                </div>
                <button type="button" onclick="tambahHargaKategoriRow()" class="mt-2 bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm">
                    + Tambah Harga Kategori
                </button>
            </div>

            <div class="flex items-center justify-end space-x-4">
                <a href="{{ route('admin.produk.index') }}" class="text-gray-600 hover:text-gray-800">
                    Batal
                </a>
                <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                    Update Produk
                </button>
            </div>
        </form>
    </div>
</div>

@section('scripts')
<script>
    function tambahHargaKategoriRow() {
        const container = document.getElementById('hargaKategoriContainer');
        const row = document.createElement('div');
        row.className = 'flex flex-col md:flex-row gap-3 harga-row';
        row.innerHTML = `
            <div class="flex-1">
                <input type="number" name="harga[]" placeholder="Harga (Rp)" required
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
            </div>
            <div class="flex-1">
                <select name="kategori[]" required
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
                    <option value="">Pilih Kategori</option>
                    <option value="Bungkus">Bungkus</option>
                    <option value="Batang">Batang</option>
                    <option value="Botol">Botol</option>
                    <option value="Slop">Slop</option>
                    <option value="Rtg">Rtg</option>
                    <option value="Butir">Butir</option>
                    <option value="Dus">Dus</option>
                    <option value="Kg">Kg</option>
                </select>
            </div>
            <button type="button" onclick="hapusRow(this)" class="text-red-500 hover:text-red-700 px-3">
                ×
            </button>
        `;
        container.appendChild(row);
    }

    function hapusRow(btn) {
        if (document.querySelectorAll('.harga-row').length > 1) {
            btn.closest('.harga-row').remove();
        }
    }
</script>
@endsection

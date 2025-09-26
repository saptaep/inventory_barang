@extends('layouts.admin')

@section('content')
<div class="w-full max-w-7xl mx-auto bg-white rounded-xl shadow-xl p-4 sm:p-6 lg:p-8">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-yellow-500 via-yellow-600 to-orange-600 text-white p-4 rounded-t-lg -mx-4 -mt-4 mb-6 sm:-mx-6 lg:-mx-8 sm:rounded-t-xl lg:rounded-t-2xl">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold">Edit Produk</h2>
            <a href="{{ route('admin.produk.index') }}" class="bg-white/20 px-4 py-2 rounded-lg text-gray-800 hover:bg-white/30 transition ">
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
                <input type="text" name="nama" class="w-full px-3 py-2 border rounded-lg"
                       value="{{ old('nama', $produk->nama) }}" required>
            </div>

            {{-- Harga & Kategori --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Daftar Harga & Satuan</label>
                <div id="hargaKategoriContainer" class="space-y-2 border rounded-lg p-3 bg-gray-50 overflow-y-auto max-h-80">
                    @foreach($produk->hargaKategori as $harga)
                        <div class="harga-row grid grid-cols-1 sm:grid-cols-[1fr_1fr_auto] gap-3 items-center bg-white p-3 rounded-lg shadow-sm border border-gray-200">
                            {{-- Input Harga --}}
                            <input type="text" name="harga_kategori[]" 
                                class="flex-1 border rounded-md px-2 py-1"
                                value="Rp {{ number_format($harga->harga, 0, ',', '.') }}"
                                placeholder="Masukkan harga (Rp)" 
                                oninput="formatRupiah(this)" required>

                            {{-- Dropdown + Tombol Edit/Simpan --}}
                            <div class="flex gap-2 flex-1 kategori-wrapper">
                                <select name="kategori_harga[]" class="flex-1 border rounded-md px-2 py-1 kategori-select" required>
                                    <option value="" disabled>Pilih Satuan</option>
                                    <option value="Bungkus" {{ $harga->kategori == 'Bungkus' ? 'selected' : '' }}>Bungkus</option>
                                    <option value="Batang" {{ $harga->kategori == 'Batang' ? 'selected' : '' }}>Batang</option>
                                    <option value="Botol" {{ $harga->kategori == 'Botol' ? 'selected' : '' }}>Botol</option>
                                    <option value="Slop" {{ $harga->kategori == 'Slop' ? 'selected' : '' }}>Slop</option>
                                    <option value="Rtg" {{ $harga->kategori == 'Rtg' ? 'selected' : '' }}>Rtg</option>
                                    <option value="Butir" {{ $harga->kategori == 'Butir' ? 'selected' : '' }}>Butir</option>
                                    <option value="Dus" {{ $harga->kategori == 'Dus' ? 'selected' : '' }}>Dus</option>
                                    <option value="Kg" {{ $harga->kategori == 'Kg' ? 'selected' : '' }}>Kg</option>
                                    {{-- kategori custom --}}
                                    @if(!in_array($harga->kategori, ['Bungkus','Batang','Botol','Slop','Rtg','Butir','Dus','Kg']))
                                        <option value="{{ $harga->kategori }}" selected>{{ $harga->kategori }}</option>
                                    @endif
                                </select>

                                {{-- Tombol Edit / Simpan --}}
                                <button type="button" class="bg-blue-50 border p-2 rounded toggle-edit"
                                        onclick="toggleEditKategori(this)">
                                    <i class="fas fa-edit text-blue-600"></i>
                                </button>
                            

                            {{-- Tombol Hapus --}}
                            <button type="button" onclick="hapusRow(this)" class="bg-red-50 text-red-600 px-3 py-2 rounded-lg hover:bg-red-100">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Tambah baris harga baru --}}
                <button type="button" onclick="tambahHargaKategoriRow()"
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
            <a href="{{ route('admin.produk.index') }}" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-center">Batal</a>
            <button type="submit" class="flex-1 bg-yellow-500 text-white px-4 py-2 rounded-lg">Update</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin-produk-form.js') }}"></script>
@endpush

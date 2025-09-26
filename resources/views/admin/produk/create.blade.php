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
                    <h2 class="text-xl font-bold leading-tight">Tambah Produk</h2>
                    <p class="text-blue-100 text-xs">Kelola data produk dengan mudah</p>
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
                           placeholder="Masukkan nama produk..." required oninput="capitalizeFirstLetter(this)">
                    <i class="fas fa-tag absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>

            {{-- Harga & Satuan --}}
            <div class="form-group">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-tags mr-2 text-green-500"></i> Daftar Harga & Satuan
                </label>

                {{-- Container Harga --}}
                <div id="hargaKategoriContainer" class="space-y-2 max-h-60 overflow-y-auto
                                                    scrollbar-thin scrollbar-thumb-blue-300 scrollbar-track-blue-50
                                                    border-2 border-blue-100 rounded-lg p-3 bg-gradient-to-br from-blue-50 to-indigo-50">
                    {{-- Baris harga akan ditambahkan via JS --}}
                </div>

                {{-- Tombol Tambah --}}
                <button type="button" onclick="tambahHargaKategoriRow()"
                        class="w-full mt-3 bg-green-50 border-2 border-dashed border-green-300 
                               text-green-700 px-3 py-2 rounded-lg flex items-center justify-center
                               transition-colors duration-200 hover:bg-green-100 hover:border-green-400 
                               hover:text-green-800 focus:ring-2 focus:ring-green-500">
                    <i class="fas fa-plus mr-2"></i> Tambah Harga & Satuan
                </button>
            </div>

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
                      shadow-md hover:shadow-lg flex items-center justify-center">
                Batal
            </a>
            <button type="submit"
                    class="flex-1 sm:flex-none bg-gradient-to-r from-blue-600 to-purple-600 text-white 
                           px-4 py-3 rounded-lg hover:from-blue-700 hover:to-purple-700 
                           focus:ring-4 focus:ring-blue-500/30 transition font-semibold text-sm 
                           shadow-md hover:shadow-lg flex items-center justify-center">
                <i class="fas fa-save mr-2"></i> Simpan Produk
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin-produk-form.js') }}"></script>
@endpush

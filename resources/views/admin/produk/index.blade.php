@extends('layouts.admin')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
    <div class="container mx-auto p-4 max-w-7xl">
        {{-- Header Section --}}
        <header class="mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center shadow-lg">
                            <i class="fas fa-box text-white text-lg"></i>
                        </div>
                        <div>
                            <a href="{{ route('admin.produk.index') }}" class="inline-block">
                                <h1 class="text-xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent hover:from-blue-600 hover:to-purple-600 transition-all duration-300">
                                    Tabel Produk
                                </h1>
                            </a>
                            <p class="text-sm text-gray-500 flex items-center">
                                <i class="fas fa-info-circle mr-1 text-blue-400"></i>
                                Kelola data produk dengan mudah dan efisien
                            </p>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-100 rounded-lg px-4 py-2">
                        <div class="text-sm text-gray-600">
                            <i class="fas fa-chart-line mr-2 text-blue-500"></i>
                            Total: <span class="font-bold text-lg text-gray-800">{{ $produk->total() }}</span> produk
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Search and Filter Section --}}
        <section class="mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <form method="GET" class="space-y-4">
                    {{-- Search Input --}}
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-search mr-2 text-blue-500"></i>Pencarian Produk
                            </label>
                            <div class="relative">
                                <input
                                    type="text"
                                    name="search"
                                    placeholder="Ketik nama produk..."
                                    value="{{ request('search') }}"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm transition-all duration-300 bg-gray-50 focus:bg-white"
                                >
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>
                        
                        <div class="flex flex-col justify-end gap-2">
                            <label class="block text-sm font-medium text-gray-700">
                                <i class="fas fa-filter mr-2 text-green-500"></i>Status
                            </label>
                            <div class="flex gap-2">
                                <select name="status_filter" class="flex-1 px-3 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-green-500/20 focus:border-green-500 text-sm bg-gray-50 focus:bg-white">
                                    <option value="">Semua Status</option>
                                    <option value="tersedia" {{ request('status_filter') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="tidak tersedia" {{ request('status_filter') == 'tidak tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                                </select>
                                <button type="submit" class="px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 text-sm font-medium">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="{{ route('admin.produk.index') }}" class="px-4 py-3 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition-all duration-300">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Statistics --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 border-t border-gray-200">
                        <div class="bg-green-50 border border-green-200 rounded-lg px-4 py-3">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-check-circle text-green-500"></i>
                                <div>
                                    <div class="text-xs font-medium text-green-700">Tersedia</div>
                                    <div class="text-lg font-bold text-green-800">{{ $produk->where('status', 'tersedia')->count() }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-times-circle text-red-500"></i>
                                <div>
                                    <div class="text-xs font-medium text-red-700">Tidak Tersedia</div>
                                    <div class="text-lg font-bold text-red-800">{{ $produk->where('status', 'tidak tersedia')->count() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        {{-- Action Buttons Section --}}
        <section class="mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <h3 class="text-sm font-medium text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-cogs mr-2 text-purple-500"></i>
                    Aksi Cepat
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <a href="{{ route('admin.produk.create') }}" 
                        class="bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-3 rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-300 text-sm font-medium text-center shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                        <i class="fas fa-plus mr-2"></i>Tambah
                    </a>
                    <a href="{{ route('admin.produk.export') }}" 
                        class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-3 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-300 text-sm font-medium text-center shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                        <i class="fas fa-download mr-2"></i>Download
                    </a>
                    <button onclick="openImportModal()" 
                        class="bg-gradient-to-r from-purple-500 to-purple-600 text-white px-4 py-3 rounded-lg hover:from-purple-600 hover:to-purple-700 transition-all duration-300 text-sm font-medium shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                        <i class="fas fa-upload mr-2"></i>Upload
                    </button>
                    <button onclick="openResetModal()" 
                        class="bg-gradient-to-r from-red-500 to-red-600 text-white px-4 py-3 rounded-lg hover:from-red-600 hover:to-red-700 transition-all duration-300 text-sm font-medium shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                        <i class="fas fa-trash mr-2"></i>Reset
                    </button>
                </div>
            </div>
        </section>

        {{-- Flash Success Message --}}
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition
                 x-init="setTimeout(() => show = false, 5000)"
                 class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl p-4 shadow-lg">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-check-circle text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-green-800">Berhasil!</h4>
                            <p class="text-green-700 text-sm">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-green-500 hover:text-green-700 p-2 rounded-full transition-all duration-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endif

        {{-- Flash Error Message --}}
        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition
                 x-init="setTimeout(() => show = false, 5000)"
                 class="mb-6 bg-gradient-to-r from-red-50 to-red-100 border border-red-200 rounded-xl p-4 shadow-lg">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-red-400 to-red-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-exclamation-circle text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-red-800">Error!</h4>
                            <p class="text-red-700 text-sm">{{ session('error') }}</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-red-500 hover:text-red-700 p-2 rounded-full transition-all duration-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endif

        {{-- Data Table/Cards --}}
        <main class="mb-6">
            {{-- Desktop Table --}}
            <div class="hidden lg:block bg-white rounded-xl shadow-sm border border-gray-300 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-hashtag text-blue-500 mr-2"></i>No
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-box text-green-500 mr-2"></i>Nama Produk
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-tags text-purple-500 mr-2"></i>Harga & Satuan
                                </th>
                                <th class="px-6 py-4 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-info-circle text-orange-500 mr-2"></i>Status
                                </th>
                                <th class="px-6 py-4 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-cogs text-red-500 mr-2"></i>Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($produk as $index => $item)
                            <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 transition-all duration-300">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="w-6 h-6 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center">
                                        <span class="text-white text-xs font-bold">{{ $index + 1 }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-gradient-to-br from-green-400 to-green-600 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-box text-white text-sm"></i>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">{{ $item->nama }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="space-y-2">
                                        @foreach ($item->hargaKategori as $harga)
                                            <div class="flex items-center justify-between bg-gray-50 rounded-lg px-3 py-2 border">
                                                <span class="text-sm font-medium">Rp {{ number_format($harga->harga, 0, ',', '.') }}</span>
                                                <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ $harga->kategori }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if($item->status === 'tersedia')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                            <i class="fas fa-check-circle mr-1"></i>Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                            <i class="fas fa-times-circle mr-1"></i>Tidak Tersedia
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex justify-center items-center space-x-2">
                                        <a href="{{ route('admin.produk.edit', $item->id) }}"
                                           class="w-8 h-8 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-all duration-300 flex items-center justify-center shadow-sm hover:shadow-md transform hover:-translate-y-0.5"
                                           title="Edit Produk">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>
                                        <button onclick="confirmDelete('{{ route('admin.produk.destroy', $item->id) }}')"
                                                class="w-8 h-8 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-all duration-300 flex items-center justify-center shadow-sm hover:shadow-md transform hover:-translate-y-0.5"
                                                title="Hapus Produk">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center">
                                    <div class="text-gray-500">
                                        <i class="fas fa-inbox text-4xl mb-4"></i>
                                        <p class="text-lg font-medium">Tidak ada data produk</p>
                                        <p class="text-sm">Silakan tambah produk baru atau sesuaikan filter pencarian</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Mobile Cards --}}
            <div class="lg:hidden space-y-4">
                @forelse ($produk as $index => $item)
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b px-4 py-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                                    <span class="text-white text-sm font-bold">{{ $index + 1 }}</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">{{ $item->nama }}</h3>
                                    <p class="text-xs text-gray-600 flex items-center">
                                        <i class="fas fa-box mr-1"></i>Produk
                                    </p>
                                </div>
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

                    <div class="p-4 space-y-4">
                        <div>
                            <h4 class="text-sm font-semibold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-tags mr-2 text-gray-600"></i>
                                Daftar Harga & Satuan
                            </h4>
                            <div class="space-y-2">
                                @foreach ($item->hargaKategori as $harga)
                                    <div class="flex items-center justify-between bg-gray-50 rounded-lg px-3 py-2 border">
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-money-bill text-blue-600"></i>
                                            <span class="font-bold text-gray-900">Rp {{ number_format($harga->harga, 0, ',', '.') }}</span>
                                        </div>
                                        <span class="text-xs bg-gray-200 text-gray-800 px-2 py-1 rounded-full">{{ $harga->kategori }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex items-center justify-center gap-3 pt-3 border-t border-gray-200">
                            <a href="{{ route('admin.produk.edit', $item->id) }}"
                               class="flex-1 bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition-all duration-300 text-center text-sm font-medium">
                                <i class="fas fa-edit mr-2"></i>Edit
                            </a>
                            <button onclick="confirmDelete('{{ route('admin.produk.destroy', $item->id) }}')"
                                    class="flex-1 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-all duration-300 text-sm font-medium">
                                <i class="fas fa-trash mr-2"></i>Hapus
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="bg-white rounded-xl p-8 text-center border border-gray-200">
                    <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada data produk</h3>
                    <p class="text-gray-600 mb-4">Silakan tambah produk baru atau sesuaikan filter pencarian</p>
                    <a href="{{ route('admin.produk.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-300">
                        <i class="fas fa-plus mr-2"></i>Tambah Produk
                    </a>
                </div>
                @endforelse
            </div>
        </main>

        {{-- Pagination --}}
        @if($produk->hasPages())
        <nav class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-list-ol text-white"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800">Navigasi Data</h4>
                        <p class="text-sm text-gray-600">
                            Menampilkan {{ $produk->firstItem() }} - {{ $produk->lastItem() }} dari {{ $produk->total() }} produk
                        </p>
                    </div>
                </div>
                <div class="flex justify-center">
                    {{ $produk->withQueryString()->links() }}
                </div>
            </div>
        </nav>
        @endif
    </div>
</div>

{{-- Import Modal --}}
<div id="modalImport" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md">
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 text-white p-6 rounded-t-xl">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold">
                    <i class="fas fa-upload mr-3"></i>Import Data Produk
                </h2>
                <button type="button" onclick="closeImportModal()" class="text-white hover:text-gray-200 p-2 rounded-full transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('admin.produk.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-file-excel mr-2 text-green-500"></i>Pilih File Excel
                        </label>
                        <input type="file" name="file" accept=".xlsx,.xls" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                        @error('file')
                            <p class="text-sm text-red-600 mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h4 class="text-sm font-semibold text-blue-800 mb-2">
                            <i class="fas fa-info-circle mr-2"></i>Format File
                        </h4>
                        <p class="text-sm text-blue-700">Pastikan file Excel memiliki kolom: <strong>Nama, Harga, Satuan, Status</strong></p>
                    </div>
                </div>

                <div class="flex gap-3 mt-6 pt-4 border-t">
                    <button type="button" onclick="closeImportModal()"
                            class="flex-1 bg-gray-100 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-200 transition-all">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button type="submit"
                            class="flex-1 bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition-all">
                        <i class="fas fa-upload mr-2"></i>Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reset Modal --}}
<div id="modalReset" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md">
        <div class="bg-gradient-to-r from-yellow-600 to-orange-800 text-white p-6 rounded-t-xl">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold">
                    <i class="fas fa-exclamation-triangle mr-3"></i>Konfirmasi Reset
                </h2>
                <button type="button" onclick="closeResetModal()" class="text-white hover:text-gray-200 p-2 rounded-full transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <div class="p-6">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                <h4 class="text-sm font-semibold text-red-800 mb-1">
                    <i class="fas fa-exclamation-circle mr-2"></i>Peringatan!
                </h4>
                <p class="text-sm text-red-700">Tindakan ini akan menghapus semua data produk secara permanen.</p>
            </div>

            <form method="POST" action="{{ route('admin.produk.reset') }}">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2"></i>Password Konfirmasi
                    </label>
                    <input type="password" name="password" placeholder="Masukkan password..." required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500">
                    @error('password', 'reset')
                        <p class="text-sm text-red-600 mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 pt-4 border-t">
                    <button type="button" onclick="closeResetModal()"
                            class="flex-1 bg-gray-100 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-200 transition-all">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button type="submit"
                            class="flex-1 bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-all">
                        <i class="fas fa-trash mr-2"></i>Reset Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Confirm Delete Modal --}}
<div id="modalConfirm" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md">
        <div class="bg-gradient-to-r from-red-600 to-pink-600 text-white p-6 rounded-t-xl">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold">
                    <i class="fas fa-exclamation-triangle mr-3"></i>Konfirmasi Hapus
                </h2>
                <button type="button" onclick="closeConfirm()" class="text-white hover:text-gray-200 p-2 rounded-full transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <div class="p-6 text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-trash text-2xl text-red-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Hapus Produk</h3>
            <p class="text-gray-600 text-sm mb-6">Apakah Anda yakin ingin menghapus produk ini? Tindakan ini tidak dapat dibatalkan.</p>

            <div class="flex gap-3">
                <button type="button" onclick="closeConfirm()"
                        class="flex-1 bg-gray-100 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-200 transition-all">
                    <i class="fas fa-times mr-2"></i>Batal
                </button>
                <form id="confirmForm" method="POST" class="flex-1" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-all">
                        <i class="fas fa-trash mr-2"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('head')
{{-- Pastikan ada CSRF token di meta --}}
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@push('scripts')
<!-- {{-- Mobile-specific CSS fixes with sidebar exception --}}
<style>
/* Critical mobile fixes - excluding sidebar elements */
button:not(.navbar-toggler):not([data-widget]):not([data-slide]), 
[onclick]:not(.navbar-toggler):not([data-widget]):not([data-slide]), 
.btn:not(.navbar-toggler):not([data-widget]):not([data-slide]) {
    touch-action: manipulation !important;
    -webkit-tap-highlight-color: rgba(0,0,0,0.1) !important;
    user-select: none !important;
    -webkit-user-select: none !important;
}

/* Don't interfere with sidebar/navbar togglers */
.navbar-toggler, [data-widget], [data-slide], .nav-sidebar button {
    touch-action: auto !important;
    -webkit-tap-highlight-color: rgba(0,0,0,0.2) !important;
}

/* Ensure modal can't be scrolled on mobile */
body.overflow-hidden:not(.sidebar-open) {
    overflow: hidden !important;
    position: fixed !important;
    width: 100% !important;
    height: 100% !important;
}

/* Don't apply fixed positioning when sidebar is open */
body.sidebar-open {
    position: static !important;
    overflow: auto !important;
}

/* Modal backdrop */
.fixed.inset-0 {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    z-index: 9999 !important;
}

/* Mobile button improvements - except sidebar */
@media (max-width: 640px) {
    button:not(.navbar-toggler):not([data-widget]), 
    [onclick]:not(.navbar-toggler):not([data-widget]) {
        min-height: 44px !important;
        min-width: 44px !important;
        padding: 12px 16px !important;
    }
    
    .grid.grid-cols-2.sm\\:grid-cols-4 {
        gap: 12px !important;
    }
    
    .grid.grid-cols-2.sm\\:grid-cols-4 button,
    .grid.grid-cols-2.sm\\:grid-cols-4 a {
        font-size: 14px !important;
        padding: 16px 12px !important;
    }
}

/* Prevent zoom on input focus (iOS) */
input, select, textarea {
    font-size: 16px !important;
}

/* Better mobile modal */
@media (max-width: 640px) {
    .fixed.inset-0 > div {
        margin: 16px !important;
        max-height: calc(100vh - 32px) !important;
        overflow-y: auto !important;
    }
}

@media (hover: none) and (pointer: coarse) {
    /* Mobile-specific: remove hover effects but preserve sidebar functionality */
    button:hover:not(.navbar-toggler):not([data-widget]), 
    a:hover:not(.nav-link) {
        transform: none !important;
    }
    
    button:active:not(.navbar-toggler):not([data-widget]), 
    a:active:not(.nav-link) {
        transform: scale(0.95) !important;
        transition: transform 0.1s ease !important;
    }
}

/* Loading state */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Spinner animation */
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.fa-spin {
    animation: spin 1s linear infinite;
}

/* Ensure sidebar works on mobile */
@media (max-width: 991.98px) {
    .main-sidebar {
        z-index: 1000 !important;
    }
    
    .navbar-toggler {
        border: none !important;
        padding: 0.25rem 0.5rem !important;
        font-size: 1.25rem !important;
        background: transparent !important;
    }
}
</style> -->

{{-- Enhanced JavaScript for mobile compatibility with sidebar fix --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded - applying mobile fixes with sidebar support');
    
    // Mobile detection
    const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || 
                    ('ontouchstart' in window) || 
                    (navigator.maxTouchPoints > 0);
    
    console.log('Mobile detected:', isMobile);
    
    if (isMobile) {
        // Fix buttons for mobile, but exclude sidebar elements
        document.querySelectorAll('button:not(.navbar-toggler):not([data-widget]):not([data-slide]), [onclick]:not(.navbar-toggler):not([data-widget]):not([data-slide])').forEach(element => {
            // Skip if it's part of sidebar navigation
            if (!element.closest('.main-sidebar') && !element.closest('.navbar')) {
                element.style.touchAction = 'manipulation';
                element.style.webkitTapHighlightColor = 'rgba(0,0,0,0.1)';
            }
        });
        
        // Ensure sidebar toggle works
        const sidebarTogglers = document.querySelectorAll('.navbar-toggler, [data-widget="pushmenu"], [data-slide="true"]');
        sidebarTogglers.forEach(toggler => {
            toggler.style.touchAction = 'auto';
            toggler.style.webkitTapHighlightColor = 'rgba(0,0,0,0.2)';
            
            // Add enhanced touch support for sidebar
            toggler.addEventListener('touchstart', function(e) {
                // Don't prevent default for sidebar elements
                console.log('Sidebar toggle touched');
            }, { passive: true });
            
            toggler.addEventListener('touchend', function(e) {
                // Small delay for better responsiveness
                setTimeout(() => {
                    if (this.click) {
                        this.click();
                    }
                }, 50);
            }, { passive: true });
        });
    }
    
    // Form submission handlers
    setupFormHandlers();
});

function setupFormHandlers() {
    // Fix untuk confirmDelete form
    const confirmForm = document.getElementById('confirmForm');
    if (confirmForm) {
        confirmForm.addEventListener('submit', function(e) {
            console.log('Confirm form submitting to:', this.action);
            
            if (!this.action || this.action === window.location.href || this.action === '') {
                console.error('Invalid form action URL');
                e.preventDefault();
                alert('Error: URL tujuan tidak valid');
                return;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menghapus...';
                submitBtn.classList.add('loading');
            }
        });
    }
    
    // Fix untuk import form
    const importForm = document.querySelector('#modalImport form');
    if (importForm) {
        importForm.addEventListener('submit', function(e) {
            const fileInput = this.querySelector('input[type="file"]');
            
            if (!fileInput || !fileInput.files.length) {
                e.preventDefault();
                alert('Silakan pilih file terlebih dahulu');
                return;
            }
            
            console.log('Import form submitting');
            
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengimpor...';
                submitBtn.classList.add('loading');
            }
        });
    }
    
    // Fix untuk reset form
    const resetForm = document.querySelector('#modalReset form');
    if (resetForm) {
        resetForm.addEventListener('submit', function(e) {
            const passwordInput = this.querySelector('input[type="password"]');
            
            if (!passwordInput || !passwordInput.value.trim()) {
                e.preventDefault();
                alert('Password konfirmasi harus diisi');
                passwordInput.focus();
                return;
            }
            
            console.log('Reset form submitting');
            
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mereset...';
                submitBtn.classList.add('loading');
            }
        });
    }
}

// Enhanced modal functions with sidebar awareness
function confirmDelete(actionUrl) {
    console.log('confirmDelete called with URL:', actionUrl);
    
    if (!actionUrl || actionUrl === '#' || actionUrl === '') {
        console.error('Invalid action URL provided');
        alert('Error: URL tidak valid');
        return;
    }
    
    const form = document.getElementById("confirmForm");
    const modal = document.getElementById("modalConfirm");
    
    if (!form || !modal) {
        console.error("Modal elements not found!");
        alert('Error: Modal tidak ditemukan');
        return;
    }
    
    // Set form action
    form.action = actionUrl;
    console.log('Form action set to:', form.action);
    
    // Pastikan method DELETE ada
    let methodInput = form.querySelector('input[name="_method"]');
    if (!methodInput) {
        methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);
    } else {
        methodInput.value = 'DELETE';
    }
    
    // Pastikan CSRF token ada
    let csrfToken = form.querySelector('input[name="_token"]');
    if (!csrfToken) {
        const metaToken = document.querySelector('meta[name="csrf-token"]');
        if (metaToken) {
            csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = metaToken.getAttribute('content');
            form.appendChild(csrfToken);
        }
    }
    
    // Reset button state
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-trash mr-2"></i>Ya, Hapus';
        submitBtn.classList.remove('loading');
    }
    
    // Show modal
    modal.classList.remove("hidden");
    document.body.classList.add("overflow-hidden");
    
    // Mobile fixes - but check if sidebar is open
    const isSidebarOpen = document.body.classList.contains('sidebar-open') || 
                          document.querySelector('.main-sidebar')?.classList.contains('sidebar-open');
    
    if (/Mobile|Android|iPhone|iPad/.test(navigator.userAgent) && !isSidebarOpen) {
        document.body.style.position = "fixed";
        document.body.style.width = "100%";
        document.body.style.top = `-${window.scrollY}px`;
    }
}

function closeConfirm() {
    console.log('closeConfirm');
    
    const modal = document.getElementById("modalConfirm");
    if (modal) {
        modal.classList.add("hidden");
        document.body.classList.remove("overflow-hidden");
        
        // Reset mobile position fixes
        const scrollY = document.body.style.top;
        document.body.style.position = "";
        document.body.style.width = "";
        document.body.style.top = "";
        if (scrollY) {
            window.scrollTo(0, parseInt(scrollY || '0') * -1);
        }
    }
}

function openImportModal() {
    console.log('openImportModal');
    
    const modal = document.getElementById("modalImport");
    if (!modal) {
        console.error("Import modal not found!");
        return;
    }
    
    // Reset form dan button state
    const form = modal.querySelector('form');
    if (form) {
        form.reset();
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-upload mr-2"></i>Import';
            submitBtn.classList.remove('loading');
        }
    }
    
    modal.classList.remove("hidden");
    document.body.classList.add("overflow-hidden");
    
    const isSidebarOpen = document.body.classList.contains('sidebar-open') || 
                          document.querySelector('.main-sidebar')?.classList.contains('sidebar-open');
    
    if (/Mobile|Android|iPhone|iPad/.test(navigator.userAgent) && !isSidebarOpen) {
        document.body.style.position = "fixed";
        document.body.style.width = "100%";
        document.body.style.top = `-${window.scrollY}px`;
    }
}

function closeImportModal() {
    console.log('closeImportModal');
    
    const modal = document.getElementById("modalImport");
    if (modal) {
        modal.classList.add("hidden");
        document.body.classList.remove("overflow-hidden");
        
        const scrollY = document.body.style.top;
        document.body.style.position = "";
        document.body.style.width = "";
        document.body.style.top = "";
        if (scrollY) {
            window.scrollTo(0, parseInt(scrollY || '0') * -1);
        }
    }
}

function openResetModal() {
    console.log('openResetModal');
    
    const modal = document.getElementById("modalReset");
    if (!modal) {
        console.error("Reset modal not found!");
        return;
    }
    
    // Reset form dan button state
    const form = modal.querySelector('form');
    if (form) {
        form.reset();
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-trash mr-2"></i>Reset Data';
            submitBtn.classList.remove('loading');
        }
    }
    
    modal.classList.remove("hidden");
    document.body.classList.add("overflow-hidden");
    
    const isSidebarOpen = document.body.classList.contains('sidebar-open') || 
                          document.querySelector('.main-sidebar')?.classList.contains('sidebar-open');
    
    if (/Mobile|Android|iPhone|iPad/.test(navigator.userAgent) && !isSidebarOpen) {
        document.body.style.position = "fixed";
        document.body.style.width = "100%";
        document.body.style.top = `-${window.scrollY}px`;
    }
}

function closeResetModal() {
    console.log('closeResetModal');
    
    const modal = document.getElementById("modalReset");
    if (modal) {
        modal.classList.add("hidden");
        document.body.classList.remove("overflow-hidden");
        
        const scrollY = document.body.style.top;
        document.body.style.position = "";
        document.body.style.width = "";
        document.body.style.top = "";
        if (scrollY) {
            window.scrollTo(0, parseInt(scrollY || '0') * -1);
        }
    }
}

// Make functions globally accessible for onclick handlers
window.confirmDelete = confirmDelete;
window.closeConfirm = closeConfirm;
window.openImportModal = openImportModal;
window.closeImportModal = closeImportModal;
window.openResetModal = openResetModal;
window.closeResetModal = closeResetModal;
</script>

{{-- Load external files if they exist --}}
@if(file_exists(public_path('css/admin-produk-index.css')))
<link rel="stylesheet" href="{{ asset('css/admin-produk-index.css') }}">
@endif

<!-- @if(file_exists(public_path('js/admin-produk-index.js')))
<script src="{{ asset('js/admin-produk-index.js') }}"></script>
@endif -->
@endpush
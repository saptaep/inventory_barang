@extends('layouts.admin')

@section('content')

{{-- Add CSS and JS links --}}
<link rel="stylesheet" href="{{ asset('css/admin-produk-index.css') }}">
<script src="{{ asset('js/admin-produk-index.js') }}"></script>


<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
    <div class="w-full mx-auto p-2 sm:p-3 lg:p-4 container">
        {{-- Header --}}
        <div class="mb-3">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 mb-2">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-md flex items-center justify-center shadow-lg">
                            <i class="fas fa-box text-white text-sm"></i>
                        </div>
                        <div>
                            <a href="{{ route('admin.produk.index') }}" class="inline-block">
                                <h1 class="text-base sm:text-lg lg:text-xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent hover:from-blue-600 hover:to-purple-600 transition-all duration-300">
                                    Tabel Produk
                                </h1>
                            </a>
                            <p class="text-xs text-gray-500 mt-0.5 flex items-center">
                                <i class="fas fa-info-circle mr-1 text-blue-400"></i>
                                Kelola data produk dengan mudah dan efisien
                            </p>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-100 rounded-md px-2 py-1">
                        <div class="text-xs text-gray-600">
                            <i class="fas fa-chart-line mr-1 text-blue-500"></i>
                            Total: <span class="font-bold text-base text-gray-800">{{ $produk->total() }}</span> produk
                        </div>
                    </div>
                </div>
            </div>
        </div>

            {{-- Filter dan Action Buttons --}}
            <div class="mb-4 space-y-3">
                {{-- Search and Filter Form --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 sm:p-4">
                    <form method="GET" class="space-y-3">
                        {{-- Mobile Layout - Stack vertically --}}
                        <div class="block lg:hidden space-y-4">
                            {{-- Search Input - Mobile --}}
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">
                                    <i class="fas fa-search mr-2 text-blue-500"></i>Pencarian Produk
                                </label>
                                <div class="relative">
                                    <input
                                        type="text"
                                        name="search"
                                        placeholder="Ketik nama produk..."
                                        value="{{ request('search') }}"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm transition-all duration-300 bg-gray-50 focus:bg-white shadow-sm"
                                    >
                                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                                </div>
                            </div>

                            {{-- Status Filter - Mobile --}}
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">
                                    <i class="fas fa-filter mr-2 text-green-500"></i>Status Produk
                                </label>
                                <select name="status_filter" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-green-500/20 focus:border-green-500 text-sm bg-gray-50 focus:bg-white transition-all duration-300 shadow-sm">
                                    <option value="">📋 Semua Status</option>
                                    <option value="tersedia" {{ request('status_filter') == 'tersedia' ? 'selected' : '' }}>✅ Tersedia</option>
                                    <option value="tidak tersedia" {{ request('status_filter') == 'tidak tersedia' ? 'selected' : '' }}>❌ Tidak Tersedia</option>
                                </select>
                            </div>

                            {{-- Action Buttons - Mobile --}}
                            <div class="flex items-center gap-3">
                                <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 focus:ring-2 focus:ring-blue-500/30 focus:ring-offset-2 transition-all duration-300 text-sm font-medium shadow-sm hover:shadow-md">
                                    <i class="fas fa-search mr-2"></i>Cari
                                </button>
                                <a href="{{ route('admin.produk.index') }}" class="flex-shrink-0 w-12 h-12 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 focus:ring-2 focus:ring-gray-500/30 focus:ring-offset-2 transition-all duration-300 flex items-center justify-center shadow-sm hover:shadow-md">
                                    <i class="fas fa-times text-sm"></i>
                                </a>
                            </div>

                            {{-- Statistics - Mobile --}}
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2 bg-green-50 border border-green-200 rounded-lg px-3 py-2 flex-1">
                                    <i class="fas fa-check-circle text-green-500 text-sm"></i>
                                    <div class="flex flex-col">
                                        <span class="text-xs font-medium text-green-700">Tersedia</span>
                                        <span class="text-sm font-bold text-green-800">{{ $produk->where('status', 'tersedia')->count() }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 bg-red-50 border border-red-200 rounded-lg px-3 py-2 flex-1">
                                    <i class="fas fa-times-circle text-red-500 text-sm"></i>
                                    <div class="flex flex-col">
                                        <span class="text-xs font-medium text-red-700">Tidak Tersedia</span>
                                        <span class="text-sm font-bold text-red-800">{{ $produk->where('status', 'tidak tersedia')->count() }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Desktop Layout - Grid --}}
                        <div class="hidden lg:block">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 filter-grid">
                                <div class="sm:col-span-2 lg:col-span-2">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">
                                        <i class="fas fa-search mr-1 text-blue-500"></i>Pencarian Produk
                                    </label>
                                    <div class="relative">
                                        <input
                                            type="text"
                                            name="search"
                                            placeholder="Ketik nama produk yang dicari..."
                                            value="{{ request('search') }}"
                                            class="w-full pl-8 pr-2 py-2 border border-gray-200 rounded-md focus:ring-1 focus:ring-blue-500/20 focus:border-blue-500 text-xs transition-all duration-300 bg-gray-50 focus:bg-white shadow-sm"
                                        >
                                        <i class="fas fa-search absolute left-2 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                                    </div>
                                </div>
                                <div class="flex items-end gap-1">
                                    <div class="flex-1">
                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                            <i class="fas fa-filter mr-1 text-green-500"></i>Status Produk
                                        </label>
                                        <select name="status_filter" class="w-full h-8 px-2 py-2 border border-gray-200 rounded-md focus:ring-1 focus:ring-green-500/20 focus:border-green-500 text-xs bg-gray-50 focus:bg-white transition-all duration-300 shadow-sm leading-tight" style="height: 32px; box-sizing: border-box;">
                                            <option value="">📋 Semua Status</option>
                                            <option value="tersedia" {{ request('status_filter') == 'tersedia' ? 'selected' : '' }}>✅ Tersedia</option>
                                            <option value="tidak tersedia" {{ request('status_filter') == 'tidak tersedia' ? 'selected' : '' }}>❌ Tidak Tersedia</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="h-8 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-3 py-2 rounded-md hover:from-blue-700 hover:to-blue-800 focus:ring-1 focus:ring-blue-500/30 focus:ring-offset-2 transition-all duration-300 text-xs font-medium shadow-sm hover:shadow-md transform hover:-translate-y-0.5 leading-tight" style="height: 32px; box-sizing: border-box; min-width: 60px;">
                                        <i class="fas fa-search mr-1 text-xs"></i>Cari
                                    </button>
                                    <a href="{{ route('admin.produk.index') }}" class="h-8 px-2 py-2 bg-gray-100 text-gray-600 rounded-md hover:bg-gray-200 focus:ring-1 focus:ring-gray-500/30 focus:ring-offset-2 transition-all duration-300 text-xs shadow-sm hover:shadow-md leading-tight" style="height: 32px; box-sizing: border-box; width: 32px;">
                                        <i class="fas fa-times text-xs"></i>
                                    </a>
                                </div>

                                {{-- Statistics - Desktop --}}
                                <div class="flex items-center justify-end gap-2 mt-1">
                                    <div class="flex items-center gap-1 bg-green-50 border border-green-200 rounded-md px-2 py-1">
                                        <i class="fas fa-check-circle text-green-500 text-xs"></i>
                                        <span class="text-xs font-medium text-green-700">Tersedia:</span>
                                        <span class="text-xs font-bold text-green-800">{{ $produk->where('status', 'tersedia')->count() }}</span>
                                    </div>
                                    <div class="flex items-center gap-1 bg-red-50 border border-red-200 rounded-md px-2 py-1">
                                        <i class="fas fa-times-circle text-red-500 text-xs"></i>
                                        <span class="text-xs font-medium text-red-700">Tidak Tersedia:</span>
                                        <span class="text-xs font-bold text-red-800">{{ $produk->where('status', 'tidak tersedia')->count() }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            {{-- Action Buttons --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3">
                <h3 class="text-sm font-medium text-gray-800 mb-2 flex items-center">
                    <i class="fas fa-cogs mr-1 text-purple-500"></i>
                    Aksi Cepat
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-1 filter-buttons">
                    <button onclick="openModal('tambah')" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-1 py-1 rounded-sm hover:from-green-600 hover:to-green-700 focus:ring-1 focus:ring-green-500/30 focus:ring-offset-2 transition-all duration-300 text-xs font-medium min-h-[28px] flex flex-col items-center justify-center shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                        <i class="fas fa-plus text-xs mb-0"></i>
                        <span class="hidden sm:inline text-xs">Tambah</span>
                        <span class="sm:hidden text-xs">Tambah</span>
                    </button>
                    <a href="{{ route('admin.produk.export') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-1 py-1 rounded-sm hover:from-blue-600 hover:to-blue-700 focus:ring-1 focus:ring-blue-500/30 focus:ring-offset-2 transition-all duration-300 text-xs font-medium min-h-[28px] flex flex-col items-center justify-center shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                        <i class="fas fa-download text-xs mb-0"></i>
                        <span class="hidden sm:inline text-xs">Download</span>
                        <span class="sm:hidden text-xs">Download</span>
                    </a>
                    <button onclick="openImportModal()" class="bg-gradient-to-r from-purple-500 to-purple-600 text-white px-1 py-1 rounded-sm hover:from-purple-600 hover:to-purple-700 focus:ring-1 focus:ring-purple-500/30 focus:ring-offset-2 transition-all duration-300 text-xs font-medium min-h-[28px] flex flex-col items-center justify-center shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                        <i class="fas fa-upload text-xs mb-0"></i>
                        <span class="hidden sm:inline text-xs">Upload</span>
                        <span class="sm:hidden text-xs">Upload</span>
                    </button>
                    <button onclick="openResetModal()" class="bg-gradient-to-r from-red-500 to-red-600 text-white px-1 py-1 rounded-sm hover:from-red-600 hover:to-red-700 focus:ring-1 focus:ring-red-500/30 focus:ring-offset-2 transition-all duration-300 text-xs font-medium min-h-[28px] flex flex-col items-center justify-center shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                        <i class="fas fa-trash text-xs mb-0"></i>
                        <span class="hidden sm:inline text-xs">Reset</span>
                        <span class="sm:hidden text-xs">Reset</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Flash Success --}}
        @if(session('success'))
            <div
                x-data="{ show: true }"
                x-show="show"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform scale-95"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-95"
                x-init="setTimeout(() => show = false, 5000)"
                class="mb-8 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-2xl p-6 shadow-lg backdrop-blur-sm"
            >
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-check-circle text-white text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-base font-semibold text-green-800">Berhasil!</h4>
                            <p class="text-green-700 text-sm">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="show = false"
                        class="text-green-500 hover:text-green-700 hover:bg-green-100 p-3 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                    >
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>
        @endif

        {{-- Responsive Table/Card Layout --}}
        {{-- Desktop Table View --}}
        <div class="hidden lg:block">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden table-container">
                <div class="overflow-x-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-hashtag text-blue-500"></i>
                                        <span>No</span>
                                    </div>
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-box text-green-500"></i>
                                        <span>Nama Produk</span>
                                    </div>
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-tags text-purple-500"></i>
                                        <span>Harga & Satuan</span>
                                    </div>
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center justify-center space-x-1">
                                        <i class="fas fa-info-circle text-orange-500"></i>
                                        <span>Status</span>
                                    </div>
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center justify-center space-x-1">
                                        <i class="fas fa-cogs text-red-500"></i>
                                        <span>Aksi</span>
                                    </div>
                                </th>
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
                            <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 transition-all duration-300 group">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-5 h-5 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center shadow-sm">
                                            <span class="text-white text-xs font-bold">{{ $index + 1 }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-6 h-6 bg-gradient-to-br from-green-400 to-green-600 rounded-md flex items-center justify-center shadow-sm">
                                            <i class="fas fa-box text-white text-xs"></i>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900 group-hover:text-blue-600 transition-colors duration-200">{{ $item->nama }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="space-y-1">
                                        @foreach ($item->hargaKategori as $harga)
                                            <div class="flex items-center justify-between bg-gradient-to-r from-gray-50 to-blue-50 rounded-md px-2 py-1 border border-gray-100 shadow-sm">
                                                <span class="text-sm font-medium text-gray-900">Rp {{ number_format($harga->harga, 0, ',', '.') }}</span>
                                                <span class="text-xs bg-gradient-to-r from-blue-100 to-purple-100 text-blue-800 px-1 py-0.5 rounded-full font-medium border border-blue-200 shadow-sm">{{ $harga->kategori }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    @if($item->status === 'tersedia')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gradient-to-r from-green-100 to-emerald-100 text-green-800 border border-green-200 shadow-sm">
                                            <i class="fas fa-check-circle mr-1 text-green-600"></i>Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gradient-to-r from-red-100 to-pink-100 text-red-800 border border-red-200 shadow-sm">
                                            <i class="fas fa-times-circle mr-1 text-red-600"></i>Tidak Tersedia
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    <div class="flex justify-center items-center space-x-2">
                                        <button
                                            onclick='openModal("edit", {!! $produkJson !!})'
                                            class="flex items-center justify-center w-8 h-8 bg-gradient-to-r from-yellow-400 to-yellow-500 text-white rounded-md hover:from-yellow-500 hover:to-yellow-600 focus:ring-1 focus:ring-yellow-500/30 focus:ring-offset-2 transition-all duration-300 shadow-sm hover:shadow-md transform hover:-translate-y-0.5"
                                            title="Edit Produk"
                                        >
                                            <i class="fas fa-edit text-xs"></i>
                                        </button>
                                        <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="button"
                                                onclick="confirmDelete('{{ route('admin.produk.destroy', $item->id) }}')"
                                                class="flex items-center justify-center w-8 h-8 bg-gradient-to-r from-red-400 to-red-500 text-white rounded-md hover:from-red-500 hover:to-red-600 focus:ring-1 focus:ring-red-500/30 focus:ring-offset-2 transition-all duration-300 shadow-sm hover:shadow-md transform hover:-translate-y-0.5"
                                                title="Hapus Produk"
                                            >
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Mobile/Tablet Card View --}}
        <div class="lg:hidden">
            {{-- Tablet View (md to lg) --}}
            <div class="hidden md:block lg:hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden table-container">
                    <div class="overflow-x-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-hashtag text-blue-500"></i>
                                            <span>No</span>
                                        </div>
                                    </th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-box text-green-500"></i>
                                            <span>Produk</span>
                                        </div>
                                    </th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-tags text-purple-500"></i>
                                            <span>Harga</span>
                                        </div>
                                    </th>
                                    <th class="px-3 py-2 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">
                                        <div class="flex items-center justify-center space-x-1">
                                            <i class="fas fa-info-circle text-orange-500"></i>
                                            <span>Status</span>
                                        </div>
                                    </th>
                                    <th class="px-3 py-2 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">
                                        <div class="flex items-center justify-center space-x-1">
                                            <i class="fas fa-cogs text-red-500"></i>
                                            <span>Aksi</span>
                                        </div>
                                    </th>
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
                                <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 transition-all duration-300 group">
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <div class="flex items-center space-x-1">
                                            <div class="w-4 h-4 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center shadow-sm">
                                                <span class="text-white text-xs font-bold">{{ $index + 1 }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <div class="flex items-center space-x-1">
                                            <div class="w-5 h-5 bg-gradient-to-br from-green-400 to-green-600 rounded-md flex items-center justify-center shadow-sm">
                                                <i class="fas fa-box text-white text-xs"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900 group-hover:text-blue-600 transition-colors duration-200">{{ $item->nama }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="space-y-1">
                                            @foreach ($item->hargaKategori as $harga)
                                                <div class="flex items-center justify-between bg-gradient-to-r from-gray-50 to-blue-50 rounded-md px-2 py-1 border border-gray-100 shadow-sm">
                                                    <span class="text-sm font-medium text-gray-900">Rp {{ number_format($harga->harga, 0, ',', '.') }}</span>
                                                    <span class="text-xs bg-gradient-to-r from-blue-100 to-purple-100 text-blue-800 px-1 py-0.5 rounded-full font-medium border border-blue-200 shadow-sm">{{ $harga->kategori }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap text-center">
                                        @if($item->status === 'tersedia')
                                            <span class="inline-flex items-center px-1 py-0.5 rounded-full text-xs font-medium bg-gradient-to-r from-green-100 to-emerald-100 text-green-800 border border-green-200 shadow-sm">
                                                <i class="fas fa-check-circle mr-1 text-green-600"></i>Tersedia
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-1 py-0.5 rounded-full text-xs font-medium bg-gradient-to-r from-red-100 to-pink-100 text-red-800 border border-red-200 shadow-sm">
                                                <i class="fas fa-times-circle mr-1 text-red-600"></i>Tidak Tersedia
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap text-center">
                                        <div class="flex justify-center items-center space-x-2">
                                            <button
                                                onclick='openModal("edit", {!! $produkJson !!})'
                                                class="flex items-center justify-center w-7 h-7 bg-gradient-to-r from-yellow-400 to-yellow-500 text-white rounded-md hover:from-yellow-500 hover:to-yellow-600 focus:ring-1 focus:ring-yellow-500/30 focus:ring-offset-2 transition-all duration-300 shadow-sm hover:shadow-md transform hover:-translate-y-0.5"
                                                title="Edit Produk"
                                            >
                                                <i class="fas fa-edit text-xs"></i>
                                            </button>
                                            <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="button"
                                                    onclick="confirmDelete('{{ route('admin.produk.destroy', $item->id) }}')"
                                                    class="flex items-center justify-center w-7 h-7 bg-gradient-to-r from-red-400 to-red-500 text-white rounded-md hover:from-red-500 hover:to-red-600 focus:ring-1 focus:ring-red-500/30 focus:ring-offset-2 transition-all duration-300 shadow-sm hover:shadow-md transform hover:-translate-y-0.5"
                                                    title="Hapus Produk"
                                                >
                                                    <i class="fas fa-trash text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Mobile Card View (sm and below) --}}
            <div class="md:hidden space-y-3">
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
                <div class="bg-white border-2 border-blue-600 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
                    {{-- Card Header --}}
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b-2 border-blue-600 p-3 text-gray-800">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2 flex-1 min-w-0">
                                <div class="w-6 h-6 bg-blue-600 rounded-lg flex items-center justify-center text-xs font-bold text-white shadow-sm">
                                    {{ $index + 1 }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-bold text-sm text-gray-900 truncate leading-tight">{{ $item->nama }}</h3>
                                    <div class="flex items-center mt-0.5">
                                        <i class="fas fa-box mr-1 text-gray-600 text-xs"></i>
                                        <span class="text-gray-600 text-xs font-medium">Produk</span>
                                    </div>
                                </div>
                            </div>
                            @if($item->status === 'tersedia')
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-300">
                                    <i class="fas fa-check-circle mr-1 text-xs"></i>Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-300">
                                    <i class="fas fa-times-circle mr-1 text-xs"></i>Tidak Tersedia
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Card Body --}}
                    <div class="p-3 space-y-3">
                        {{-- Price Information --}}
                        <div>
                            <h4 class="text-sm font-semibold text-gray-800 mb-2 flex items-center">
                                <i class="fas fa-tags mr-2 text-gray-600"></i>
                                Daftar Harga & Satuan
                            </h4>
                            <div class="space-y-2">
                                @foreach ($item->hargaKategori as $harga)
                                    <div class="flex items-center justify-between bg-gray-50 rounded-lg px-3 py-2 border border-gray-200">
                                        <div class="flex items-center space-x-2 min-w-0 flex-1">
                                            <div class="w-5 h-5 bg-blue-600 rounded-md flex items-center justify-center shadow-sm flex-shrink-0">
                                                <i class="fas fa-money-bill text-white text-xs"></i>
                                            </div>
                                            <span class="text-sm font-bold text-gray-900">Rp {{ number_format($harga->harga, 0, ',', '.') }}</span>
                                        </div>
                                        <span class="text-xs bg-gray-200 text-gray-800 px-2 py-1 rounded-full font-medium border border-gray-300 whitespace-nowrap flex-shrink-0">{{ $harga->kategori }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center justify-center pt-1 border-t border-gray-200" style="gap: 6px;">
                            <button
                                onclick='openModal("edit", {!! $produkJson !!})'
                                class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600 focus:ring-1 focus:ring-yellow-500/30 focus:ring-offset-1 transition-all duration-300 font-medium flex items-center justify-center shadow-sm text-xs"
                                style="width: 55px; height: 24px;"
                            >
                                <i class="fas fa-edit mr-1 text-xs"></i>Edit
                            </button>
                            <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="button"
                                    onclick="confirmDelete('{{ route('admin.produk.destroy', $item->id) }}')"
                                    class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700 focus:ring-1 focus:ring-red-500/30 focus:ring-offset-1 transition-all duration-300 font-medium flex items-center justify-center shadow-sm text-xs"
                                    style="width: 55px; height: 24px;"
                                >
                                    <i class="fas fa-trash mr-1 text-xs"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pagination-mobile">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center shadow-lg">
                            <i class="fas fa-list-ol text-white text-base"></i>
                        </div>
                        <div>
                            <h4 class="text-base font-semibold text-gray-800">Navigasi Data</h4>
                            <p class="text-xs text-gray-600">
                                Menampilkan <span class="font-bold text-blue-600">{{ $produk->firstItem() }}</span> -
                                <span class="font-bold text-blue-600">{{ $produk->lastItem() }}</span> dari
                                <span class="font-bold text-purple-600">{{ $produk->total() }}</span> produk
                            </p>
                        </div>
                    </div>
                    <div class="flex justify-center">
                        <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-lg p-1 border border-gray-100">
                            {{ $produk->withQueryString()->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Form Produk --}}
<div id="modalProduk" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-1 sm:p-2 lg:p-3">
    <div class="bg-white rounded-lg sm:rounded-xl lg:rounded-2xl shadow-2xl w-full mx-1 sm:mx-2 lg:mx-3 max-w-3xl sm:max-w-2xl lg:max-w-xl xl:max-w-2xl max-h-[90vh] sm:max-h-[85vh] lg:max-h-[80vh] transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
        {{-- Modal Header --}}
        <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 text-white p-2 sm:p-3 lg:p-4 rounded-t-lg sm:rounded-t-xl lg:rounded-t-2xl">
            <div class="flex items-center justify-between gap-1 sm:gap-2 lg:gap-3">
                <div class="flex items-center space-x-1 sm:space-x-2 lg:space-x-3 min-w-0 flex-1">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 bg-white/20 backdrop-blur-sm rounded-md sm:rounded-lg lg:rounded-xl flex items-center justify-center shadow-lg flex-shrink-0">
                        <i class="fas fa-box text-white text-sm sm:text-base lg:text-lg"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 id="modalTitle" class="text-base sm:text-lg lg:text-xl font-bold truncate leading-tight">Tambah Produk</h2>
                        <p class="text-blue-100 text-xs sm:text-sm lg:text-base mt-0.5 hidden sm:block">Kelola data produk dengan mudah</p>
                    </div>
                </div>
                <button type="button" onclick="hideModal()" class="text-white hover:text-gray-200 hover:bg-white/20 transition-all duration-200 p-1 sm:p-2 lg:p-3 rounded-md sm:rounded-lg lg:rounded-xl flex-shrink-0 touch-target min-w-[40px] min-h-[40px] sm:min-w-[44px] sm:min-h-[44px] flex items-center justify-center">
                    <i class="fas fa-times text-base sm:text-lg lg:text-xl"></i>
                </button>
            </div>
        </div>

        {{-- Modal Body --}}
        <div class="p-2 sm:p-3 lg:p-4">
            <form id="formProduk" method="POST" action="{{ route('admin.produk.store') }}">
                @csrf
                <input type="hidden" name="_method" id="methodField">
                <input type="hidden" name="id" id="produkId">

                <div class="space-y-3 sm:space-y-4 lg:space-y-5">
                    {{-- Nama Produk --}}
                    <div class="form-group">
                        <label for="nama" class="block text-sm sm:text-base lg:text-lg font-bold text-gray-800 mb-1 sm:mb-2">
                            <i class="fas fa-tag mr-1 sm:mr-2 text-blue-500 text-sm sm:text-base"></i>Nama Produk
                        </label>
                        <div class="relative">
                            <input
                                type="text"
                                name="nama"
                                id="nama"
                                class="w-full pl-8 sm:pl-10 pr-3 py-2 sm:py-3 border-2 border-gray-200 rounded-md sm:rounded-lg focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 bg-gray-50 focus:bg-white shadow-sm text-sm sm:text-base mobile-input touch-target min-h-[44px] sm:min-h-[48px]"
                                placeholder="Masukkan nama produk..."
                                required
                                oninput="capitalizeFirstLetter(this)"
                            >
                            <i class="fas fa-tag absolute left-2 sm:left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm sm:text-base"></i>
                        </div>
                    </div>

                    {{-- Harga Kategori Container --}}
                    <div class="form-group">
                        <label class="block text-xs sm:text-sm lg:text-base font-semibold text-gray-700 mb-1 sm:mb-2">
                            <i class="fas fa-tags mr-1 sm:mr-2 text-green-500 text-xs sm:text-sm"></i>Daftar Harga & Satuan
                        </label>
                        <div id="hargaKategoriContainer" class="space-y-2 sm:space-y-3 max-h-48 sm:max-h-60 overflow-y-auto scrollbar-thin scrollbar-thumb-blue-300 scrollbar-track-blue-50 border-2 border-blue-100 rounded-md sm:rounded-lg p-2 sm:p-3 bg-gradient-to-br from-blue-50 to-indigo-50"></div>

                        <button
                            type="button"
                            onclick="tambahHargaKategoriRow()"
                            class="w-full mt-2 sm:mt-3 bg-green-50 border-2 border-dashed border-green-300 text-green-700 px-2 sm:px-3 py-1 sm:py-2 rounded-md sm:rounded-lg hover:bg-green-100 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 flex items-center justify-center touch-target min-h-[40px] sm:min-h-[44px]"
                        >
                            <i class="fas fa-plus mr-1 sm:mr-2 text-xs sm:text-sm"></i>
                            <span class="text-xs sm:text-sm font-medium">Tambah Harga & Satuan</span>
                        </button>
                    </div>

                    {{-- Status Produk --}}
                    <div class="form-group">
                        <label for="status" class="block text-xs sm:text-sm lg:text-base font-semibold text-gray-700 mb-1">
                            <i class="fas fa-info-circle mr-1 sm:mr-2 text-purple-500 text-xs sm:text-sm"></i>Status Produk
                        </label>
                        <select
                            name="status"
                            id="status"
                            class="w-full px-2 sm:px-3 py-1 sm:py-2 border-2 border-gray-300 rounded-md sm:rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent bg-white transition-all duration-200 touch-target min-h-[40px] sm:min-h-[44px] text-sm sm:text-base"
                            required
                        >
                            <option value="tersedia">✅ Tersedia</option>
                            <option value="tidak tersedia">❌ Tidak Tersedia</option>
                        </select>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="flex flex-col-reverse sm:flex-row gap-2 sm:gap-3 mt-4 sm:mt-5 pt-3 sm:pt-4 border-t-2 border-gray-100">
                    <button
                        type="button"
                        onclick="hideModal()"
                        class="flex-1 sm:flex-none bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 px-3 sm:px-4 py-2 sm:py-3 rounded-md sm:rounded-lg hover:from-gray-200 hover:to-gray-300 focus:ring-4 focus:ring-gray-500/30 focus:ring-offset-2 transition-all duration-300 font-semibold text-sm sm:text-base shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 touch-target min-h-[44px] sm:min-h-[48px] flex items-center justify-center"
                    >
                        <i class="fas fa-times mr-1 sm:mr-2 text-sm"></i>Batal
                    </button>
                    <button
                        type="submit"
                        class="flex-1 sm:flex-none bg-gradient-to-r from-blue-600 to-purple-600 text-white px-3 sm:px-4 py-2 sm:py-3 rounded-md sm:rounded-lg hover:from-blue-700 hover:to-purple-700 focus:ring-4 focus:ring-blue-500/30 focus:ring-offset-2 transition-all duration-300 font-semibold text-sm sm:text-base shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 touch-target min-h-[44px] sm:min-h-[48px] flex items-center justify-center"
                    >
                        <i class="fas fa-save mr-1 sm:mr-2 text-sm"></i>Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>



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



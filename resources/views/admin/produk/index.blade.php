@extends('layouts.admin')

@section('content')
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

        // Add modal-open class to body and prevent scroll
        document.body.classList.add('modal-open');
        document.body.style.overflow = 'hidden';

        form.reset();
        container.innerHTML = '';

        if (mode === 'tambah') {
            modalTitle.innerHTML = '<i class="fas fa-plus mr-1 sm:mr-2 text-sm sm:text-base"></i>Tambah Produk';
            form.action = "{{ route('admin.produk.store') }}";
            methodField.value = 'POST';
            statusInput.value = 'tersedia';
        } else {
            modalTitle.innerHTML = '<i class="fas fa-edit mr-1 sm:mr-2 text-sm sm:text-base"></i>Edit Produk';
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

    // Override the openModal function to use the new animation
    const originalOpenModal = openModal;
    openModal = function(mode, produk = null) {
        originalOpenModal(mode, produk);
        // showModal() will be called automatically by the original function
    };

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

    <style>
        /* Custom scrollbar for webkit browsers */
        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }
        .scrollbar-thin::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }
        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Smooth transitions */
        * {
            transition: all 0.3s ease;
        }

        /* Base responsive styles */
        .container {
            padding-left: 1rem;
            padding-right: 1rem;
            width: 100%;
            margin: 0 auto;
        }

        /* Large screens (lg and up) - Desktop */
        @media (min-width: 1024px) {
            .container {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }

        /* Table container consistency */
        .table-container {
            width: 100%;
        }

        /* Medium screens (md to lg) - Tablet */
        @media (min-width: 768px) and (max-width: 1023px) {
            .container {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            /* Compact table for tablets */
            .table-tablet-compact th,
            .table-tablet-compact td {
                padding: 0.5rem 0.75rem;
                font-size: 0.875rem;
            }

            /* Better spacing for tablet cards */
            .tablet-card {
                margin-bottom: 0.75rem;
            }
        }

        /* Small screens (sm and below) - Mobile */
        @media (max-width: 767px) {
            .container {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }

            /* Mobile card improvements */
            .mobile-card {
                margin-bottom: 0.75rem;
                border-radius: 1rem;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            .mobile-card-compact {
                padding: 0.75rem;
            }

            .mobile-card-header {
                padding: 1rem;
            }

            .mobile-card-body {
                padding: 1rem;
            }

            /* Mobile button improvements */
            .mobile-button {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
                min-height: 2.5rem;
                border-radius: 0.75rem;
            }

            /* Mobile text improvements */
            .mobile-text-sm {
                font-size: 0.875rem;
            }

            .mobile-text-xs {
                font-size: 0.75rem;
            }

            /* Enhanced mobile card styling */
            .mobile-card-enhanced {
                border-radius: 1.25rem;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .mobile-card-enhanced:hover {
                transform: translateY(-2px) scale(1.01);
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            }

            /* Mobile gradient enhancements */
            .mobile-gradient-header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
                position: relative;
                overflow: hidden;
            }

            .mobile-gradient-header::before {
                content: '';
                position: absolute;
                top: -50%;
                right: -50%;
                width: 100%;
                height: 100%;
                background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
                transform: rotate(45deg);
            }

            /* Mobile price styling */
            .mobile-price-enhanced {
                background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
                border-radius: 0.75rem;
                padding: 0.75rem 1rem;
                box-shadow: 0 2px 8px rgba(240, 147, 251, 0.3);
            }

            /* Mobile action buttons */
            .mobile-action-enhanced {
                background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
                border-radius: 0.75rem;
                font-weight: 600;
                min-height: 2.75rem;
                box-shadow: 0 4px 12px rgba(79, 172, 254, 0.3);
            }

            .mobile-action-enhanced:hover {
                transform: translateY(-1px);
                box-shadow: 0 6px 20px rgba(79, 172, 254, 0.4);
            }
        }

        /* Extra small screens */
        @media (max-width: 480px) {
            .container {
                padding-left: 0.25rem;
                padding-right: 0.25rem;
            }

            /* Stack elements vertically if needed */
            .mobile-stack {
                flex-direction: column;
            }

            /* Reduce padding further */
            .mobile-compact {
                padding: 0.5rem;
            }

            /* Extra compact mobile cards */
            .mobile-card-compact {
                padding: 0.375rem;
            }

            .mobile-card-header {
                padding: 0.5rem;
            }

            .mobile-card-body {
                padding: 0.5rem;
            }
        }

        /* Ensure proper text wrapping */
        .text-wrap {
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        /* Responsive filter section */
        @media (max-width: 768px) {
            .filter-grid {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }

            .filter-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }

            .filter-buttons button,
            .filter-buttons a {
                width: 100%;
                justify-content: center;
                padding: 0.5rem;
            }
        }

        /* Responsive action buttons */
        @media (max-width: 768px) {
            .action-buttons-grid {
                grid-template-columns: 1fr 1fr;
                gap: 0.5rem;
            }

            .action-button {
                padding: 0.5rem;
                font-size: 0.75rem;
            }
        }

        /* Responsive table for mobile */
        @media (max-width: 767px) {
            .table-mobile {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
                -webkit-overflow-scrolling: touch;
            }

            .table-mobile thead,
            .table-mobile tbody,
            .table-mobile th,
            .table-mobile td,
            .table-mobile tr {
                display: block;
            }

            .table-mobile thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            .table-mobile tr {
                border: 1px solid #e5e7eb;
                border-radius: 0.5rem;
                margin-bottom: 0.5rem;
                padding: 0.5rem;
                background: white;
            }

            .table-mobile td {
                border: none;
                border-bottom: 1px solid #f3f4f6;
                position: relative;
                padding: 0.25rem 0 0.25rem 35%;
                text-align: left;
                min-height: 2rem;
                display: flex;
                align-items: center;
            }

            .table-mobile td:before {
                content: attr(data-label) ": ";
                position: absolute;
                left: 0;
                width: 30%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: bold;
                color: #6b7280;
                font-size: 0.75rem;
            }

            .table-mobile td:last-child {
                border-bottom: none;
            }
        }

        /* Improve text readability on small screens */
        @media (max-width: 480px) {
            .text-xs {
                font-size: 0.75rem;
            }

            .text-sm {
                font-size: 0.875rem;
            }

            .text-base {
                font-size: 1rem;
            }

            .text-lg {
                font-size: 1.125rem;
            }
        }

        /* Better spacing for mobile forms */
        @media (max-width: 768px) {
            .mobile-form-spacing {
                margin-bottom: 0.75rem;
            }

            .mobile-input {
                font-size: 16px; /* Prevents zoom on iOS */
            }
        }

        /* Compact modal improvements */
        @media (max-width: 768px) {
            .modal-mobile {
                margin: 0.25rem;
                max-height: 95vh;
                border-radius: 0.5rem;
            }

            .modal-mobile .modal-content {
                max-height: 90vh;
                overflow-y: auto;
            }

            /* Enhanced compact modal responsiveness */
            #modalProduk {
                align-items: flex-start;
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
            }

            #modalContent {
                max-height: 90vh;
                border-radius: 0.75rem;
                margin: 0 0.25rem;
            }

            /* Better modal backdrop */
            #modalProduk.hidden {
                display: none;
            }

            #modalProduk:not(.hidden) {
                display: flex;
            }
        }

        /* Enhanced modal animations */
        #modalContent {
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-20px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Improved scrollbar for modal */
        #modalContent::-webkit-scrollbar {
            width: 4px;
        }

        #modalContent::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 2px;
        }

        #modalContent::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 2px;
        }

        #modalContent::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Compact touch targets */
        .touch-target {
            min-height: 40px;
            min-width: 40px;
        }

        @media (max-width: 768px) {
            .touch-target {
                min-height: 44px;
                min-width: 44px;
            }

            button, .btn {
                min-height: 44px;
                padding: 0.375rem 0.75rem;
            }

            /* Compact mobile input improvements */
            .mobile-input {
                font-size: 16px; /* Prevents zoom on iOS */
                border-radius: 0.5rem;
            }

            /* Compact modal form spacing */
            .modal-form-section {
                margin-bottom: 0.75rem;
            }

            /* Compact modal header on mobile */
            .modal-header-mobile {
                padding: 0.75rem;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            }

            /* Compact modal body spacing */
            .modal-body-mobile {
                padding: 0.75rem;
            }

            /* Compact button layout in modal */
            .modal-buttons-mobile {
                flex-direction: column;
                gap: 0.5rem;
            }

            .modal-buttons-mobile button {
                width: 100%;
                justify-content: center;
            }
        }

        /* Enhanced compact responsive utilities */
        @media (max-width: 480px) {
            /* Extra compact modal */
            #modalContent {
                margin: 0 0.125rem;
                border-radius: 0.5rem;
            }

            .modal-header-mobile {
                padding: 0.5rem;
            }

            .modal-body-mobile {
                padding: 0.5rem;
            }

            /* Stack modal elements vertically */
            .modal-stack-mobile {
                flex-direction: column;
                gap: 0.375rem;
            }

            /* Compact modal buttons */
            .modal-compact-button {
                padding: 0.375rem 0.5rem;
                font-size: 0.75rem;
                min-height: 2.25rem;
            }

            /* Compact form elements */
            .modal-form-compact {
                gap: 0.5rem;
            }

            /* Compact input fields */
            .input-compact {
                padding: 0.375rem 0.5rem;
                font-size: 0.875rem;
                border-radius: 0.375rem;
            }

            /* Compact labels */
            .label-compact {
                font-size: 0.75rem;
                margin-bottom: 0.25rem;
            }
        }

        /* Ultra-compact for very small screens */
        @media (max-width: 360px) {
            #modalContent {
                margin: 0 0.0625rem;
                border-radius: 0.375rem;
            }

            .modal-header-mobile {
                padding: 0.375rem;
            }

            .modal-body-mobile {
                padding: 0.375rem;
            }

            .modal-compact-button {
                padding: 0.25rem 0.375rem;
                font-size: 0.6875rem;
                min-height: 2rem;
            }

            .input-compact {
                padding: 0.25rem 0.375rem;
                font-size: 0.8125rem;
                border-radius: 0.25rem;
            }

            .label-compact {
                font-size: 0.6875rem;
                margin-bottom: 0.1875rem;
            }
        }

        /* Smooth scrolling for modal content */
        #modalContent {
            scroll-behavior: smooth;
        }

        /* Enhanced focus states for accessibility */
        .touch-target:focus,
        .mobile-input:focus,
        button:focus,
        input:focus,
        select:focus {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }

        /* Responsive pagination */
        @media (max-width: 768px) {
            .pagination-mobile {
                flex-direction: column;
                gap: 0.5rem;
            }

            .pagination-mobile .pagination {
                justify-content: center;
            }
        }

        /* Enhanced Modal Responsiveness */
        @media (max-width: 768px) {
            /* Modal container improvements for mobile */
            #modalProduk {
                align-items: center;
                padding: 0.25rem;
                background: rgba(0, 0, 0, 0.7);
            }

            #modalContent {
                margin: 0.25rem;
                max-height: 90vh;
                border-radius: 0.75rem;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
                overflow: visible;
            }

            /* Modal header mobile enhancements */
            .modal-header-mobile {
                padding: 0.75rem 1rem;
                border-radius: 0.75rem 0.75rem 0 0;
            }

            /* Modal body mobile improvements */
            .modal-body-mobile {
                padding: 1rem;
            }

            /* Form groups mobile spacing */
            .form-group {
                margin-bottom: 1.25rem;
            }

            /* Enhanced input styling for mobile */
            .mobile-input-enhanced {
                font-size: 16px; /* Prevents zoom on iOS */
                border-radius: 0.5rem;
                padding: 0.75rem 0.875rem;
                border-width: 2px;
                transition: all 0.2s ease;
            }

            .mobile-input-enhanced:focus {
                border-color: #3b82f6;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
                transform: translateY(-1px);
            }

            /* Mobile select enhancements */
            .mobile-select-enhanced {
                font-size: 16px;
                padding: 0.75rem 0.875rem;
                border-radius: 0.5rem;
                border-width: 2px;
                background-position: right 0.5rem center;
                min-height: 2.75rem;
            }

            /* Mobile button enhancements */
            .mobile-button-enhanced {
                padding: 0.75rem 1.25rem;
                font-size: 0.875rem;
                font-weight: 600;
                border-radius: 0.5rem;
                min-height: 2.75rem;
                transition: all 0.2s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 0.375rem;
            }

            .mobile-button-enhanced:hover {
                transform: translateY(-1px);
            }

            .mobile-button-enhanced:active {
                transform: translateY(0);
            }

            /* Price category container mobile */
            #hargaKategoriContainer {
                max-height: 12rem;
                padding: 0.5rem;
                border-radius: 0.5rem;
                background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
                border: 2px solid #bfdbfe;
                box-shadow: inset 0 1px 3px rgba(59, 130, 246, 0.1);
            }

            #hargaKategoriContainer::-webkit-scrollbar {
                width: 6px;
            }

            #hargaKategoriContainer::-webkit-scrollbar-track {
                background: #dbeafe;
                border-radius: 3px;
            }

            #hargaKategoriContainer::-webkit-scrollbar-thumb {
                background: #3b82f6;
                border-radius: 3px;
                border: 1px solid #dbeafe;
            }

            #hargaKategoriContainer::-webkit-scrollbar-thumb:hover {
                background: #2563eb;
            }

            /* Mobile touch targets */
            .mobile-touch-target {
                min-height: 40px;
                min-width: 40px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* Mobile icon sizing */
            .mobile-icon-sm {
                width: 0.875rem;
                height: 0.875rem;
            }

            .mobile-icon-base {
                width: 1rem;
                height: 1rem;
            }

            .mobile-icon-lg {
                width: 1.125rem;
                height: 1.125rem;
            }
        }

        /* Tablet specific improvements */
        @media (min-width: 768px) and (max-width: 1023px) {
            #modalProduk {
                padding: 0.375rem;
            }

            #modalContent {
                margin: 0.375rem;
                max-height: 85vh;
                border-radius: 1rem;
            }

            .modal-header-mobile {
                padding: 1rem 1.5rem;
            }

            .modal-body-mobile {
                padding: 1.25rem 1.5rem;
            }

            .form-group {
                margin-bottom: 1.5rem;
            }

            /* Tablet input styling */
            .tablet-input-enhanced {
                font-size: 1rem;
                padding: 0.875rem 1rem;
                border-radius: 0.75rem;
                min-height: 3rem;
            }

            /* Tablet button styling */
            .tablet-button-enhanced {
                padding: 0.875rem 1.5rem;
                font-size: 1rem;
                min-height: 3.25rem;
                border-radius: 0.75rem;
            }
        }

        /* Enhanced modal animations */
        @keyframes modalSlideInMobile {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes modalSlideInTablet {
            from {
                opacity: 0;
                transform: translateY(-15px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Apply animations based on screen size */
        @media (max-width: 767px) {
            #modalContent {
                animation: modalSlideInMobile 0.25s ease-out;
            }
        }

        @media (min-width: 768px) and (max-width: 1023px) {
            #modalContent {
                animation: modalSlideInTablet 0.3s ease-out;
            }
        }

        /* Enhanced scrollbar for modal */
        #modalContent::-webkit-scrollbar {
            width: 6px;
        }

        #modalContent::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }

        #modalContent::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        #modalContent::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Mobile-first form improvements */
        @media (max-width: 767px) {
            /* Stack form elements better on mobile */
            .form-stack-mobile {
                display: flex;
                flex-direction: column;
                gap: 0.75rem;
            }

            /* Mobile form labels */
            .form-label-mobile {
                font-size: 1rem;
                font-weight: 600;
                color: #374151;
                margin-bottom: 0.5rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            /* Mobile form inputs */
            .form-input-mobile {
                width: 100%;
                padding: 0.875rem 1rem;
                border: 2px solid #d1d5db;
                border-radius: 0.75rem;
                font-size: 1rem;
                transition: all 0.2s ease;
                background: #ffffff;
            }

            .form-input-mobile:focus {
                border-color: #3b82f6;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
                outline: none;
            }

            /* Mobile form buttons */
            .form-button-mobile {
                width: 100%;
                padding: 1rem 1.5rem;
                font-size: 1rem;
                font-weight: 600;
                border-radius: 0.75rem;
                min-height: 3rem;
                transition: all 0.2s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
            }

            /* Mobile price category rows */
            .harga-row-mobile {
                background: white;
                border: 2px solid #dbeafe;
                border-radius: 0.5rem;
                padding: 0.75rem;
                margin-bottom: 0.5rem;
                box-shadow: 0 1px 3px rgba(59, 130, 246, 0.1);
                transition: all 0.2s ease;
            }

            .harga-row-mobile:hover {
                border-color: #3b82f6;
                box-shadow: 0 2px 8px rgba(59, 130, 246, 0.15);
                transform: translateY(-1px);
            }

            .harga-row-mobile input,
            .harga-row-mobile select {
                background: #fefbff;
                border: 2px solid #c7d2fe;
                border-radius: 0.375rem;
                padding: 0.5rem 0.75rem;
                font-size: 0.875rem;
                transition: all 0.2s ease;
            }

            .harga-row-mobile input:focus,
            .harga-row-mobile select:focus {
                border-color: #3b82f6;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
                background: white;
            }

            .harga-row-mobile button {
                background: #ef4444;
                color: white;
                border: none;
                border-radius: 0.375rem;
                padding: 0.375rem;
                min-height: 2rem;
                min-width: 2rem;
                transition: all 0.2s ease;
            }

            .harga-row-mobile button:hover {
                background: #dc2626;
                transform: scale(1.05);
            }
        }

        /* Improved modal backdrop */
        #modalProduk::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: -1;
        }

        /* Enhanced focus states for accessibility */
        .modal-focus-enhanced:focus {
            outline: 3px solid #3b82f6;
            outline-offset: 2px;
            box-shadow: 0 0 0 6px rgba(59, 130, 246, 0.1);
        }

        /* Mobile-specific modal utilities */
        @media (max-width: 767px) {
            /* Prevent body scroll when modal is open */
            body.modal-open {
                overflow: hidden;
                position: fixed;
                width: 100%;
                height: 100%;
            }

            /* Modal content improvements */
            #modalContent {
                position: relative;
                z-index: 50;
                overflow: visible;
            }

            /* Enhanced modal close button */
            .modal-close-enhanced {
                position: absolute;
                top: 1rem;
                right: 1rem;
                background: rgba(255, 255, 255, 0.2);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.3);
                border-radius: 50%;
                width: 2.5rem;
                height: 2.5rem;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 1.25rem;
                transition: all 0.2s ease;
            }

            .modal-close-enhanced:hover {
                background: rgba(255, 255, 255, 0.3);
                transform: scale(1.05);
            }

            /* Mobile modal title */
            .modal-title-mobile {
                font-size: 1.25rem;
                font-weight: 700;
                color: #1f2937;
                margin-bottom: 0.5rem;
                line-height: 1.3;
            }

            /* Mobile modal subtitle */
            .modal-subtitle-mobile {
                font-size: 0.875rem;
                color: #6b7280;
                line-height: 1.4;
            }
        }
    </style>

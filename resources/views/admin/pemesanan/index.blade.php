    @extends('layouts.admin')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
    <div class="container mx-auto max-w-7xl">
        {{-- Header Section --}}
        <header class="mb-4">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center shadow-lg">
                            <i class="fas fa-shopping-cart text-white text-lg"></i>
                        </div>
                        <div>
                            <a href="{{ route('admin.pemesanan.index') }}" class="inline-block">
                                <h1 class="text-xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent hover:from-blue-600 hover:to-purple-600 transition-all duration-300">
                                    Tabel Penjualan
                                </h1>
                            </a>
                            <p class="text-sm text-gray-500 flex items-center">
                                <i class="fas fa-info-circle mr-1 text-blue-400"></i>
                                Kelola data penjualan dengan mudah dan efisien
                            </p>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-100 rounded-lg px-4 py-2">
                        <div class="text-sm text-gray-600">
                            <i class="fas fa-chart-line mr-2 text-blue-500"></i>
                            Total: <span class="font-bold text-lg text-gray-800">{{ $noTransaksi->total() }}</span> transaksi
                            <span class="text-lg font-bold text-purple-800">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
                            </span>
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
                                <i class="fas fa-filter mr-2 text-green-500"></i>Metode Pembayaran
                            </label>
                            <div class="flex gap-2">
                                <select name="metode_pembayaran" class="flex-1 px-3 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-green-500/20 focus:border-green-500 text-sm bg-gray-50 focus:bg-white">
                                    <option value="">Semua Metode</option>
                                    <option value="cash" {{ request('metode_pembayaran') == 'cash' ? 'selected' : '' }}>CASH</option>
                                    <option value="qris" {{ request('metode_pembayaran') == 'qris' ? 'selected' : '' }}>QRIS</option>
                                    <option value="bon" {{ request('metode_pembayaran') == 'bon' ? 'selected' : '' }}>BON</option>
                                </select>
                                <button type="submit" class="px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 text-sm font-medium">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="{{ route('admin.pemesanan.index') }}" class="px-4 py-3 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition-all duration-300">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Statistics --}}
                    @php
                        $cashCount = 0;
                        $qrisCount = 0;
                        $bonCount = 0;
                        foreach($pemesanan as $items) {
                            $metode = strtolower($items->first()->metode_pembayaran);
                            if ($metode === 'cash') $cashCount++;
                            elseif ($metode === 'qris') $qrisCount++;
                            elseif ($metode === 'bon') $bonCount++;
                        }
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-gray-200">
                        <div class="bg-green-50 border border-green-200 rounded-lg px-4 py-3">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-money-bill-wave text-green-500"></i>
                                <div>
                                    <div class="text-xs font-medium text-green-700">CASH</div>
                                    <div class="text-lg font-bold text-green-800">{{ $cashCount }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-qrcode text-blue-500"></i>
                                <div>
                                    <div class="text-xs font-medium text-blue-700">QRIS</div>
                                    <div class="text-lg font-bold text-blue-800">{{ $qrisCount }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-receipt text-red-500"></i>
                                <div>
                                    <div class="text-xs font-medium text-red-700">BON</div>
                                    <div class="text-lg font-bold text-red-800">{{ $bonCount }}</div>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="bg-purple-50 border border-purple-200 rounded-lg px-4 py-3">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-calculator text-purple-500"></i>
                                <div>
                                    <div class="text-xs font-medium text-purple-700">Total</div>
                                    
                            </div>
                        </div> -->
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
                    <a href="{{ route('pemesanan.cetak') }}" target="_blank"
                        class="bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-3 rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-300 text-sm font-medium text-center shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                        <i class="fas fa-download mr-2"></i>Cetak PDF
                    </a>
                    <button onclick="openConfirmReset()"
                        class="bg-gradient-to-r from-red-500 to-red-600 text-white px-4 py-3 rounded-lg hover:from-red-600 hover:to-red-700 transition-all duration-300 text-sm font-medium shadow-sm hover:shadow-md transform hover:-translate-y-0.5 {{ session('laporan_dicetak') ? '' : 'opacity-50 cursor-not-allowed' }}"
                        {{ session('laporan_dicetak') ? '' : 'disabled' }}>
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
                                <th class="px-2 py-2 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-hashtag text-blue-500"></i>No
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-box text-green-500 mr-2"></i>Produk
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-calculator text-blue-600 mr-2"></i>Jumlah
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-tags text-purple-500 mr-2"></i>Harga/Satuan
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-money-bill-wave text-green-600 mr-2"></i>Total
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-credit-card text-yellow-600 mr-2"></i>Metode
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-calendar text-blue-400 mr-2"></i>Tanggal
                                </th>
                                <th class="px-6 py-4 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">
                                    <i class="fas fa-cogs text-red-500 mr-2"></i>Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($pemesanan as $no_transaksi => $items)
                                <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 transition-all duration-300">
                                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <div class="w-4 h-4 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                        {{ $loop->iteration }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <div class="space-y-1">
                                            @foreach ($items as $item)
                                                <div class="flex items-center">
                                                    <span class="text-sm font-medium text-gray-900">{{ $item->produk->nama }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <div class="space-y-1">
                                            @foreach ($items as $item)
                                                <span class="flex items-center bg-gray-100 px-2 py-1 rounded text-xs font-medium">{{ $item->jumlah }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <div class="space-y-1">
                                            @foreach ($items as $item)
                                                <div class="flex items-center justify-between bg-gray-50 rounded-lg px-3 py-2 border">
                                                    <span class="text-sm font-medium">Rp {{ number_format($item->produkHarga->harga, 0, ',', '.') }}</span>
                                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">/ {{ $item->produkHarga->kategori }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600">
                                        Rp {{ number_format($items->sum('total_harga'),0,',','.') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        @php
                                            $metode = strtolower($items->first()->metode_pembayaran);
                                        @endphp
                                        @if($metode === 'cash')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-money-bill-wave mr-1"></i>CASH
                                            </span>
                                        @elseif($metode === 'qris')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                <i class="fas fa-qrcode mr-1"></i>QRIS
                                            </span>
                                        @elseif($metode === 'bon')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-red-800">
                                                <i class="fas fa-receipt text-red-500 mr-1"></i>BON
                                            </span>
                                            @if($items->first()->keterangan_bon)
                                                <div class="text-xs px-2.5 py-0.5 rounded-full text-gray-600 mt-1">{{ $items->first()->keterangan_bon }}</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <div class="flex items-center justify-between bg-gray-50 rounded-lg px-3 py-2 border">
                                            <i class="fas fa-calendar text-gray-400 mr-2"></i>
                                            {{ $items->first()->created_at->translatedFormat('d F Y') }}
                                            <br>
                                            <span class="ml-2 text- text-xs text-gray-500">{{ $items->first()->created_at->format('H:i') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex justify-center space-x-2">
                                            <a href="{{ route('admin.pemesanan.edit', $no_transaksi) }}"
                                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-lg text-white bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 transition-all duration-300 shadow-sm hover:shadow-md transform hover:-translate-y-0.5"
                                                title="Edit Produk">
                                                <i class="fas fa-edit mr-1"></i>
                                            </a>
                                            <button onclick="openConfirm('{{ route('admin.pemesanan.destroy', $no_transaksi) }}')"
                                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-lg text-white bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 transition-all duration-300 shadow-sm hover:shadow-md transform hover:-translate-y-0.5"
                                                title="Hapus Produk">
                                                <i class="fas fa-trash mr-1"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                                            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada transaksi</h3>
                                            <p class="text-gray-500">Transaksi penjualan akan muncul di sini setelah ada data.</p>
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
                @forelse($pemesanan as $no_transaksi => $items)
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                        {{-- Header --}}
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b px-3 py-2">
                            <div class="flex items-center space-x-2">
                                <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center">
                                    <span class="text-white text-[11px] font-bold">{{ $loop->iteration }}</span>
                                </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 text-xs">Transaksi #{{ $loop->iteration }}</h3>
                                        <p class="flex items-center text-xs text-gray-600 mt-0.5">
                                            <i class="fas fa-calendar text-gray-400 mr-1"></i>
                                            {{ $items->first()->created_at->translatedFormat('d F Y') }}
                                            <span class="ml-24 text-xs text-gray-500">
                                                <i class="fas fa-clock mr-1"></i>{{ $items->first()->created_at->format('H:i') }}
                                            </span>
                                        </p>
                                    </div>
                            </div>
                        </div>

                        <div class="p-3 space-y-3">
                            {{-- Produk --}}
                            <div>
                                <h4 class="text-xs font-semibold text-gray-800 mb-2 flex items-center">
                                    <i class="fas fa-box mr-1 text-gray-600"></i>Daftar Produk
                                </h4>
                                <div class="space-y-2">
                                    @foreach($items as $item)
                                        <div class="flex items-center justify-between bg-gray-50 rounded-lg px-2 py-1.5 border">
                                            <div class="flex items-center space-x-1.5">
                                                <i class="fas fa-shopping-cart text-blue-600 text-xs"></i>
                                                <span class="font-medium text-gray-900 text-xs">{{ $item->produk->nama }}</span>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-xs font-medium">{{ $item->jumlah }} pcs</div>
                                                <div class="text-xs text-gray-600">
                                                    Rp {{ number_format($item->produkHarga->harga,0,',','.') }} / {{ $item->produkHarga->kategori }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Total Harga + Metode Pembayaran --}}
                            <div class="flex items-center justify-between border-t border-gray-200 pt-2">
                                <div>
                                    @php $metode = strtolower($items->first()->metode_pembayaran); @endphp
                                    @if($metode === 'cash')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-money-bill-wave mr-1"></i>CASH
                                        </span>
                                    @elseif($metode === 'qris')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-blue-100 text-blue-800">
                                            <i class="fas fa-qrcode mr-1"></i>QRIS
                                        </span>
                                    @elseif($metode === 'bon')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-orange-100 text-orange-800">
                                            <i class="fas fa-receipt mr-1"></i>BON
                                        </span>
                                    @endif
                                </div>
                                <div class="text-sm font-bold text-green-600">
                                    Rp {{ number_format($items->sum('total_harga'),0,',','.') }}
                                </div>
                            </div>

                            @if(strtolower($items->first()->metode_pembayaran) === 'bon' && $items->first()->keterangan_bon)
                                <div class="bg-red-50 border border-red-200 rounded-lg p-2">
                                    <h4 class="text-xs font-semibold text-red-800 mb-1 flex items-center">
                                        <i class="fas fa-info-circle mr-1"></i>Keterangan BON
                                    </h4>
                                    <p class="text-xs text-red-700">{{ $items->first()->keterangan_bon }}</p>
                                </div>
                            @endif

                            {{-- Action Buttons --}}
                            <div class="flex items-center justify-center gap-2 pt-2 border-t border-gray-200">
                                <a href="{{ route('admin.pemesanan.edit', $no_transaksi) }}"
                                class="flex-1 bg-gradient-to-r from-yellow-400 to-yellow-500 text-white px-3 py-1.5 rounded-lg hover:from-yellow-500 hover:to-yellow-600 transition-all duration-300 text-center text-xs font-medium">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                <button onclick="openConfirm('{{ route('admin.pemesanan.destroy', $no_transaksi) }}')"
                                        class="flex-1 bg-gradient-to-r from-red-500 to-red-600 text-white px-3 py-1.5 rounded-lg hover:from-red-600 hover:to-red-700 transition-all duration-300 text-xs font-medium">
                                    <i class="fas fa-trash mr-1"></i>Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-xl p-6 text-center border border-gray-200">
                        <i class="fas fa-inbox text-3xl text-gray-400 mb-3"></i>
                        <h3 class="text-base font-medium text-gray-900 mb-1">Belum ada transaksi</h3>
                        <p class="text-sm text-gray-600">Transaksi penjualan akan muncul di sini setelah ada data.</p>
                    </div>
                @endforelse
            </div>

            </main>

            {{-- Pagination --}}
            @if($noTransaksi->hasPages())
            <nav class="bg-white rounded-xl shadow-sm border border-gray-100 p-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-list-ol text-white text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-800 text-sm">Navigasi Data</h4>
                            <p class="text-xs text-gray-600">
                                Menampilkan {{ $noTransaksi->firstItem() }} - {{ $noTransaksi->lastItem() }} dari {{ $noTransaksi->total() }} transaksi
                            </p>
                        </div>
                    </div>
                    <div class="flex justify-center">
                        {{ $noTransaksi->withQueryString()->links() }}
                    </div>
                </div>
            </nav>
            @endif


</div>

{{-- Modal Konfirmasi Hapus --}}
<div id="modalConfirm" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-[9999]">
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-sm text-center">
        <p class="text-lg text-gray-800 mb-4">Yakin ingin menghapus transaksi ini?</p>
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

{{-- Modal Konfirmasi Reset --}}
<div id="modalConfirmReset" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96">
        <h2 class="text-lg font-semibold mb-4">Konfirmasi Reset Penjualan</h2>
        <form action="{{ route('admin.pemesanan.reset') }}" method="POST">
            @csrf
            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
            <input 
                type="password" 
                name="password" 
                placeholder="Masukkan password Anda"
                required
                class="border px-3 py-2 rounded w-full text-sm"
            >
            @error('password', 'reset')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" 
                    onclick="document.getElementById('modalConfirmReset').classList.add('hidden')"
                    class="bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded text-sm">
                    Batal
                </button>
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded text-sm">
                    Reset
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Script Modal --}}
<script>
    function openConfirm(actionUrl) {
        const modal = document.getElementById('modalConfirm');
        const form = document.getElementById('confirmForm');
        form.action = actionUrl;
        modal.classList.remove('hidden');
    }
    function closeConfirm() {
        document.getElementById('modalConfirm').classList.add('hidden');
    }
    function openConfirmReset() {
        if ("{{ session('laporan_dicetak') }}" != "") {
            document.getElementById('modalConfirmReset').classList.remove('hidden');
        }
    }
    function closeConfirmReset() {
        document.getElementById('modalConfirmReset').classList.add('hidden');
    }
</script>
@if ($errors->hasBag('reset') || session('showResetModal'))
    <script>
        document.getElementById('modalConfirmReset')?.classList.remove('hidden');
    </script>
@endif
@endsection

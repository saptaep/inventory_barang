@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-2 sm:p-4 lg:p-6 bg-white shadow rounded-lg">

    {{-- Header --}}
    <div class="mb-4">
        <a href="{{ route('pemesanan.index') }}">
            <h1 class="text-lg sm:text-xl md:text-2xl font-semibold hover:text-green-600 transition truncate">
                Tabel Penjualan
            </h1>
        </a>
    </div>

    {{-- Filter --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4 w-full flex-wrap">

    {{-- Filter kiri (input + select + button Cari) --}}
    <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full sm:flex-1">
        <input 
            type="text" 
            name="search" 
            placeholder="Cari nama produk..." 
            value="{{ request('search') }}"
            class="border px-3 py-2 rounded text-sm w-full sm:flex-1 min-w-0"
        >
        <select name="metode_pembayaran" 
            class="border px-3 py-2 rounded text-sm w-full sm:flex-1 min-w-0">
            <option value="">-- Semua Metode Pembayaran --</option>
            <option value="cash" {{ request('metode_pembayaran') === 'cash' ? 'selected' : '' }}>CASH</option>
            <option value="qris" {{ request('metode_pembayaran') === 'qris' ? 'selected' : '' }}>QRIS</option>
            <option value="bon" {{ request('metode_pembayaran') === 'bon' ? 'selected' : '' }}>BON</option>
        </select>
        <button type="submit" 
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm w-full sm:w-auto flex-shrink-0">
            Cari
        </button>
    </form>

    {{-- Tombol kanan (Reset + Cetak) --}}
    <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto mt-2 sm:mt-0">
        <a href="javascript:void(0)" 
            onclick="openConfirmReset()" 
            class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold px-4 py-2 rounded text-sm w-full sm:w-auto text-center
                {{ session('laporan_dicetak') ? '' : 'opacity-50 cursor-not-allowed' }}"
            @if (!session('laporan_dicetak')) disabled @endif>
            Reset Penjualan
        </a>

        <a href="{{ route('pemesanan.cetak') }}" target="_blank"
            class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded text-sm w-full sm:w-auto text-center">
            Cetak PDF
        </a>
    </div>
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

    {{-- Mobile Card View --}}
<div class="flex flex-col gap-4 sm:hidden">
    @forelse($pemesanan as $no_transaksi => $items)
        <div class="border rounded-lg p-4 shadow-sm bg-white">
            {{-- Header --}}
            <div class="flex justify-between items-center mb-2">
                <div class="font-semibold text-sm truncate">Transaksi #{{ $loop->iteration }}</div>
                <div class="text-xs text-gray-500 whitespace-nowrap">{{ $items->first()->created_at->translatedFormat('d F Y | H:i') }}</div>
            </div>

            {{-- Detail transaksi --}}
            <div class="text-sm space-y-1">
                {{-- Produk --}}
                <div class="flex justify-between">
                    <span class="font-medium">Produk :</span>
                    <span class="text-right">
                        @foreach($items as $item)
                            - {{ $item->produk->nama }} ({{ $item->jumlah }})<br>
                        @endforeach
                    </span>
                </div>

                {{-- Harga/Satuan --}}
                <div class="flex justify-between">
                    <span class="font-medium">Harga Satuan :</span>
                    <span class="text-right">
                        @foreach($items as $item)
                            - Rp {{ number_format($item->produkHarga->harga,0,',','.') }}/{{ $item->produkHarga->kategori }}<br>
                        @endforeach
                    </span>
                </div>
                {{-- Metode --}}
                <div class="flex justify-between">
                    <span class="font-medium">Metode :</span>
                    <span class="text-right">
                        {{ strtoupper($items->first()->metode_pembayaran) }}
                        @if($items->first()->metode_pembayaran === 'bon')
                            <br><small class="text-red-600">({{ $items->first()->keterangan_bon }})</small>
                        @endif
                    </span>
                </div>

                {{-- Total --}}
                <div class="flex justify-between">
                    <span class="font-medium">Total :</span>
                    <span class="font-medium text-right">Rp {{ number_format($items->sum('total_harga'),0,',','.') }}</span>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex gap-2 mt-3">
                {{-- Edit --}}
                <a href="{{ route('pemesanan.edit', $no_transaksi) }}" 
                    class="flex-1 p-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m2 0h2m-6 0h.01M4 21h16M4 17h16M4 13h16M4 9h16M4 5h4" />
                    </svg>
                </a>

                {{-- Struk --}}
                <a href="{{ route('transaksi.struk', $no_transaksi) }}" 
                    class="flex-1 p-2 bg-blue-500 text-white rounded hover:bg-blue-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18h12v4H6v-4zM6 14h12" />
                    </svg>
                </a>

                {{-- Hapus --}}
                <form action="{{ route('pemesanan.destroy', $no_transaksi) }}" method="POST" 
                    onsubmit="event.preventDefault(); openConfirm('{{ route('pemesanan.destroy', $no_transaksi) }}');" 
                    class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                        class="w-full p-2 bg-red-500 text-white rounded hover:bg-red-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </form>
            </div>


        </div>
    @empty
        <div class="text-center text-sm py-4">Belum ada transaksi.</div>
    @endforelse

{{-- Pagination Mobile --}}
    <div class="mt-4">
        {{ $noTransaksi->appends(request()->query())->links('pagination::tailwind')->with('perPage', 10) }}
    </div>
</div>

    {{-- Desktop / Tablet Table --}}
    <div class="overflow-x-auto hidden sm:block">
        <table class="min-w-full border border-gray-300 table-auto">
            <thead>
                <tr class="bg-gray-100 text-xs sm:text-sm md:text-base">
                    <th class="border px-2 py-2">#</th>
                    <th class="border px-2 py-2">Produk</th>
                    <th class="border px-2 py-2 text-left">Jumlah</th>
                    <th class="border px-2 py-2 text-left">Harga/Satuan</th>
                    <th class="border px-2 py-2 text-left">Total</th>
                    <th class="border px-2 py-2 text-left">Metode</th>
                    <th class="border px-2 py-2">Tanggal</th>
                    <th class="border px-2 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pemesanan as $no_transaksi => $items)
                    <tr class="text-xs sm:text-sm md:text-base hover:bg-gray-50 transition">
                        <td class="border px-2 py-2 text-center">{{ $loop->iteration }}</td>
                        <td class="border px-2 py-2 break-words">
                            <ul class="list-disc ml-4">
                                @foreach ($items as $item)
                                    <li>{{ $item->produk->nama }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="border px-2 py-2 break-words">
                            <ul>
                                @foreach ($items as $item)
                                    <li>{{ $item->jumlah }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="border px-2 py-2 break-words">
                            <ul>
                                @foreach ($items as $item)
                                    <li>Rp {{ number_format($item->produkHarga->harga, 0, ',', '.') }} / {{ $item->produkHarga->kategori }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="border px-2 py-2 font-semibold break-words">Rp {{ number_format($items->sum('total_harga'),0,',','.') }}</td>
                        <td class="border px-2 py-2 break-words">
                            {{ strtoupper($items->first()->metode_pembayaran) }}
                            @if($items->first()->metode_pembayaran === 'bon')
                                <br><small class="text-red-600">({{ $items->first()->keterangan_bon }})</small>
                            @endif
                        </td>
                        <td class="border px-2 py-2 text-center break-words">{{ $items->first()->created_at->translatedFormat('d F Y | H:i') }}</td>
                        <td class="border px-2 py-2 text-center">
                            <div class="flex flex-wrap justify-center gap-2">
                                <!-- Edit -->
                                <a href="{{ route('pemesanan.edit', $no_transaksi) }}" class="p-2 bg-yellow-400 text-white rounded hover:bg-yellow-500 transition flex items-center justify-center" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m2 0h2m-6 0h.01M4 21h16M4 17h16M4 13h16M4 9h16M4 5h4" />
                                    </svg>
                                </a>
                                <!-- Struk -->
                                <a href="{{ route('transaksi.struk', $no_transaksi) }}" class="p-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition flex items-center justify-center" title="Struk">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18h12v4H6v-4zM6 14h12" />
                                    </svg>
                                </a>
                                <!-- Hapus -->
                                <form action="{{ route('pemesanan.destroy', $no_transaksi) }}" method="POST" 
                                    onsubmit="event.preventDefault(); openConfirm('{{ route('pemesanan.destroy', $no_transaksi) }}');" 
                                    class="flex">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        class="p-2 bg-red-500 text-white rounded hover:bg-red-600 transition flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-sm">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination Desktop --}}
        <div class="mt-4">
            {{ $noTransaksi->appends(request()->query())->links('pagination::tailwind')->with('perPage', 10) }}
        </div>
    </div>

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
        <form action="{{ route('pemesanan.reset') }}" method="POST">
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

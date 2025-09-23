@php
    // Tentukan layout berdasarkan role user
    $layout = auth()->check() && auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app';
@endphp

@extends($layout)

@section('content')
<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-10 bg-white shadow rounded-lg">
    <a href="{{ route('laporan.produk') }}">
        <h1 class="text-xl sm:text-2xl font-semibold mb-4 hover:text-green-600 transition">
            Rekap Penjualan Produk
        </h1>
    </a>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('laporan.produk') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 text-sm">
        <div>
            <label for="tanggal" class="block mb-1 font-medium">Filter Tanggal:</label>
            <input type="date" name="tanggal" id="tanggal" value="{{ $tanggal }}" class="border rounded px-3 py-2 w-full text-sm">
        </div>
        <div class="grid grid-cols-2 gap-2">
            <div>
                <label for="jam_mulai" class="block mb-1 font-medium">Dari Jam:</label>
                <input type="time" name="jam_mulai" id="jam_mulai" value="{{ $jamMulai }}" class="border rounded px-3 py-2 w-full text-sm">
            </div>
            <div>
                <label for="jam_selesai" class="block mb-1 font-medium">Sampai Jam:</label>
                <input type="time" name="jam_selesai" id="jam_selesai" value="{{ $jamSelesai }}" class="border rounded px-3 py-2 w-full text-sm">
            </div>
        </div>
        <div class="md:col-span-2 flex items-end gap-2 flex-col sm:flex-row">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full sm:w-auto text-sm">Tampilkan</button>
            <a href="{{ route('laporan.cetak', ['tanggal'=>$tanggal,'jam_mulai'=>$jamMulai,'jam_selesai'=>$jamSelesai]) }}" target="_blank" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 w-full sm:w-auto text-sm">Cetak PDF</a>
        </div>
        @if(count($laporan))
        <div class="ml-auto text-sm text-right mt-2 sm:mt-0">
            <span class="text-gray-700 font-medium">Total Penjualan:</span><br>
            <span class="text-green-700 font-bold text-base ">Rp {{ number_format($grandTotalGrafik,0,',','.') }}</span>
        </div>
        @endif
    </form>

    {{-- Tabel Rekap --}}
    <div class="overflow-x-auto text-sm">
        <table class="min-w-full border text-left text-xs sm:text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-2 sm:px-4 py-2">Tanggal</th>
                    <th class="border px-2 sm:px-4 py-2">Nama Produk</th>
                    <th class="border px-2 sm:px-4 py-2">Harga Satuan</th>
                    <th class="border px-2 sm:px-4 py-2 text-center">Jumlah</th>
                    <th class="border px-2 sm:px-4 py-2">Metode</th> {{-- Tambahan --}}
                    <th class="border px-2 sm:px-4 py-2 text-right">Total Harga</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($laporan as $row)
            <tr>
                <td class="border px-2 sm:px-4 py-2">
                    {{ \Carbon\Carbon::parse($row->tanggal_waktu)->timezone('Asia/Jakarta')->translatedFormat('d F Y | H:i') }}
                </td>
                <td class="border px-2 sm:px-4 py-2">{{ $row->nama_produk }}</td>
                <td class="border px-2 sm:px-4 py-2">Rp {{ number_format($row->harga_satuan,0,',','.') }} / {{ $row->kategori_satuan }}</td>
                <td class="border px-2 sm:px-4 py-2 text-center">{{ $row->total_jumlah }}</td>
                <td class="border px-2 sm:px-4 py-2">{{ ucfirst($row->metode_pembayaran) }}</td> {{-- Isi metode pembayaran --}}
                <td class="border px-2 sm:px-4 py-2 text-right">Rp {{ number_format($row->total_penjualan,0,',','.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center px-4 py-4 text-gray-500">Tidak ada data penjualan pada tanggal ini.</td>
            </tr>
            @endforelse
        </tbody>
            @if(count($laporan))
            <tfoot>
                <tr class="bg-gray-100 font-semibold">
                    <td colspan="5" class="text-right py-2">Total:</td>
                    <td class="text-right px-4 py-2">Rp {{ number_format($grandTotal,0,',','.') }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    {{-- Pagination tabel penjualan --}}
    <div class="mt-6">
        {{ $laporan->withQueryString()->links('pagination::tailwind') }}
    </div>

    {{-- Grafik --}}
    @if(isset($statistikTanggal) && count($statistikTanggal))
    <div class="mt-8">
        <button onclick="toggleGrafik()" class="flex items-center gap-2 text-green-700 hover:underline text-sm">
            <span id="toggle-icon">►</span> Tampilkan Grafik Penjualan
        </button>
        <div id="grafikWrapper" class="mt-4 hidden">
            <canvas id="grafikTanggal" height="100" class="w-full max-w-4xl"></canvas>
        </div>
    </div>
    @endif

     @if(session('success'))
    <div 
        x-data="{ show: true }" 
        x-show="show" 
        x-transition.opacity.duration.500ms
        x-init="setTimeout(() => show = false, 4000)" 
        class="mb-4 flex items-center justify-between p-3 rounded-lg bg-green-100 border border-green-300 text-green-700 text-sm shadow-sm"
    >
        <span>{{ session('success') }}</span>
        <button 
            type="button"
            @click="show = false" 
            class="text-green-700 hover:text-green-900 font-bold px-2"
        >
            ✕
        </button>
    </div>
@endif


    {{-- Riwayat Cetak --}}
    @if(isset($riwayatCetak))
    <div class="mt-10">
        <div class="flex justify-between items-center mb-3">
            <h2 class="text-base sm:text-lg font-semibold">Riwayat Cetak Laporan</h2>
            {{-- Tombol buka modal reset --}}
            <button 
                type="button"
                onclick="document.getElementById('modalConfirmResetRiwayat').classList.remove('hidden')"
                class="bg-yellow-500 hover:bg-yellow-600 text-white text-center text-sm px-3 py-1 rounded disabled:opacity-50 disabled:cursor-not-allowed"
                @if(!$riwayatCetak->count()) disabled @endif
            >
                Reset Riwayat
            </button>
        </div>
        
        <div class="overflow-x-auto text-sm">
            <table class="min-w-full border text-left text-xs sm:text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-2 sm:px-4 py-2">Tanggal Cetak</th>
                        <th class="border px-2 sm:px-4 py-2">Jenis Laporan</th>
                        <th class="border px-2 sm:px-4 py-2">Filter</th>
                        <th class="border px-2 sm:px-4 py-2">User</th>
                        <th class="border px-2 sm:px-4 py-2">File</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatCetak as $r)
                    <tr>
                        <td class="border px-2 sm:px-4 py-2">{{ $r->dicetak_pada->translatedFormat('d F Y H:i') }}</td>
                        <td class="border px-2 sm:px-4 py-2 capitalize">{{ $r->jenis_laporan }}</td>
                        <td class="border px-2 sm:px-4 py-2">
                            {{ $r->tanggal_filter ?? '-' }}
                            @if($r->jam_mulai && $r->jam_selesai) ({{ $r->jam_mulai }} - {{ $r->jam_selesai }}) @endif
                        </td>
                        <td class="border px-2 sm:px-4 py-2">{{ $r->user->name ?? 'N/A' }}</td>
                        <td class="border px-2 sm:px-4 py-2 text-center">
                            @if($r->file_path)
                                <a href="{{ asset('storage/' . $r->file_path) }}" target="_blank" class="text-blue-600 hover:underline">Download</a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">
                            Tidak ada riwayat cetak laporan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination tabel riwayat cetak --}}
        <div class="mt-6">
            {{ $riwayatCetak->withQueryString()->links('pagination::tailwind') }}
        </div>
    </div>
    @endif
</div>

{{-- Modal Konfirmasi Reset Riwayat --}}
<div id="modalConfirmResetRiwayat" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96">
        <h2 class="text-lg font-semibold mb-4">Konfirmasi Reset Riwayat</h2>
        <form action="{{ route('laporan.resetRiwayat') }}" method="POST">
            @csrf
            @method('DELETE')

            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password Anda"
                required
                class="border px-3 py-2 rounded w-full text-sm @error('password','resetRiwayat') border-red-500 @enderror"
            >
            @error('password','resetRiwayat')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror

            <div class="mt-4 flex justify-end gap-2">
                <button type="button"
                    onclick="document.getElementById('modalConfirmResetRiwayat').classList.add('hidden')"
                    class="bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded text-sm">
                    Batal
                </button>
                <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded text-sm">
                    Reset
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function toggleGrafik() {
        const wrapper = document.getElementById('grafikWrapper');
        const icon = document.getElementById('toggle-icon');

        if (wrapper.classList.contains('hidden')) {
            wrapper.classList.remove('hidden');
            icon.textContent = '▼';
            if (!window.grafikSudahDibuat) {
                buatGrafikTanggal();
                window.grafikSudahDibuat = true;
            }
        } else {
            wrapper.classList.add('hidden');
            icon.textContent = '►';
        }
    }

    function buatGrafikTanggal() {
        const ctxTanggal = document.getElementById('grafikTanggal').getContext('2d');

        const tanggalLabels = {!! json_encode(
            $statistikTanggal->map(fn($t) => \Carbon\Carbon::parse($t->tanggal)->timezone('Asia/Jakarta')->format('d M Y'))
        ) !!};

        const totalPerTanggal = {!! json_encode($statistikTanggal->pluck('total')) !!};

            new Chart(ctxTanggal, {
                type: 'line',
                data: {
                    labels: tanggalLabels,
                    datasets: [{
                        label: 'Total Penjualan (Rp)',
                        data: totalPerTanggal,
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22, 163, 74, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#16a34a',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                // stepSize: 1000000, // interval 1.000.000
                                callback: function (value) {
                                    return 'Rp ' + Number(value).toLocaleString('id-ID');
                                }
                            },
                            title: {
                                display: true,
                                text: 'Total Penjualan (Rp)',
                                font: { weight: 'bold' }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Tanggal',
                                font: { weight: 'bold' }
                            }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return 'Rp ' + Number(context.raw).toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
    }
</script>
@endpush
@endsection
    @push('scripts')
    @if ($errors->hasBag('resetRiwayat') || session('showResetRiwayatModal'))
    <script>
        // Buka modal jika ada error (password salah/validasi gagal)
        document.getElementById('modalConfirmResetRiwayat')?.classList.remove('hidden');
    </script>
    @endif
    @endpush

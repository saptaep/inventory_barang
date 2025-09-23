@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-3 py-4 sm:px-4 lg:px-6">
        <!-- Header dengan gradient dan shadow -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl shadow-lg p-5 mb-6 text-white">
            <a href="{{ route('admin.transaksi.index') }}">
            <h1 class="text-lg sm:text-xl md:text-2xl font-semibold hover:text-gray-300 transition truncate">🧾 Daftar Transaksi</h1>
            </a>
        </div>

        <!-- Container Transaksi -->
        <div class="bg-white rounded-2xl shadow-lg p-3 sm:p-4 mb-6">
            <!-- Loading Skeleton (akan ditampilkan saat loading) -->
            <div id="loadingSkeleton" class="hidden space-y-4">
                @for($i = 0; $i < 3; $i++)
                    <div class="animate-pulse bg-gray-100 rounded-xl p-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-10 h-10 bg-gray-300 rounded-full"></div>
                            <div class="flex-1 space-y-2">
                                <div class="h-4 bg-gray-300 rounded w-1/3"></div>
                                <div class="h-3 bg-gray-300 rounded w-1/4"></div>
                                <div class="h-3 bg-gray-300 rounded w-1/2"></div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>

            <!-- Daftar Transaksi -->
            <div id="transactionsList" class="space-y-3 sm:space-y-4">
                @forelse($transactions as $transaction)
                    @php
                        $items = $orderItems[$transaction->no_transaksi] ?? collect();
                        $itemCount = $items->count();
                        $paymentColor = match($transaction->metode_pembayaran) {
                            'tunai' => 'bg-green-100 text-green-800 border-green-200',
                            'bon' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                            'transfer' => 'bg-blue-100 text-blue-800 border-blue-200',
                            default => 'bg-gray-100 text-gray-800 border-gray-200'
                        };
                    @endphp
                    
                    <!-- Card Transaksi yang Lebih Modern dan Responsif -->
                    <div class="transaction-card group relative bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-lg hover:border-blue-300 transition-all duration-300 cursor-pointer overflow-hidden"
                         data-transaction-id="{{ $transaction->no_transaksi }}"
                         onclick="showTransactionModal('{{ $transaction->no_transaksi }}')">
                         
                        <!-- Gradient highlight on hover -->
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        
                        <div class="relative z-10 flex items-start p-3 sm:p-4">
                            <!-- Icon dengan gradient -->
                            <div class="flex-shrink-0 w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-3 sm:mr-4 shadow-sm">
                                <span class="text-white text-sm sm:text-lg">🧾</span>
                            </div>
                            
                            <div class="flex-1 min-w-0">
                                <!-- Header dengan nomor transaksi dan metode pembayaran -->
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-2 mb-1 sm:mb-2">
                                    <h3 class="font-semibold text-gray-900 text-xs sm:text-sm md:text-base">
                                        Transaksi #{{ $transaction->no_transaksi }}
                                    </h3>
                                    <span class="text-xs px-2 py-1 rounded-full border {{ $paymentColor }} font-medium self-start sm:self-auto">
                                        {{ strtoupper($transaction->metode_pembayaran) }}
                                    </span>
                                </div>
                                
                                <!-- Tanggal transaksi -->
                                <p class="text-gray-600 text-xs mb-2 sm:mb-3">
                                    📅 {{ $transaction->created_at->translatedFormat('d M Y, H:i') }}
                                </p>
                                
                                <!-- Info jumlah item dan total -->
                                <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3 mb-2 sm:mb-3">
                                    <span class="inline-flex items-center text-xs text-gray-600 bg-gray-50 px-2 py-1 rounded-md">
                                        <span class="w-2 h-2 bg-blue-500 rounded-full mr-1"></span>
                                        {{ $itemCount }} item
                                    </span>
                                    <span class="text-xs sm:text-sm font-bold text-green-600 bg-green-50 px-2 py-1 rounded-md">
                                        Rp {{ number_format($transaction->total_transaksi, 0, ',', '.') }}
                                    </span>
                                </div>
                                
                                <!-- Daftar item produk dengan jumlah/qty -->
                                <div class="mt-1 sm:mt-2">
                                    <div class="text-xs text-gray-500 space-y-1">
                                        @foreach($items->take(2) as $item)
                                            @php
                                                $harga = 0;
                                                $kategori = 'satuan';
                                                if ($item->produkHarga) {
                                                    $harga = $item->produkHarga->harga;
                                                    $kategori = $item->produkHarga->kategori;
                                                } elseif ($item->harga) {
                                                    $harga = $item->harga;
                                                }
                                            @endphp
                                            <div class="truncate sm:whitespace-normal">
                                                • {{ $item->produk->nama }} ({{ $item->jumlah }}): Rp {{ number_format($harga, 0, ',', '.') }}/{{ $kategori }}
                                            </div>
                                        @endforeach
                                        @if($items->count() > 2)
                                            <div class="text-blue-600 font-medium text-xs sm:text-sm">
                                                +{{ $items->count() - 2 }} item lainnya...
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Arrow indicator -->
                            <div class="flex-shrink-0 ml-1 sm:ml-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Empty State yang Lebih Menarik -->
                    <div class="text-center py-12 px-4">
                        <div class="mx-auto w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                            <span class="text-2xl">📋</span>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum Ada Transaksi</h3>
                        <p class="text-gray-500 text-sm">Transaksi akan muncul di sini setelah ada pemesanan produk</p>
                    </div>
                @endforelse
            </div>
            
            <!-- Pagination yang Lebih Modern -->
            @if($transactions->count() > 0)
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-600">
                            Menampilkan {{ $transactions->firstItem() }} - {{ $transactions->lastItem() }} dari {{ $transactions->total() }} transaksi
                        </p>
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                            {{ $transactions->onEachSide(1)->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Modal Struk yang Lebih Modern -->
        <div id="transactionModal" class="fixed inset-0 z-50 hidden transition-opacity duration-300">
            <div class="fixed inset-0 bg-black bg-opacity-50" onclick="closeModal()"></div>
            
            <div class="fixed inset-0 flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg sm:max-w-2xl lg:max-w-4xl max-h-[90vh] overflow-hidden transform transition-all duration-300 scale-95 opacity-0"
                     id="modalContent">
                    <!-- Header Modal -->
                    <div class="flex items-center justify-between p-4 sm:p-6 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                        <h3 class="text-lg sm:text-xl font-bold">🧾 Detail Struk Transaksi</h3>
                        <button onclick="closeModal()" class="text-white hover:text-blue-200 transition-colors p-1 rounded-full hover:bg-blue-800">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Content Area -->
                    <div class="p-6 overflow-y-auto max-h-[70vh]" id="modalBody">
                        <!-- Content will be loaded dynamically -->
                    </div>
                    
                    <!-- Footer Modal -->
                    <div class="border-t border-gray-200 p-3 sm:p-4 bg-gray-50 flex flex-wrap gap-2 sm:gap-3">
                        <button onclick="closeModal()" class="flex-1 sm:flex-none bg-gray-600 text-white py-2 sm:py-3 px-4 sm:px-6 rounded-lg sm:rounded-xl hover:bg-gray-700 transition-colors font-medium text-sm sm:text-base">
                            Tutup
                        </button>
                        <button onclick="printReceipt()" class="flex-1 sm:flex-none bg-blue-600 text-white py-2 sm:py-3 px-4 sm:px-6 rounded-lg sm:rounded-xl hover:bg-blue-700 transition-colors font-medium hidden text-sm sm:text-base" id="printButton">
                            🖨️ Cetak Struk
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Enhanced Responsive Styles */
        @media (max-width: 640px) {
            /* Base container adjustments */
            .container {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
            
            /* Transaction card improvements */
            .transaction-card {
                padding: 0.5rem;
                margin: 0.5rem 0;
            }
            
            .transaction-card .flex.items-start {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .transaction-card .flex-shrink-0 {
                margin-bottom: 0.75rem;
            }
            
            .transaction-card .flex-1 {
                width: 100%;
            }
            
            .transaction-card h3 {
                font-size: 0.875rem;
                line-height: 1.25rem;
            }
            
            .transaction-card p {
                font-size: 0.75rem;
            }
            
            .flex-wrap.items-center.gap-4 {
                gap: 0.5rem !important;
            }
            
            .text-xs.px-2.py-1 {
                padding: 0.25rem 0.5rem;
                font-size: 0.6875rem;
            }
            
            .text-sm.px-2.py-1 {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }
            
            /* Mobile Modal Styles */
            #transactionModal .fixed.inset-0.flex.items-center.justify-center.p-4 {
                padding: 0;
                align-items: flex-end;
            }
            
            #transactionModal .w-full.max-w-4xl {
                width: 100%;
                max-width: none;
                border-radius: 1rem 1rem 0 0;
                max-height: 90vh;
                margin: 0;
            }
            
            #transactionModal .p-6 {
                padding: 0.75rem;
            }
            
            #transactionModal .max-h-\[70vh\] {
                max-height: 65vh;
            }
            
            /* Mobile-specific improvements */
            #modalContent {
                overflow: hidden;
                max-height: 90vh;
            }
            
            #modalBody {
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
                max-height: 65vh;
                padding: 0.5rem;
            }
            
            /* Enhanced grid responsiveness */
            .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-3.gap-4 {
                grid-template-columns: 1fr;
                gap: 0.5rem;
            }
            
            .bg-white.p-4.rounded-xl.shadow-sm {
                padding: 0.5rem;
            }
            
            /* Text size adjustments for mobile */
            .text-2xl {
                font-size: 1.25rem;
                line-height: 1.75rem;
            }
            
            .text-xl {
                font-size: 1.125rem;
                line-height: 1.625rem;
            }
            
            .text-lg {
                font-size: 1rem;
                line-height: 1.5rem;
            }
            
            /* Button improvements */
            .border-t.border-gray-200.p-4.bg-gray-50 {
                padding: 0.75rem;
            }
            
            .border-t.border-gray-200.p-4.bg-gray-50 button {
                font-size: 0.875rem;
                padding: 0.75rem 1rem;
            }
        }
        
        @media (max-width: 768px) and (min-width: 641px) {
            /* Tablet responsive adjustments */
            .transaction-card:hover {
                transform: none;
            }
            
            #transactionModal .fixed.inset-0.flex.items-center.justify-center.p-4 {
                padding: 1rem;
                align-items: center;
            }
            
            #transactionModal .w-full.max-w-4xl {
                max-height: 85vh;
                border-radius: 1rem;
            }
            
            #transactionModal .max-h-\[70vh\] {
                max-height: 60vh;
            }
            
            /* Tablet text adjustments */
            .transaction-card h3 {
                font-size: 0.9375rem;
            }
            
            .transaction-card p {
                font-size: 0.8125rem;
            }
        }
        
        @media (max-width: 1024px) {
            /* General mobile/tablet improvements */
            #modalBody {
                padding: 0.75rem;
            }
            
            .overflow-x-auto.rounded-2xl.shadow-sm.border.border-gray-200 {
                margin: 0 -0.5rem;
            }
            
            /* Improved table responsiveness */
            table.text-sm th,
            table.text-sm td {
                padding: 0.5rem;
                font-size: 0.8125rem;
            }
            
            table.text-sm th {
                font-size: 0.75rem;
            }
        }
        
        /* Enhanced hover effects */
        .transaction-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        /* Modal Animation */
        #transactionModal:not(.hidden) #modalContent {
            transform: scale(1);
            opacity: 1;
        }
        
        /* Prevent horizontal overflow on mobile */
        body.modal-open {
            overflow: hidden;
            position: fixed;
            width: 100%;
        }
        
        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }
            #printableReceipt, #printableReceipt * {
                visibility: visible;
            }
            #printableReceipt {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
        
        /* Enhanced touch-friendly button sizes */
        @media (max-width: 768px) {
            button {
                min-height: 48px;
                min-width: 48px;
                font-size: 0.875rem;
            }
            
            .border-t.border-gray-200.p-4.bg-gray-50 .flex-1 {
                min-height: 52px;
            }
            
            /* Improved text wrapping */
            .transaction-card h3,
            .transaction-card p {
                word-wrap: break-word;
                overflow-wrap: break-word;
            }
            
            /* Better spacing for mobile */
            .space-y-3 {
                gap: 0.75rem;
            }
            
            .space-y-4 {
                gap: 1rem;
            }
        }
        
        /* Additional mobile optimizations */
        @media (max-width: 480px) {
            .container {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            
            .transaction-card {
                padding: 0.375rem;
            }
            
            .bg-gradient-to-r.from-blue-600.to-blue-700.p-5 {
                padding: 1rem;
            }
            
            .bg-gradient-to-r.from-blue-600.to-blue-700 h1 {
                font-size: 1.125rem;
            }
            
            .bg-gradient-to-r.from-blue-600.to-blue-700 p {
                font-size: 0.75rem;
            }
            
            /* Force single column layout for very small screens */
            .flex-wrap.items-center.justify-between {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .flex-wrap.items-center.gap-4 {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>

    <script>
        let currentTransactionId = null;
        
        function showTransactionModal(transactionId) {
            currentTransactionId = transactionId;
            const modal = document.getElementById('transactionModal');
            const modalBody = document.getElementById('modalBody');
            const printButton = document.getElementById('printButton');
            
            // Sembunyikan tombol print sampai data dimuat
            printButton.classList.add('hidden');
            
            // Tampilkan skeleton loading
            modalBody.innerHTML = `
                <div class="space-y-4">
                    <div class="animate-pulse">
                        <div class="h-6 bg-gray-200 rounded w-1/3 mb-4"></div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mb-6">
                            ${Array.from({length: 3}).map(() => `
                                <div class="bg-gray-100 p-3 rounded-lg">
                                    <div class="h-4 bg-gray-200 rounded w-2/3 mb-2"></div>
                                    <div class="h-3 bg-gray-200 rounded w-1/2"></div>
                                </div>
                            `).join('')}
                        </div>
                        <div class="h-4 bg-gray-200 rounded w-1/4 mb-4"></div>
                        <div class="space-y-3">
                            ${Array.from({length: 4}).map(() => `
                                <div class="flex items-center space-x-3">
                                    <div class="h-4 bg-gray-200 rounded w-1/4"></div>
                                    <div class="h-4 bg-gray-200 rounded w-1/3"></div>
                                    <div class="h-4 bg-gray-200 rounded w-1/6"></div>
                                    <div class="h-4 bg-gray-200 rounded w-1/5"></div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>
            `;
            
            // Tampilkan modal dengan animasi
            modal.classList.remove('hidden');
            
            // Prevent body scroll on mobile
            document.body.classList.add('modal-open');
            document.body.style.overflow = 'hidden';
            document.documentElement.style.overflow = 'hidden';
            
            // Force reflow for smooth animation
            setTimeout(() => {
                document.getElementById('modalContent').classList.remove('scale-95', 'opacity-0');
            }, 10);
            
            // Fetch data transaksi dari server menggunakan AJAX
            fetch(`/admin/transaksi/${transactionId}/detail`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Data transaksi tidak ditemukan');
                    }
                    return response.json();
                })
                .then(data => {
                    modalBody.innerHTML = generateReceiptContent(data.transaction, data.items);
                    printButton.classList.remove('hidden');
                    
                    // Recalculate modal height after content is loaded
                    setTimeout(() => {
                        adjustModalForMobile();
                    }, 100);
                })
                .catch(error => {
                    modalBody.innerHTML = `
                        <div class="text-center py-8">
                            <div class="mx-auto w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-4">
                                <span class="text-2xl text-red-600">❌</span>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Gagal Memuat Data</h3>
                            <p class="text-red-600 mb-4">${error.message}</p>
                            <button onclick="retryLoadTransaction('${transactionId}')" 
                                    class="bg-blue-600 text-white py-2 px-6 rounded-lg hover:bg-blue-700 transition-colors">
                                🔄 Coba Lagi
                            </button>
                        </div>
                    `;
                    printButton.classList.add('hidden');
                });
        }
        
        function adjustModalForMobile() {
            if (window.innerWidth <= 768) {
                const modalContent = document.getElementById('modalContent');
                const modalBody = document.getElementById('modalBody');
                
                // Ensure modal doesn't exceed viewport height
                const viewportHeight = window.innerHeight;
                const maxModalHeight = viewportHeight * 0.85;
                
                modalContent.style.maxHeight = maxModalHeight + 'px';
                modalBody.style.maxHeight = (maxModalHeight - 150) + 'px'; // Account for header and footer
                modalBody.style.overflowY = 'auto'; // Ensure body of modal is scrollable
            }
        }
        
        function retryLoadTransaction(transactionId) {
            showTransactionModal(transactionId);
        }
        
        function closeModal() {
            const modal = document.getElementById('transactionModal');
            const modalContent = document.getElementById('modalContent');
            
            modalContent.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                // Restore scroll
                document.body.classList.remove('modal-open');
                document.body.style.overflow = 'auto';
                document.documentElement.style.overflow = 'auto';
                currentTransactionId = null;
            }, 300);
        }
        
        function printReceipt() {
            const printContent = document.getElementById('printableReceipt');
            if (!printContent) {
                alert('Tidak dapat mencetak - data struk tidak tersedia');
                return;
            }
            
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Struk Transaksi #${currentTransactionId}</title>
                    <style>
                        body { 
                            font-family: Arial, sans-serif; 
                            margin: 20px; 
                            background: white;
                        }
                        .receipt-container { 
                            max-width: 400px; 
                            margin: 0 auto; 
                            border: 2px solid #000; 
                            padding: 20px; 
                        }
                        .header { 
                            text-align: center; 
                            border-bottom: 2px dashed #000; 
                            padding-bottom: 10px; 
                            margin-bottom: 15px;
                        }
                        .transaction-info { 
                            margin-bottom: 15px; 
                        }
                        .items-table { 
                            width: 100%; 
                            border-collapse: collapse; 
                            margin-bottom: 15px;
                        }
                        .items-table th, 
                        .items-table td { 
                            border: 1px solid #000; 
                            padding: 5px; 
                            text-align: left;
                        }
                        .items-table th { 
                            background-color: #f0f0f0; 
                        }
                        .total { 
                            text-align: right; 
                            font-weight: bold; 
                            font-size: 1.1em; 
                            margin-top: 15px;
                            border-top: 2px solid #000;
                            padding-top: 10px;
                        }
                        @media print {
                            body { margin: 0; padding: 15px; }
                            .receipt-container { border: none; padding: 0; }
                        }
                    </style>
                </head>
                <body>
                    ${printContent.innerHTML}
                </body>
                </html>
            `);
            
            printWindow.document.close();
            printWindow.focus();
            
            setTimeout(() => {
                printWindow.print();
                printWindow.close();
            }, 250);
        }
        
        function generateReceiptContent(transaction, items) {
            const isBon = transaction.metode_pembayaran === 'bon';
            const formattedDate = new Date(transaction.created_at).toLocaleString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            
            return `
                <!-- Printable Receipt (hidden until print) -->
                <div id="printableReceipt" class="hidden">
                    <div class="receipt-container">
                        <div class="header">
                            <h2>STRUK TRANSAKSI</h2>
                            <p>No: ${transaction.no_transaksi}</p>
                            <p>${formattedDate}</p>
                        </div>
                        
                        <div class="transaction-info">
                            <p><strong>Metode Pembayaran:</strong> ${transaction.metode_pembayaran.toUpperCase()}</p>
                            ${isBon ? `<p><strong>Keterangan Bon:</strong> ${transaction.keterangan_bon || 'Tidak ada keterangan'}</p>` : ''}
                        </div>
                        
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${items.map(item => {
                                    let hargaText = 'Rp 0';
                                    let kategoriText = 'satuan';
                                    
                                    if (item.produk_harga && item.produk_harga.harga) {
                                        hargaText = `Rp ${new Intl.NumberFormat('id-ID').format(item.produk_harga.harga)}`;
                                        kategoriText = item.produk_harga.kategori || 'satuan';
                                    } else if (item.produkHarga && item.produkHarga.harga) {
                                        hargaText = `Rp ${new Intl.NumberFormat('id-ID').format(item.produkHarga.harga)}`;
                                        kategoriText = item.produkHarga.kategori || 'satuan';
                                    } else if (item.harga) {
                                        hargaText = `Rp ${new Intl.NumberFormat('id-ID').format(item.harga)}`;
                                    }
                                    
                                    return `
                                <tr>
                                    <td>${item.produk ? item.produk.nama : 'Produk tidak ditemukan'}</td>
                                    <td>${hargaText}/${kategoriText}</td>
                                    <td>${item.jumlah}</td>
                                    <td>Rp ${new Intl.NumberFormat('id-ID').format(item.total_harga)}</td>
                                </tr>
                                `;
                                }).join('')}
                            </tbody>
                        </table>
                        
                        <div class="total">
                            TOTAL: Rp ${new Intl.NumberFormat('id-ID').format(transaction.total_transaksi)}
                        </div>
                    </div>
                </div>

                <!-- Enhanced Receipt Display -->
                <div class="space-y-6">
                    <!-- Header Informasi Transaksi -->
                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-6 rounded-2xl">
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">Informasi Transaksi</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div class="bg-white p-4 rounded-xl shadow-sm">
                                <p class="text-sm text-gray-600 mb-1">📋 No Transaksi</p>
                                <p class="font-semibold text-gray-800 text-lg">${transaction.no_transaksi}</p>
                            </div>
                            <div class="bg-white p-4 rounded-xl shadow-sm">
                                <p class="text-sm text-gray-600 mb-1">📅 Tanggal & Waktu</p>
                                <p class="font-semibold text-gray-800">${formattedDate}</p>
                            </div>
                            <div class="bg-white p-4 rounded-xl shadow-sm">
                                <p class="text-sm text-gray-600 mb-1">💳 Metode Pembayaran</p>
                                <p class="font-semibold text-gray-800 uppercase">${transaction.metode_pembayaran}</p>
                            </div>
                        </div>
                        
                        ${isBon ? `
                        <div class="mt-4 bg-yellow-50 border border-yellow-200 p-4 rounded-xl">
                            <h4 class="font-semibold text-yellow-800 mb-2">📝 Keterangan Bon</h4>
                            <p class="text-yellow-700">${transaction.keterangan_bon || 'Tidak ada keterangan'}</p>
                        </div>
                        ` : ''}
                    </div>

                    <!-- Daftar Item Pemesanan -->
                    ${items.length > 0 ? `
                    <div class="border-t pt-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-6">🛒 Item Pemesanan</h4>
                        
                        <div class="overflow-x-auto rounded-2xl shadow-sm border border-gray-200">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="py-4 px-4 text-left font-semibold text-gray-700 text-sm uppercase">Produk</th>
                                        <th class="py-4 px-4 text-center font-semibold text-gray-700 text-sm uppercase">Harga/Satuan</th>
                                        <th class="py-4 px-4 text-center font-semibold text-gray-700 text-sm uppercase">Qty</th>
                                        <th class="py-4 px-4 text-right font-semibold text-gray-700 text-sm uppercase">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${items.map((item, index) => {
                                        let hargaText = 'Rp 0';
                                        let kategoriText = 'satuan';
                                        
                                        if (item.produk_harga && item.produk_harga.harga) {
                                            hargaText = `Rp ${new Intl.NumberFormat('id-ID').format(item.produk_harga.harga)}`;
                                            kategoriText = item.produk_harga.kategori || 'satuan';
                                        } else if (item.produkHarga && item.produkHarga.harga) {
                                            hargaText = `Rp ${new Intl.NumberFormat('id-ID').format(item.produkHarga.harga)}`;
                                            kategoriText = item.produkHarga.kategori || 'satuan';
                                        } else if (item.harga) {
                                            hargaText = `Rp ${new Intl.NumberFormat('id-ID').format(item.harga)}`;
                                        }
                                        
                                        return `
                                    <tr class="${index % 2 === 0 ? 'bg-white' : 'bg-gray-50'} hover:bg-gray-100 transition-colors">
                                        <td class="py-3 px-4 text-gray-800 font-medium">
                                            ${item.produk ? item.produk.nama : 'Produk tidak ditemukan'}
                                        </td>
                                        <td class="py-3 px-4 text-center text-gray-600">
                                            <span class="block">${hargaText}</span>
                                            <span class="text-xs text-gray-500">/${kategoriText}</span>
                                        </td>
                                        <td class="py-3 px-4 text-center text-gray-600 font-semibold">${item.jumlah}</td>
                                        <td class="py-3 px-4 text-right font-semibold text-gray-800">
                                            Rp ${new Intl.NumberFormat('id-ID').format(item.total_harga)}
                                        </td>
                                    </tr>
                                    `;
                                    }).join('')}
                                </tbody>
                            </table>
                        </div>

                        <!-- Total Transaksi -->
                        <div class="flex justify-between items-center bg-gradient-to-r from-green-50 to-green-100 p-6 rounded-2xl mt-6 border border-green-200">
                            <span class="text-2xl font-bold text-gray-800">Total Transaksi</span>
                            <span class="text-3xl font-bold text-green-600">
                                Rp ${new Intl.NumberFormat('id-ID').format(transaction.total_transaksi)}
                            </span>
                        </div>
                    </div>
                    ` : `
                    <div class="text-center py-12 bg-gray-50 rounded-2xl border border-gray-200">
                        <div class="mx-auto w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mb-4">
                            <span class="text-2xl">📦</span>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-700 mb-2">Tidak Ada Item Pemesanan</h4>
                        <p class="text-gray-500">Transaksi ini tidak memiliki item pemesanan</p>
                    </div>
                    `}
                </div>
            `;
        }

        // Close modal when clicking outside
        document.getElementById('transactionModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Handle mobile swipe to close
        let touchStartY = 0;
        const modalElement = document.getElementById('transactionModal');
        
        modalElement.addEventListener('touchstart', function(e) {
            touchStartY = e.changedTouches[0].screenY;
        });

        modalElement.addEventListener('touchmove', function(e) {
            const touchY = e.changedTouches[0].screenY;
            const diff = touchY - touchStartY;
            
            if (diff > 100 && window.innerWidth < 768) {
                closeModal();
            }
        });

        // Handle window resize to adjust modal for mobile
        window.addEventListener('resize', function() {
            if (!document.getElementById('transactionModal').classList.contains('hidden')) {
                adjustModalForMobile();
            }
        });
    </script>
@endsection

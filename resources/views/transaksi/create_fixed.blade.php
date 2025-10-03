{{-- Modal Scan Barcode --}}
<div id="scan-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Scan Barcode</h3>
            <button id="close-scan-modal" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="scanner-container" class="relative">
            <div id="interactive" class="viewport" style="width: 100%; height: 300px; border: 1px solid #ccc; background: #000;"></div>
            <div class="text-center mt-4">
                <p class="text-sm text-gray-600">Arahkan kamera ke barcode</p>
                <p id="scanner-status" class="text-xs text-gray-500 mt-2">Memuat scanner...</p>
            </div>
        </div>
    </div>
</div>

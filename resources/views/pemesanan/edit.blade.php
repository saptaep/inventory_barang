@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container mx-auto p-4 sm:p-6 lg:p-10 bg-white shadow rounded-lg">
    <h1 class="text-2xl sm:text-3xl font-bold text-center mb-8">EDIT PENJUALAN</h1>

    <form action="{{ route('pemesanan.update', $no_transaksi) }}" method="POST">
        @csrf
        @method('PUT')

        <div id="produk-wrapper">
            @foreach($pemesanan as $index => $pesan)
                <div class="produk-item border rounded-lg mb-4 bg-gray-50 overflow-hidden relative">
                    <button type="button" class="remove-produk absolute top-2 right-2 bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center {{ $loop->first ? 'hidden' : '' }}">X</button>

                    <button type="button" class="accordion-toggle w-full text-left p-3 bg-gray-200 font-semibold flex justify-between items-center">
                        <span>Produk #{{ $index+1 }}</span>
                        <span class="chevron">▲</span>
                    </button>

                    <div class="produk-content p-4 space-y-4">
                        {{-- Pilih Produk --}}
                        <div>
                            <label class="block font-semibold mb-1">Pilih Produk:</label>
                            <select name="produk[{{ $index }}][id_produk]" class="id_produk border rounded w-full p-2" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($produk as $item)
                                    <option 
                                        value="{{ $item->id }}" 
                                        {{ $item->id == $pesan->id_produk ? 'selected' : '' }}
                                        {{ $item->status === 'tidak tersedia' ? 'disabled' : '' }}
                                    >
                                        {{ $item->nama }} 
                                        @if ($item->status === 'tidak tersedia')
                                            - Barang Tidak Tersedia
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Pilih Harga/Satuan --}}
                        <div>
                            <label class="block font-semibold mb-1">Pilih Harga/Satuan:</label>
                            <select name="produk[{{ $index }}][id_produk_harga]" class="id_produk_harga border rounded w-full p-2" required>
                                <option value="">-- Pilih Harga/Satuan --</option>
                                @foreach ($produk as $item)
                                    @foreach ($item->hargaKategori as $harga)
                                        <option 
                                            value="{{ $harga->id }}" 
                                            data-produk="{{ $item->id }}" 
                                            data-harga="{{ $harga->harga }}"
                                            {{ $harga->id == $pesan->id_produk_harga ? 'selected' : '' }}
                                            style="{{ $item->id == $pesan->id_produk ? '' : 'display:none;' }}"
                                        >
                                            Rp {{ number_format($harga->harga, 0, ',', '.') }} / {{ $harga->kategori }}
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>

                        {{-- Jumlah --}}
                        <div>
                            <label class="block font-semibold mb-1">Jumlah:</label>
                            <input type="number" name="produk[{{ $index }}][jumlah]" class="jumlah border rounded w-full p-2" min="1" value="{{ $pesan->jumlah }}" required>
                        </div>

                        {{-- Total Harga --}}
                        <div>
                            <label class="block font-semibold mb-1">Total Harga:</label>
                            <input type="text" class="total_harga_display border rounded w-full p-2 bg-gray-100" value="Rp {{ number_format($pesan->total_harga) }}" readonly>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Total Keseluruhan --}}
        <div class="mb-4 md:flex md:items-center md:gap-4">
            <label class="block font-bold md:w-1/3">Total Keseluruhan:</label>
            <input type="text" id="total_keseluruhan" class="border rounded w-full md:w-2/3 p-2 bg-gray-200" readonly>
        </div>

        {{-- Jumlah Uang --}}
        <div class="mb-4 md:flex md:items-center md:gap-4">
            <label class="block font-semibold md:w-1/3">Jumlah Uang:</label>
            <input type="text" id="jumlahUang" class="border rounded w-full md:w-2/3 p-2 bg-green-100 font-bold" value="Rp 0" />
        </div>

        {{-- Uang Kembalian --}}
        <div class="mb-4 md:flex md:items-center md:gap-4">
            <label class="block font-semibold md:w-1/3">Uang Kembalian:</label>
            <input type="text" id="uang_kembalian" class="border rounded w-full md:w-2/3 p-2 bg-blue-200 font-bold" value="Rp 0" readonly>
        </div>

        {{-- Metode Pembayaran --}}
        <div class="mb-4 md:flex md:items-center md:gap-4">
            <label class="block font-semibold md:w-1/3">Metode Pembayaran:</label>
            <div class="md:w-2/3 w-full space-y-2">
                <select name="metode_pembayaran" id="metode_pembayaran" class="border rounded w-full p-2" required>
                    <option value="Cash" {{ $pemesanan->first()->metode_pembayaran == 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="qris" {{ $pemesanan->first()->metode_pembayaran == 'qris' ? 'selected' : '' }}>QRIS</option>
                    <option value="bon" {{ $pemesanan->first()->metode_pembayaran == 'bon' ? 'selected' : '' }}>BON</option>
                </select>

                <input 
                    type="text" 
                    name="keterangan_bon" 
                    id="keterangan_bon" 
                    class="border rounded w-full p-2 {{ $pemesanan->first()->metode_pembayaran == 'bon' ? '' : 'hidden' }}" 
                    placeholder="Masukkan keterangan bon" 
                    value="{{ $pemesanan->first()->keterangan_bon }}"
                />
            </div>
        </div>

        {{-- Tombol --}}
        <div class="flex flex-col sm:flex-row sm:justify-end sm:items-center gap-3 mt-4">
            <button type="button" id="addRow" class="px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition w-full sm:w-auto">+ Tambah Produk</button>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition w-full sm:w-auto">Update</button>
            <a href="{{ route('pemesanan.index') }}" class="px-4 py-2 bg-gray-300 rounded-lg shadow hover:bg-gray-400 text-center w-full sm:w-auto">Batal</a>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(function () {
    function formatRupiah(angka) {
        angka = angka.replace(/\D/g, "");
        return angka ? "Rp " + new Intl.NumberFormat("id-ID").format(angka) : "Rp 0";
    }

    function updateTotal(row) {
        const harga = parseFloat(row.find('.id_produk_harga option:selected').data('harga') || 0);
        const jumlah = parseInt(row.find('.jumlah').val() || 0);
        const total = harga * jumlah;
        row.find('.total_harga_display').val(total > 0 ? 'Rp ' + total.toLocaleString('id-ID') : '');
        updateGrandTotal();
    }

    function updateGrandTotal() {
        let grandTotal = 0;
        $('.total_harga_display').each(function () {
            let val = $(this).val().replace(/[^\d]/g, '');
            grandTotal += parseInt(val || 0);
        });
        $('#total_keseluruhan').val(grandTotal > 0 ? 'Rp ' + grandTotal.toLocaleString('id-ID') : 'Rp 0');
        updateKembalian();
    }

    function updateKembalian() {
        let total = parseInt($('#total_keseluruhan').val().replace(/[^\d]/g, '') || 0);
        let bayar = parseInt($('#jumlahUang').val().replace(/[^\d]/g, '') || 0);
        let kembali = bayar - total;
        $('#uang_kembalian').val('Rp ' + (kembali > 0 ? kembali.toLocaleString('id-ID') : '0'));
    }

    $('#jumlahUang').on('input', function () {
        this.value = formatRupiah(this.value);
        updateKembalian();
    });

    function initSelect2(context) {
        context.find('.id_produk').select2({
            placeholder: 'Pilih Produk',
            allowClear: true,
            width: '100%',
            dropdownParent: $('body')
        });
    }
    $('.produk-item').each(function(){ initSelect2($(this)); });

    $(document).on('change', '.id_produk', function () {
        const row = $(this).closest('.produk-item');
        const selectedProduk = $(this).val();
        const hargaSelect = row.find('.id_produk_harga');

        hargaSelect.prop('disabled', !selectedProduk).val('');
        hargaSelect.find('option').hide();
        hargaSelect.find('option[value=""]').show();
        if (selectedProduk) {
            hargaSelect.find(`option[data-produk="${selectedProduk}"]`).show();
        }
        updateTotal(row);
    });

    $(document).on('change input', '.id_produk_harga, .jumlah', function () {
        updateTotal($(this).closest('.produk-item'));
    });

    $('#addRow').on('click', function () {
        let lastRow = $('.produk-item').last();
        let rowIndex = $('.produk-item').length;
        let newRow = $('.produk-item').first().clone();

        newRow.find('select, input').each(function () {
            let name = $(this).attr('name');
            if (name) $(this).attr('name', name.replace(/\[\d+\]/, `[${rowIndex}]`));
            $(this).val('');
        });
        newRow.find('.id_produk_harga').prop('disabled', true);
        newRow.find('.accordion-toggle span:first').text(`Produk #${rowIndex + 1}`);
        newRow.find('.remove-produk').removeClass('hidden').show();
        $('#produk-wrapper').append(newRow);
        initSelect2(newRow);
    });

    $(document).on('click', '.remove-produk', function () {
        $(this).closest('.produk-item').remove();
        updateGrandTotal();
        $('.produk-item').each(function (i) {
            $(this).find('.accordion-toggle span:first').text(`Produk #${i + 1}`);
        });
    });

    $('#metode_pembayaran').on('change', function () {
        const inputBon = $('#keterangan_bon');
        if (this.value === 'bon') {
            inputBon.removeClass('hidden').attr('required', true);
        } else {
            inputBon.addClass('hidden').removeAttr('required').val('');
        }
    }).trigger('change');

    $(document).on('click', '.accordion-toggle', function (e) {
        e.preventDefault();
        const item = $(this).closest('.produk-item');
        const content = item.find('.produk-content');
        const chev = $(this).find('.chevron');
        const isOpen = content.is(':visible');

        $('#produk-wrapper .produk-content:visible').not(content).slideUp(150);
        $('#produk-wrapper .accordion-toggle .chevron').not(chev).text('▼');

        if (isOpen) {
            content.slideUp(150);
            chev.text('▼');
        } else {
            content.slideDown(150);
            chev.text('▲');
        }
    });

    // hitung total awal saat load
    $('.produk-item').each(function () {
        updateTotal($(this));
    });
});
</script>

<style>
.select2-container { z-index: 9999 !important; width: 100% !important; }
</style>
@endsection

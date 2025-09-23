@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-10">
        <h1 class="text-3xl font-semibold mb-6">Selamat datang</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <!-- Info Produk -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-semibold">Produk</h2>
                <p class="text-gray-500">Kelola semua produk Anda.</p>
                <a href="{{ route('produk.index') }}" class="mt-4 text-purple-600 hover:underline">Lihat Produk</a>
            </div>

            <!-- Info Postingan -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-semibold">Penjualan</h2>
                <p class="text-gray-500">Kelola semua penjualan Anda.</p>
                <a href="{{ route('pemesanan.index') }}" class="mt-4 text-purple-600 hover:underline">Lihat Penjualan</a>
            </div>
            <!-- Info Laporan -->
            <div class="bg-white rounded-lg shadow-lg p-6 ">
                <h2 class="text-xl font-semibold">Laporan</h2>
                <p class="text-gray-500">Lihat semua kegiatan produk Anda.</p>
                <a href="{{ route('laporan.produk') }}" class="mt-4 text-purple-600 hover:underline">Lihat Laporan Produk</a>
            </div>
        </div>
    </div>
@endsection
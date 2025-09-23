@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <div class="max-w-sm mx-auto bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Tambah Penjualan</h2>
        <p class="text-gray-600 mb-6">Klik tombol di bawah untuk menambahkan transaksi baru.</p>
        <a href="{{ route('transaksi.create') }}" 
           class="block text-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
           + Tambah Penjualan
        </a>
    </div>
</div>
@endsection

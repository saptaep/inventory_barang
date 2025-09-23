@extends('layouts.admin')

@section('content')
    <div class="container mx-auto p-10">
        <div class=" mb-4">
        <a href="{{ route('admin.dashboard')}}">
            <h1 class="text-lg sm:text-xl md:text-2xl font-semibold hover:text-green-600 transition">
                Dashboard Admin
            </h1>
        </a>
    </div>

       <!-- Statistics Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <!-- Total Pengguna Card -->
            <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-purple-500 hover:shadow-lg transition-shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg mr-3">
                        <span class="text-purple-600 text-xl">👥</span>
                    </div>
                    <div>
                        <h2 class="text-sm font-medium text-gray-600">Total Pengguna</h2>
                        <p class="text-2xl font-bold text-purple-600">{{ $totalUsers }}</p>
                        <p class="text-xs text-gray-500 mt-1">Pengguna terdaftar</p>
                    </div>
                </div>
            </div>

            <!-- Total Transaksi Card -->
            <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg mr-3">
                        <span class="text-green-600 text-xl">💰</span>
                    </div>
                    <div>
                        <h2 class="text-sm font-medium text-gray-600">Total Transaksi</h2>
                        <p class="text-2xl font-bold text-green-600">{{ $totalTransactions }}</p>
                        <p class="text-xs text-gray-500 mt-1">Jumlah transaksi</p>
                    </div>
                </div>
            </div>

            <!-- Item Pemesanan Card -->
            <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg mr-3">
                        <span class="text-blue-600 text-xl">🛒</span>
                    </div>
                    <div>
                        <h2 class="text-sm font-medium text-gray-600">Item Pemesanan</h2>
                        <p class="text-2xl font-bold text-blue-600">{{ $totalOrders }}</p>
                        <p class="text-xs text-gray-500 mt-1">Total item produk</p>
                    </div>
                </div>
            </div>

            <!-- Total Produk Card -->
            <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-orange-500 hover:shadow-lg transition-shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-orange-100 rounded-lg mr-3">
                        <span class="text-orange-600 text-xl">📦</span>
                    </div>
                    <div>
                        <h2 class="text-sm font-medium text-gray-600">Total Produk</h2>
                        <p class="text-2xl font-bold text-orange-600">{{ $totalProducts }}</p>
                        <p class="text-xs text-gray-500 mt-1">Produk tersedia</p>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
@endsection

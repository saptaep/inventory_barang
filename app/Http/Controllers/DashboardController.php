<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\PemesananProduk;
use App\Models\Transaksi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return response()
            ->view('dashboard')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function adminIndex()
    {
        // Get statistics for admin dashboard
        $totalProducts = Produk::count();
        $totalOrders = PemesananProduk::count();
        $totalTransactions = Transaksi::count();
        $totalUsers = User::count();
        $adminUsers = User::where('role', 'admin')->count();
        $regularUsers = User::where('role', 'user')->count();

        // Get recent activities
        $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get();
        $recentTransactions = Transaksi::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return response()
            ->view('admin.dashboard', compact(
                'totalProducts',
                'totalOrders',
                'totalTransactions',
                'totalUsers',
                'adminUsers',
                'regularUsers',
                'recentUsers',
                'recentTransactions'
            ))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function produk()
    {
        return view('produk.index'); // Buat view untuk produk
    }

    // public function saham()
    // {
    //     return view('dashboard.saham'); // Buat view untuk saham
    // }

    public function postingan()
    {
        return view('postingan.index'); // Buat view untuk transaksi
    }
}

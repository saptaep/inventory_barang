<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inventory Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" />
</head>
<body class="bg-gradient-to-r from-blue-100 via-purple-100 to-pink-100 font-sans h-screen overflow-hidden" x-data="{ sidebarOpen: false, dataOpen: false }">

  <!-- Overlay Mobile -->
  <div class="fixed inset-0 bg-black opacity-50 z-20 lg:hidden" :class="{'hidden': !sidebarOpen}" @click="sidebarOpen = false"></div>

  <!-- Mobile Top Bar -->
  <div class="lg:hidden flex items-center bg-gradient-to-b from-blue-700 to-blue-900 text-white p-4 fixed w-full z-30 shadow-md">
    <button @click="sidebarOpen = !sidebarOpen" class="focus:outline-none">
      <i class="fas fa-bars text-2xl"></i>
    </button>
    <h1 class="ml-4 text-xl font-bold">Inventory Dashboard</h1>
  </div>

  <div class="flex h-screen pt-14 lg:pt-0">
    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="w-64 bg-gradient-to-b from-blue-800 to-purple-700 text-white h-full shadow-lg fixed lg:relative transform lg:translate-x-0 transition-transform duration-300 ease-in-out z-30">
      <div class="p-6 flex flex-col h-full">
        <h1 class="text-2xl font-bold mb-6">INVENTORY</h1>

        <!-- Sidebar Links -->
<nav class="flex-1 space-y-2">
  <!-- Beranda - Different for admin and regular users -->
  @auth
    @if(auth()->user()->role === 'admin')
      <a href="{{ route('admin.dashboard') }}"
         class="flex items-center gap-3 p-3 rounded-lg hover:bg-white/20 hover:shadow-md transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-white/20' : '' }}">
        <i class="fas fa-tachometer-alt w-5 text-yellow-300"></i>
        <span class="text-sm">Beranda Admin</span>
      </a>
    @else
      <a href="{{ route('dashboard') }}"
         class="flex items-center gap-3 p-3 rounded-lg hover:bg-white/20 hover:shadow-md transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-white/20' : '' }}">
        <i class="fas fa-tachometer-alt w-5 text-yellow-300"></i>
        <span class="text-sm">Beranda</span>
      </a>
    @endif
  @endauth

  <!-- Transaksi -->
  @auth
    @if(auth()->user()->role === 'admin')
      <a href="{{ route('admin.transaksi.index') }}"
         class="relative flex items-center gap-3 p-3 rounded-lg hover:bg-white/20 hover:shadow-md transition-all duration-200 {{ request()->routeIs('admin.transaksi.*') ? 'bg-white/20' : '' }}">
        <i class="fas fa-receipt w-5 text-green-300"></i>
        <span class="text-sm">Transaksi</span>
        @if($newTransaksiCount ?? 0 > 0)
          <span class="absolute top-1 right-3 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
            {{ $newTransaksiCount }}
          </span>
        @endif
      </a>
    @else
      <a href="{{ route('transaksi.index') }}"
         class="relative flex items-center gap-3 p-3 rounded-lg hover:bg-white/20 hover:shadow-md transition-all duration-200 {{ request()->routeIs('transaksi.*') ? 'bg-white/20' : '' }}">
        <i class="fas fa-receipt w-5 text-green-300"></i>
        <span class="text-sm">Transaksi</span>
        @if($newTransaksiCount ?? 0 > 0)
          <span class="absolute top-1 right-3 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
            {{ $newTransaksiCount }}
          </span>
        @endif
      </a>
    @endif
  @endauth

  <!-- Menu Dropdown Data -->
  <div>
    <button @click="dataOpen = !dataOpen"
            class="flex items-center justify-between w-full p-3 rounded-lg hover:bg-white/20 hover:shadow-md transition-all duration-200 focus:outline-none">
      <span class="flex items-center gap-3">
        <i class="fas fa-database w-5 text-green-300"></i>
        <span class="text-sm">Data</span>
      </span>
      <i :class="dataOpen ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
    </button>

    <!-- Dropdown Items -->
    <div x-show="dataOpen" x-transition class="flex flex-col ml-6 mt-2 space-y-1">
      @auth
        @if(auth()->user()->role === 'admin')
          <a href="{{ route('admin.produk.index') }}"
             class="flex items-center gap-3 p-2 rounded-lg hover:bg-white/20 hover:shadow-md transition-all duration-200 {{ request()->routeIs('admin.produk.*') ? 'bg-white/20' : '' }}">
            <i class="fas fa-box w-4 text-green-300"></i>
            <span class="text-sm">Tabel Produk</span>
          </a>

          <a href="{{ route('admin.pemesanan.index') }}"
             class="flex items-center gap-3 p-2 rounded-lg hover:bg-white/20 hover:shadow-md transition-all duration-200 {{ request()->routeIs('admin.pemesanan.*') ? 'bg-white/20' : '' }}">
            <i class="fas fa-shopping-cart w-4 text-indigo-300"></i>
            <span class="text-sm">Tabel Penjualan</span>
          </a>

          <a href="{{ route('admin.laporan.produk') }}"
             class="flex items-center gap-3 p-2 rounded-lg hover:bg-white/20 hover:shadow-md transition-all duration-200 {{ request()->routeIs('admin.laporan.produk') ? 'bg-white/20' : '' }}">
            <i class="fas fa-chart-bar w-4 text-pink-300"></i>
            <span class="text-sm">Tabel Produk</span>
          </a>
        @else
          <a href="{{ route('produk.index') }}"
             class="flex items-center gap-3 p-2 rounded-lg hover:bg-white/20 hover:shadow-md transition-all duration-200 {{ request()->routeIs('produk.*') ? 'bg-white/20' : '' }}">
            <i class="fas fa-box w-4 text-green-300"></i>
            <span class="text-sm">Tabel Produk</span>
          </a>

          <a href="{{ route('pemesanan.index') }}"
             class="flex items-center gap-3 p-2 rounded-lg hover:bg-white/20 hover:shadow-md transition-all duration-200 {{ request()->routeIs('pemesanan.*') ? 'bg-white/20' : '' }}">
            <i class="fas fa-shopping-cart w-4 text-indigo-300"></i>
            <span class="text-sm">Tabel Penjualan</span>
          </a>

          <a href="{{ route('laporan.produk') }}"
             class="flex items-center gap-3 p-2 rounded-lg hover:bg-white/20 hover:shadow-md transition-all duration-200 {{ request()->routeIs('laporan.produk') ? 'bg-white/20' : '' }}">
            <i class="fas fa-chart-bar w-4 text-pink-300"></i>
            <span class="text-sm">Laporan Produk</span>
          </a>
        @endif
      @endauth
    </div>
  </div>

  <!-- Admin Menu - Only show for admin users -->
  @auth
    @if(auth()->user()->role === 'admin')
      <div>
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 p-3 rounded-lg hover:bg-white/20 hover:shadow-md transition-all duration-200 {{ request()->routeIs('admin.*') ? 'bg-white/20' : '' }}">
          <i class="fas fa-user-shield w-5 text-red-300"></i>
          <span class="text-sm">Admin Panel</span>
        </a>
      </div>
    @endif
  @endauth
        <!-- Logout -->
        <form action="{{ route('logout') }}" method="POST" class="mt-auto">
          @csrf
          <button type="submit" class="flex items-center gap-3 p-3 w-full text-left rounded-lg hover:bg-white/20 transition">
            <i class="fas fa-sign-out-alt w-5 text-red-400"></i>
            <span class="text-sm">Logout</span>
          </button>
        </form>
      </div>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-4 overflow-y-auto">
      @yield('content')
      @yield('scripts')
    </main>
  </div>

  @stack('scripts')
  <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>

<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    /**
     * Log user login activity.
     */
    public static function logLogin(User $user): void
    {
        // Check for duplicate login entries within 60 seconds with same IP and user agent
        $recentLogin = ActivityLog::where('user_id', $user->id)
            ->where('action', 'login')
            ->where('ip_address', Request::ip())
            ->where('user_agent', Request::userAgent())
            ->where('created_at', '>=', now()->subSeconds(60))
            ->first();

        if ($recentLogin) {
            return; // Skip logging if recent login exists
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'login',
            'description' => 'User login ke sistem',
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log user logout activity.
     */
    public static function logLogout(User $user): void
    {
        // Check for duplicate logout entries within 60 seconds with same IP and user agent
        $recentLogout = ActivityLog::where('user_id', $user->id)
            ->where('action', 'logout')
            ->where('ip_address', Request::ip())
            ->where('user_agent', Request::userAgent())
            ->where('created_at', '>=', now()->subSeconds(60))
            ->first();

        if ($recentLogout) {
            return; // Skip logging if recent logout exists
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'logout',
            'description' => 'User logout dari sistem',
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log print activity.
     */
    public static function logPrint(string $reportType, array $data = []): void
    {
        $userId = Auth::id();
        $description = "Mencetak laporan {$reportType}";

        // Check for duplicate print entries within 10 seconds
        $recentPrint = ActivityLog::where('user_id', $userId)
            ->where('action', 'print')
            ->where('description', $description)
            ->where('created_at', '>=', now()->subSeconds(10))
            ->first();

        if ($recentPrint) {
            return; // Skip logging if recent print exists
        }

        ActivityLog::create([
            'user_id' => $userId,
            'action' => 'print',
            'description' => $description,
            'old_values' => $data,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log custom activity.
     */
    public static function logCustom(string $action, string $description, array $data = []): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'description' => $description,
            'old_values' => $data,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log consolidated product creation activity.
     */
    public static function logProductCreation(array $productData, array $priceData): void
    {
        $userId = Auth::id();
        $productName = $productData['nama'] ?? 'Unknown';

        // Build consolidated description
        $description = "Menambahkan Produk dengan Nama: {$productName}";

        if (!empty($priceData)) {
            $priceStrings = [];
            foreach ($priceData as $price) {
                $kategori = $price['kategori'] ?? '';
                $harga = $price['harga'] ?? 0;
                $formattedHarga = number_format($harga, 0, ',', '.');
                $priceStrings[] = "{$formattedHarga}/{$kategori}";
            }
            $description .= " harga " . implode(', ', $priceStrings);
        }

        // Check for duplicate product creation entries within 10 seconds
        $recentProductCreation = ActivityLog::where('user_id', $userId)
            ->where('action', 'created')
            ->where('description', 'LIKE', "Menambahkan Produk dengan Nama: {$productName}%")
            ->where('created_at', '>=', now()->subSeconds(10))
            ->first();

        if ($recentProductCreation) {
            return; // Skip logging if recent similar product creation exists
        }

        ActivityLog::create([
            'user_id' => $userId,
            'action' => 'created',
            'model_type' => 'App\Models\Produk',
            'model_id' => $productData['id'] ?? null,
            'description' => $description,
            'old_values' => $productData,
            'new_values' => array_merge($productData, ['harga_kategori' => $priceData]),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log consolidated product update activity.
     */
    public static function logProductUpdate(array $oldProductData, array $newProductData, array $oldPriceData, array $newPriceData): void
    {
        $userId = Auth::id();
        $productName = $newProductData['nama'] ?? $oldProductData['nama'] ?? 'Unknown';

        // Build consolidated description
        $description = "Mengedit Produk dengan Nama: {$productName}";

        if (!empty($newPriceData)) {
            $priceStrings = [];
            foreach ($newPriceData as $price) {
                $kategori = $price['kategori'] ?? '';
                $harga = $price['harga'] ?? 0;
                $formattedHarga = number_format($harga, 0, ',', '.');
                $priceStrings[] = "{$formattedHarga}/{$kategori}";
            }
            $description .= " harga " . implode(', ', $priceStrings);
        }

        // Check for duplicate product update entries within 10 seconds
        $recentProductUpdate = ActivityLog::where('user_id', $userId)
            ->where('action', 'updated')
            ->where('description', 'LIKE', "Mengedit Produk dengan Nama: {$productName}%")
            ->where('created_at', '>=', now()->subSeconds(10))
            ->first();

        if ($recentProductUpdate) {
            return; // Skip logging if recent similar product update exists
        }

        ActivityLog::create([
            'user_id' => $userId,
            'action' => 'updated',
            'model_type' => 'App\Models\Produk',
            'model_id' => $newProductData['id'] ?? $oldProductData['id'] ?? null,
            'description' => $description,
            'old_values' => array_merge($oldProductData, ['harga_kategori' => $oldPriceData]),
            'new_values' => array_merge($newProductData, ['harga_kategori' => $newPriceData]),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log consolidated product deletion activity.
     */
    public static function logProductDeletion(array $productData, array $priceData): void
    {
        $userId = Auth::id();
        $productName = $productData['nama'] ?? 'Unknown';

        // Build consolidated description
        $description = "Menghapus Produk dengan Nama: {$productName}";

        if (!empty($priceData)) {
            $priceStrings = [];
            foreach ($priceData as $price) {
                $kategori = $price['kategori'] ?? '';
                $harga = $price['harga'] ?? 0;
                $formattedHarga = number_format($harga, 0, ',', '.');
                $priceStrings[] = "{$formattedHarga}/{$kategori}";
            }
            $description .= " harga " . implode(', ', $priceStrings);
        }

        // Check for duplicate product deletion entries within 10 seconds
        $recentProductDeletion = ActivityLog::where('user_id', $userId)
            ->where('action', 'deleted')
            ->where('description', 'LIKE', "Menghapus Produk dengan Nama: {$productName}%")
            ->where('created_at', '>=', now()->subSeconds(10))
            ->first();

        if ($recentProductDeletion) {
            return; // Skip logging if recent similar product deletion exists
        }

        ActivityLog::create([
            'user_id' => $userId,
            'action' => 'deleted',
            'model_type' => 'App\Models\Produk',
            'model_id' => $productData['id'] ?? null,
            'description' => $description,
            'old_values' => array_merge($productData, ['harga_kategori' => $priceData]),
            'new_values' => [],
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log pemesanan produk creation activity with detailed information.
     */
    public static function logPemesananProdukCreation(array $pemesananData): void
    {
        $userId = Auth::id();
        $userName = $pemesananData['user_name'] ?? 'Unknown User';
        $productName = $pemesananData['product_name'] ?? 'Unknown Product';
        $formattedHarga = number_format($pemesananData['total_harga'], 0, ',', '.');
        $kategori = $pemesananData['kategori'] ?? 'Unknown';
        $jumlah = $pemesananData['jumlah'] ?? 1;

        // Calculate subtotal (total_harga * jumlah)
        $subtotal = $pemesananData['total_harga'] * $jumlah;
        $formattedSubtotal = number_format($subtotal, 0, ',', '.');

        $description = "Menambahkan Pemesanan Produk: {$userName}{$jumlah} Qty {$jumlah} {$formattedHarga}/{$kategori} Sub Total {$formattedSubtotal}";

        // Check for duplicate pemesanan creation entries within 15 seconds
        $recentPemesananCreation = ActivityLog::where('user_id', $userId)
            ->where('action', 'created')
            ->where('description', $description)
            ->where('created_at', '>=', now()->subSeconds(15))
            ->first();

        if ($recentPemesananCreation) {
            return; // Skip logging if recent similar pemesanan creation exists
        }

        ActivityLog::create([
            'user_id' => $userId,
            'action' => 'created',
            'model_type' => 'App\Models\PemesananProduk',
            'model_id' => $pemesananData['id'] ?? null,
            'description' => $description,
            'old_values' => [],
            'new_values' => $pemesananData,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log pemesanan produk update activity with detailed information.
     */
    public static function logPemesananProdukUpdate(array $oldData, array $newData): void
    {
        $userId = Auth::id();
        $userName = $newData['user_name'] ?? $oldData['user_name'] ?? 'Unknown User';
        $productName = $newData['product_name'] ?? $oldData['product_name'] ?? 'Unknown Product';
        $totalHarga = $newData['total_harga'] ?? $oldData['total_harga'] ?? 0;
        $formattedHarga = number_format($totalHarga, 0, ',', '.');
        $kategori = $newData['kategori'] ?? $oldData['kategori'] ?? 'Unknown';
        $jumlah = $newData['jumlah'] ?? $oldData['jumlah'] ?? 1;

        // Calculate subtotal (total_harga * jumlah)
        $subtotal = $totalHarga * $jumlah;
        $formattedSubtotal = number_format($subtotal, 0, ',', '.');

        $description = "Mengedit Pemesanan Produk: {$userName}{$jumlah} Qty {$jumlah} {$formattedHarga}/{$kategori} Sub Total {$formattedSubtotal}";

        // Check for duplicate pemesanan update entries within 10 seconds
        $recentPemesananUpdate = ActivityLog::where('user_id', $userId)
            ->where('action', 'updated')
            ->where('description', $description)
            ->where('created_at', '>=', now()->subSeconds(10))
            ->first();

        if ($recentPemesananUpdate) {
            return; // Skip logging if recent similar pemesanan update exists
        }

        ActivityLog::create([
            'user_id' => $userId,
            'action' => 'updated',
            'model_type' => 'App\Models\PemesananProduk',
            'model_id' => $newData['id'] ?? $oldData['id'] ?? null,
            'description' => $description,
            'old_values' => $oldData,
            'new_values' => $newData,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log pemesanan produk deletion activity with detailed information.
     */
    public static function logPemesananProdukDeletion(array $pemesananData): void
    {
        $userId = Auth::id();
        $userName = $pemesananData['user_name'] ?? 'Unknown User';
        $productName = $pemesananData['product_name'] ?? 'Unknown Product';
        $totalHarga = $pemesananData['total_harga'] ?? 0;
        $formattedHarga = number_format($totalHarga, 0, ',', '.');
        $kategori = $pemesananData['kategori'] ?? 'Unknown';
        $jumlah = $pemesananData['jumlah'] ?? 1;

        // Calculate subtotal (total_harga * jumlah)
        $subtotal = $totalHarga * $jumlah;
        $formattedSubtotal = number_format($subtotal, 0, ',', '.');

        $description = "Menghapus Pemesanan Produk: {$userName}{$jumlah} Qty {$jumlah} {$formattedHarga}/{$kategori} Sub Total {$formattedSubtotal}";

        // Check for duplicate pemesanan deletion entries within 10 seconds
        $recentPemesananDeletion = ActivityLog::where('user_id', $userId)
            ->where('action', 'deleted')
            ->where('description', $description)
            ->where('created_at', '>=', now()->subSeconds(10))
            ->first();

        if ($recentPemesananDeletion) {
            return; // Skip logging if recent similar pemesanan deletion exists
        }

        ActivityLog::create([
            'user_id' => $userId,
            'action' => 'deleted',
            'model_type' => 'App\Models\PemesananProduk',
            'model_id' => $pemesananData['id'] ?? null,
            'description' => $description,
            'old_values' => $pemesananData,
            'new_values' => [],
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Get recent activities with pagination.
     */
    public static function getRecentActivities(int $limit = 10)
    {
        return ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }
}

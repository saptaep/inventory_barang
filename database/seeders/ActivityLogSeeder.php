<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ActivityLog;
use App\Models\User;
use Carbon\Carbon;

class ActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::take(5)->get();
        
        $actions = ['login', 'logout', 'create', 'update', 'delete', 'print'];
        $models = ['App\Models\User', 'App\Models\Produk', 'App\Models\PemesananProduk'];
        
        $activities = [];
        
        for ($i = 0; $i < 20; $i++) {
            $user = $users->random();
            $action = $actions[array_rand($actions)];
            $modelType = $models[array_rand($models)];
            
            $activities[] = [
                'user_id' => $user->id,
                'action' => $action,
                'model_type' => $modelType,
                'model_id' => rand(1, 10),
                'description' => $this->getDescription($action, $modelType),
                'created_at' => Carbon::now()->subDays(rand(0, 7))->subHours(rand(0, 23)),
                'updated_at' => Carbon::now(),
            ];
        }
        
        ActivityLog::insert($activities);
    }
    
    private function getDescription($action, $modelType)
    {
        $modelName = $this->getModelName($modelType);
        
        $descriptions = [
            'login' => 'User logged in successfully',
            'logout' => 'User logged out',
            'create' => 'Membuat ' . $modelName . ' baru',
            'update' => 'Memperbarui data ' . $modelName,
            'delete' => 'Menghapus ' . $modelName,
            'print' => 'Mencetak laporan',
        ];
        
        return $descriptions[$action] ?? 'Melakukan aksi: ' . $action;
    }
    
    private function getModelName($modelType)
    {
        $modelNames = [
            'App\Models\User' => 'user',
            'App\Models\Produk' => 'product',
            'App\Models\PemesananProduk' => 'order item',
        ];
        
        return $modelNames[$modelType] ?? 'item';
    }
}

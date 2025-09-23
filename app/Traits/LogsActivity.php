<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    /**
     * Boot the trait.
     */
    public static function bootLogsActivity()
    {
        static::created(function (Model $model) {
            // Skip logging for User model login/logout activities
            // These are handled by dedicated event listeners
            if (get_class($model) === 'App\Models\User' && in_array($model->getOriginal('action') ?? '', ['login', 'logout'])) {
                return;
            }

            // Skip automatic logging for PemesananProduk - handled manually in controllers
            if (get_class($model) === 'App\Models\PemesananProduk') {
                return;
            }

            $model->logActivity('created');
        });

        static::updated(function (Model $model) {
            // Skip logging for User model login/logout activities
            // These are handled by dedicated event listeners
            if (get_class($model) === 'App\Models\User' && in_array($model->getOriginal('action') ?? '', ['login', 'logout'])) {
                return;
            }

            // Skip automatic logging for PemesananProduk - handled manually in controllers
            if (get_class($model) === 'App\Models\PemesananProduk') {
                return;
            }

            $model->logActivity('updated');
        });

        static::deleted(function (Model $model) {
            // Skip logging for User model login/logout activities
            // These are handled by dedicated event listeners
            if (get_class($model) === 'App\Models\User' && in_array($model->getOriginal('action') ?? '', ['login', 'logout'])) {
                return;
            }

            // Skip automatic logging for PemesananProduk - handled manually in controllers
            if (get_class($model) === 'App\Models\PemesananProduk') {
                return;
            }

            $model->logActivity('deleted');
        });
    }

    /**
     * Initialize the trait.
     */
    public function initializeLogsActivity()
    {
        static::bootLogsActivity();
        $this->with[] = 'activityLogs';
    }

    /**
     * Log an activity.
     */
    public function logActivity(string $action, array $oldValues = [], array $newValues = [])
    {
        $description = $this->getActivityDescription($action);

        // Get user ID - try Auth first, then fallback to session or request
        $userId = Auth::id();

        // If no authenticated user, try to get user_id from the model if it exists
        if (!$userId && isset($this->user_id)) {
            $userId = $this->user_id;
        }

        // If still no user ID, use 0 for system actions
        $userId = $userId ?: 0;

        // Enhanced duplicate prevention with different time windows based on action type
        $timeWindow = $this->getDuplicateTimeWindow($action);

        // Check for duplicate entries within the specified time window
        $recentActivity = ActivityLog::where('user_id', $userId)
            ->where('action', $action)
            ->where('model_type', get_class($this))
            ->where('model_id', $this->getKey())
            ->where('description', $description)
            ->where('ip_address', Request::ip())
            ->where('created_at', '>=', now()->subSeconds($timeWindow))
            ->first();

        if ($recentActivity) {
            return; // Skip logging if recent similar activity exists
        }

        ActivityLog::create([
            'user_id' => $userId,
            'action' => $action,
            'model_type' => get_class($this),
            'model_id' => $this->getKey(),
            'description' => $description,
            'old_values' => !empty($oldValues) ? $oldValues : ($action === 'updated' ? $this->getOriginal() : []),
            'new_values' => !empty($newValues) ? $newValues : ($action !== 'deleted' ? $this->getAttributes() : []),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Get the activity description.
     */
    protected function getActivityDescription(string $action): string
    {
        $modelName = class_basename($this);

        // For PemesananProduk, use custom description method if available
        if (get_class($this) === 'App\Models\PemesananProduk' && method_exists($this, 'getActivityDescription')) {
            return $this->getActivityDescription($action);
        }

        return match($action) {
            'created' => "Menambahkan {$modelName} baru: {$this->getIdentifier()}",
            'updated' => "Memperbarui {$modelName}: {$this->getIdentifier()}",
            'deleted' => "Menghapus {$modelName}: {$this->getIdentifier()}",
            'login' => 'User login ke sistem',
            'logout' => 'User logout dari sistem',
            'print' => "Mencetak laporan {$modelName}",
            default => "Melakukan aksi {$action} pada {$modelName}: {$this->getIdentifier()}",
        };
    }

    /**
     * Get identifier for the model (name, title, or ID).
     */
    protected function getIdentifier(): string
    {
        return $this->name ?? $this->title ?? $this->getKey();
    }

    /**
     * Get the time window for duplicate prevention based on action type.
     */
    protected function getDuplicateTimeWindow(string $action): int
    {
        return match($action) {
            'created' => 30, // 30 seconds for creation activities
            'updated' => 15, // 15 seconds for update activities
            'deleted' => 10, // 10 seconds for delete activities
            'login', 'logout' => 60, // 60 seconds for auth activities
            'print' => 10, // 10 seconds for print activities
            default => 10, // Default 10 seconds
        };
    }

    /**
     * Get the activity logs for this model.
     */
    public function activityLogs()
    {
        return $this->morphMany(ActivityLog::class, 'model');
    }
}

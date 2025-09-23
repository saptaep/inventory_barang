<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupDuplicateActivityLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'activity-logs:cleanup-duplicates {--dry-run : Show what would be deleted without actually deleting}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove duplicate activity log entries';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting cleanup of duplicate activity logs...');

        if ($this->option('dry-run')) {
            $this->info('DRY RUN MODE - No changes will be made');
        }

        // Find duplicates based on user_id, action, description, ip_address, and created_at
        $duplicates = DB::table('activity_logs')
            ->select('user_id', 'action', 'description', 'ip_address', 'created_at', DB::raw('COUNT(*) as count'))
            ->groupBy('user_id', 'action', 'description', 'ip_address', 'created_at')
            ->having('count', '>', 1)
            ->get();

        if ($duplicates->isEmpty()) {
            $this->info('No duplicate activity logs found.');
            return;
        }

        $this->info("Found {$duplicates->count()} groups of duplicate entries.");

        $totalToDelete = 0;
        foreach ($duplicates as $duplicate) {
            // Get all entries for this duplicate group
            $entries = ActivityLog::where('user_id', $duplicate->user_id)
                ->where('action', $duplicate->action)
                ->where('description', $duplicate->description)
                ->where('ip_address', $duplicate->ip_address)
                ->where('created_at', $duplicate->created_at)
                ->orderBy('id')
                ->get();

            // Keep the first entry, delete the rest
            $toDelete = $entries->slice(1); // All except the first one
            $totalToDelete += $toDelete->count();

            if (!$this->option('dry-run')) {
                foreach ($toDelete as $entry) {
                    $entry->delete();
                }
            }

            $this->line("Group (user_id: {$duplicate->user_id}, action: {$duplicate->action}): {$toDelete->count()} duplicates");
        }

        if ($this->option('dry-run')) {
            $this->info("DRY RUN: Would delete {$totalToDelete} duplicate entries.");
        } else {
            $this->info("Successfully deleted {$totalToDelete} duplicate entries.");
        }

        return self::SUCCESS;
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs.
     */
    public function index()
    {
        // Ambil aktivitas user terbaru dengan pagination
        $userActivities = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(100);

        return view('admin.logs.index', compact('userActivities'));
    }

    /**
     * Remove the specified activity log.
     */
    public function destroy($id)
    {
        try {
            $activityLog = ActivityLog::findOrFail($id);
            $activityLog->delete();

            return response()->json([
                'success' => true,
                'message' => 'Log aktivitas berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus log aktivitas'
            ], 500);
        }
    }

    /**
     * Remove multiple activity logs.
     */
    public function bulkDestroy(Request $request)
    {
        try {
            $ids = $request->input('ids', []);

            if (empty($ids)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada log yang dipilih'
                ], 400);
            }

            $deletedCount = ActivityLog::whereIn('id', $ids)->delete();

            return response()->json([
                'success' => true,
                'message' => "{$deletedCount} log aktivitas berhasil dihapus"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus log aktivitas'
            ], 500);
        }
    }
}

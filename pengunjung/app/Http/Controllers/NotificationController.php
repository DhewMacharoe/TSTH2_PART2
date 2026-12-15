<?php

namespace App\Http\Controllers;

use App\Services\UnifiedNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function summary(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['total_unread' => 0, 'db_notifications' => [], 'warehouse_items' => []], 401);
        }

        $summary = UnifiedNotificationService::getSummaryForUser($user, false);

        return response()
            ->json(array_merge(['success' => true], $summary))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function markAsRead(Request $request, string $id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        UnifiedNotificationService::markDbNotificationRead($user, $id);
        $summary = UnifiedNotificationService::getSummaryForUser($user, false);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success'      => true,
                'unread_count' => $summary['total_unread'],
                'summary'      => $summary,
            ]);
        }

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markKeyAsRead(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'key' => 'required|string|max:150',
        ]);

        UnifiedNotificationService::markKeyRead($user, $validated['key']);
        $summary = UnifiedNotificationService::getSummaryForUser($user, false);

        return response()->json([
            'success'      => true,
            'unread_count' => $summary['total_unread'],
            'summary'      => $summary,
        ]);
    }

    public function markAllAsRead(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        UnifiedNotificationService::markAllRead($user);
        $summary = UnifiedNotificationService::getSummaryForUser($user, false);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success'      => true,
                'unread_count' => $summary['total_unread'],
                'summary'      => $summary,
            ]);
        }

        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }
}

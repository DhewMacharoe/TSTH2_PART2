<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ObrolanPermintaan;
use App\Models\PermintaanBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermintaanChatController extends Controller
{
    private function canAccessChat($user, PermintaanBarang $permintaan): bool
    {
        if (!$user) {
            return false;
        }
        if ($permintaan->user_id === $user->id || $user->role === 'pimpinan') {
            return true;
        }
        if ($user->isPicGudang() && $permintaan->jenis_barang !== 'lab') {
            return true;
        }
        if ($user->isPicLab() && $permintaan->jenis_barang === 'lab') {
            return true;
        }
        return false;
    }

    // ─── CHAT: GET ────────────────────────────────────────────────────────────
    public function getChat($id)
    {
        $permintaan = PermintaanBarang::findOrFail($id);
        $user       = Auth::user();

        if (!$this->canAccessChat($user, $permintaan)) {
            return response()->json(['error' => 'Anda tidak memiliki akses ke forum diskusi ini.'], 403);
        }

        $chats = $permintaan->chats()
            ->with('user:id,name,role,profile_photo')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(fn($c) => [
                'id'          => $c->id,
                'message'     => $c->message,
                'user_id'     => $c->user_id,
                'user_name'   => $c->user?->display_name ?? $c->user?->name ?? 'Pengguna',
                'user_role'   => $c->user?->role ?? '',
                'user_avatar' => $c->user?->profile_photo_url,
                'is_mine'     => $c->user_id === $user->id,
                'created_at'  => $c->created_at ? $c->created_at->format('d M Y, H:i') : '',
            ]);

        return response()->json([
            'chats'             => $chats,
            'csrf_token'        => csrf_token(),
            'is_forum_active'   => $permintaan->isForumActive(),
            'forum_ends_at'     => $permintaan->forum_ends_at?->toISOString(),
            'days_left'         => $permintaan->forumDaysLeft(),
            'permintaan_id'     => $permintaan->id,
            'permintaan_status' => $permintaan->status,
            'barang_name'       => $permintaan->barang?->nama_barang,
            'permintaaner_name' => $permintaan->user?->display_name ?? $permintaan->user?->name ?? 'Pemohon',
        ]);
    }

    // ─── CHAT: STORE ─────────────────────────────────────────────────────────
    public function storeChat(Request $request, $id)
    {
        $message = $request->input('message');
        if (!is_string($message) || trim($message) === '') {
            $jsonBody = json_decode((string) $request->getContent(), true);
            if (is_array($jsonBody) && isset($jsonBody['message'])) {
                $message = (string) $jsonBody['message'];
                $request->merge(['message' => $message]);
            }
        }

        $request->validate(['message' => 'required|string|max:2000']);

        $permintaan = PermintaanBarang::findOrFail($id);
        $user       = Auth::user();

        if (!$this->canAccessChat($user, $permintaan)) {
            return response()->json(['error' => 'Anda tidak memiliki akses ke forum diskusi ini.'], 403);
        }
        if (!$permintaan->isForumActive()) {
            return response()->json(['error' => 'Forum telah berakhir.'], 403);
        }

        $chat = ObrolanPermintaan::create([
            'permintaan_barang_id' => $permintaan->id,
            'user_id'              => $user->id,
            'message'              => trim((string) $request->input('message')),
            'channel'              => 'permintaan',
        ]);

        return response()->json([
            'id'          => $chat->id,
            'message'     => $chat->message,
            'user_id'     => $user->id,
            'user_name'   => $user->display_name ?? $user->name,
            'user_role'   => $user->role,
            'user_avatar' => $user->profile_photo_url,
            'is_mine'     => true,
            'created_at'  => $chat->created_at ? $chat->created_at->format('d M Y, H:i') : now()->format('d M Y, H:i'),
        ]);
    }
}

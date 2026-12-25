<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * NotificationController - Mengelola pusat notifikasi in-app pengguna dan status pembacaan notifikasi.
 */
class NotificationController extends Controller
{
    /**
     * Menampilkan halaman pusat notifikasi pengguna.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $filter = $request->query('filter', 'all');

        if ($filter === 'unread') {
            $notifications = $user->unreadNotifications()->paginate(15);
        } else {
            $notifications = $user->notifications()->paginate(15);
        }

        return view('notifications.index', compact('notifications', 'filter'));
    }

    /**
     * Tandai notifikasi spesifik sebagai sudah dibaca lalu alihkan ke URL tujuan.
     */
    public function markAsRead(string $id): RedirectResponse
    {
        $notification = Auth::user()->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->markAsRead();
            $targetUrl = $notification->data['url'] ?? route('notifications.index');
            return redirect($targetUrl);
        }

        return back();
    }

    /**
     * Tandai seluruh notifikasi yang belum dibaca sebagai sudah dibaca.
     */
    public function markAllAsRead(): RedirectResponse
    {
        Auth::user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Seluruh notifikasi berhasil ditandai sebagai dibaca.');
    }
}

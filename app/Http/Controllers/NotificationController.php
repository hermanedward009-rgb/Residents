<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()->notifications()->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function unreadCount()
    {
        return response()->json([
            'count' => Auth::user()->unreadNotifications()->count(),
        ]);
    }

    public function feed(Request $request)
    {
        $request->validate([
            'since' => ['nullable', 'date'],
        ]);

        $user = Auth::user();
        $query = $user->unreadNotifications()->orderByDesc('created_at');

        if ($request->filled('since')) {
            $query->where('created_at', '>', $request->date('since'));
        } else {
            $query->limit(8);
        }

        $items = $query->get()->map(function ($notification) {
            $data = $notification->data;

            return [
                'id' => $notification->id,
                'title' => $data['title'] ?? 'Notification',
                'message' => $data['message'] ?? '',
                'url' => $data['url'] ?? route('dashboard'),
                'icon' => $data['icon'] ?? 'bell',
                'created_at' => $notification->created_at?->toIso8601String(),
            ];
        });

        return response()->json([
            'count' => $user->unreadNotifications()->count(),
            'items' => $items,
        ]);
    }

    public function markRead(Request $request, string $id)
    {
        $notification = Auth::user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        if ($request->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        $url = $notification->data['url'] ?? route('dashboard');

        return redirect($url);
    }

    public function markAllRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read.');
    }
}
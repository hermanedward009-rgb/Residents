<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Services\PortalNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementAdminController extends Controller
{
    public function create()
    {
        return view('admin.announcements-create');
    }

    public function store(Request $request, PortalNotifier $notifier)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:8000'],
            'is_pinned' => ['boolean'],
        ]);

        $announcement = Announcement::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'body' => $validated['body'],
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        ActivityLog::record('announcement', "Published: {$announcement->title}");
        $notifier->notifyApprovedResidents(
            'New announcement',
            $announcement->title,
            route('announcements.index'),
            'megaphone'
        );

        return redirect()->route('announcements.index')->with('success', 'Announcement published.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('success', 'Announcement removed.');
    }
}
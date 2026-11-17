<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('author')
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(12);

        return view('announcements.index', compact('announcements'));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ElectricityPayment;
use App\Models\ElectricityRoundArchive;
use App\Models\InternetPayment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $pendingRegistrations = User::where('approval_status', 'pending')->count();
        $pendingPayments = ElectricityPayment::where('status', 'pending')->count();
        $pendingInternet = InternetPayment::where('status', 'pending')->count();
        $recentLogs = ActivityLog::with('user')->latest()->take(10)->get();
        $activityCount = ActivityLog::count();
        $notificationCount = DB::table('notifications')->count();

        $latestCompletedRound = ElectricityRoundArchive::query()
            ->orderByDesc('round_number')
            ->first();

        return view('admin.dashboard', compact(
            'pendingRegistrations',
            'pendingPayments',
            'pendingInternet',
            'recentLogs',
            'activityCount',
            'notificationCount',
            'latestCompletedRound',
        ));
    }

    public function clearActivity(): RedirectResponse
    {
        $deleted = ActivityLog::query()->delete();

        ActivityLog::record('activity_cleared', "Administrator cleared {$deleted} activity log entries.");

        return back()->with('success', "Cleared {$deleted} activity log entries.");
    }

    public function clearNotifications(): RedirectResponse
    {
        $deleted = DB::table('notifications')->delete();

        ActivityLog::record('notifications_cleared', "Administrator cleared {$deleted} notifications.");

        return back()->with('success', "Cleared {$deleted} notifications for all users.");
    }
}

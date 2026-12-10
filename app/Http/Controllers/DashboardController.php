<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdvicePost;
use App\Models\Announcement;
use App\Models\CleaningSchedule;
use App\Models\ElectricityPayment;
use App\Models\ElectricityRoundArchive;
use App\Models\ElectricitySetting;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $settings = ElectricitySetting::current();
        $todayDow = Carbon::now()->dayOfWeek;

        $stats = [
            'total_rooms' => Room::count(),
            'registered_members' => User::where('role', 'resident')->where('approval_status', 'approved')->count(),
            'electricity_verified' => ElectricityPayment::where('status', 'verified')->count(),
            'electricity_pending' => ElectricityPayment::where('status', 'pending')->count(),
            'upcoming_cleaning' => CleaningSchedule::with('room')->where('day_of_week', $todayDow)->get(),
            'announcements_count' => Announcement::count(),
        ];

        if ($settings && $settings->contribution_amount && $settings->period_end) {
            $stats['outstanding'] = User::where('role', 'resident')
                ->where('approval_status', 'approved')
                ->whereDoesntHave('electricityPayments', function ($q) use ($settings) {
                    $q->where('status', 'verified')
                        ->whereBetween('payment_date', [$settings->period_start, $settings->period_end]);
                })
                ->count();
        } else {
            $stats['outstanding'] = null;
        }

        $stats['total_collected'] = ElectricityPayment::where('status', 'verified')->sum('amount');
        $stats['pending_amount'] = ElectricityPayment::where('status', 'pending')->sum('amount');

        $recentActivities = ActivityLog::with('user')->latest()->take(8)->get();
        $latestAdvice = AdvicePost::with('user.room')->latest()->take(3)->get();
        $upcomingCleaning = CleaningSchedule::with('room')->orderBy('day_of_week')->get();
        $recentAnnouncements = Announcement::with('author')->latest()->take(5)->get();
        $recentPayments = ElectricityPayment::with(['user', 'room'])->latest()->take(5)->get();

        $latestCompletedRound = ElectricityRoundArchive::query()
            ->orderByDesc('round_number')
            ->first();

        return view('dashboard.index', compact(
            'stats', 'recentActivities', 'latestAdvice',
            'upcomingCleaning', 'recentAnnouncements', 'recentPayments', 'settings',
            'latestCompletedRound',
        ));
    }
}

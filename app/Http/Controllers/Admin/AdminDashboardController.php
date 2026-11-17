<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ElectricityPayment;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $pendingRegistrations = User::where('approval_status', 'pending')->count();
        $pendingPayments = ElectricityPayment::where('status', 'pending')->count();
        $recentLogs = ActivityLog::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact('pendingRegistrations', 'pendingPayments', 'recentLogs'));
    }
}
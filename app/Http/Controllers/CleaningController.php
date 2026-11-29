<?php

namespace App\Http\Controllers;

use App\Models\CleaningCompletion;
use App\Models\CleaningSchedule;
use App\Models\User;
use Carbon\Carbon;

class CleaningController extends Controller
{
    public function index()
    {
        $schedules = CleaningSchedule::with(['room.activeResidents', 'resident.room'])
            ->orderBy('day_of_week')
            ->orderBy('sort_order')
            ->get();

        $days = collect(range(0, 6))->map(fn ($d) => [
            'day' => $d,
            'name' => Carbon::now()->startOfWeek()->addDays($d)->format('l'),
            'items' => $schedules->where('day_of_week', $d),
        ]);

        $toiletSmall = $schedules->where('facility', 'toilet_small')->sortBy('day_of_week')->values();
        $toiletLarge = $schedules->where('facility', 'toilet_large')->sortBy('day_of_week')->values();

        $toiletSmallTeam = User::query()
            ->with('room')
            ->where('role', 'resident')
            ->where('approval_status', 'approved')
            ->where('toilet_duty', 'toilet_small')
            ->orderBy('name')
            ->get();

        $toiletLargeTeam = User::query()
            ->with('room')
            ->where('role', 'resident')
            ->where('approval_status', 'approved')
            ->where('toilet_duty', 'toilet_large')
            ->orderBy('name')
            ->get();

        $recentCompletions = CleaningCompletion::with('room')->latest()->take(14)->get();

        return view('cleaning.index', compact(
            'days',
            'schedules',
            'recentCompletions',
            'toiletSmall',
            'toiletLarge',
            'toiletSmallTeam',
            'toiletLargeTeam',
        ));
    }
}
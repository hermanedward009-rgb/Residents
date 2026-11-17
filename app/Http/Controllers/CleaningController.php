<?php

namespace App\Http\Controllers;

use App\Models\CleaningCompletion;
use App\Models\CleaningSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CleaningController extends Controller
{
    public function index()
    {
        $schedules = CleaningSchedule::with('room')->orderBy('day_of_week')->get();
        $days = collect(range(0, 6))->map(fn ($d) => [
            'day' => $d,
            'name' => Carbon::now()->startOfWeek()->addDays($d)->format('l'),
            'items' => $schedules->where('day_of_week', $d),
        ]);

        $toiletSmall = $schedules->where('facility', 'toilet_small');
        $toiletLarge = $schedules->where('facility', 'toilet_large');
        $roomAreas = $schedules->where('facility', 'room');

        $recentCompletions = CleaningCompletion::with('room')->latest()->take(14)->get();

        return view('cleaning.index', compact('days', 'schedules', 'recentCompletions', 'toiletSmall', 'toiletLarge', 'roomAreas'));
    }
}
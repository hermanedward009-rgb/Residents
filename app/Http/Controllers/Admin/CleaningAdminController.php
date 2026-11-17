<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CleaningCompletion;
use App\Models\CleaningSchedule;
use App\Models\Room;
use App\Services\PortalNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CleaningAdminController extends Controller
{
    public function index()
    {
        $schedules = CleaningSchedule::with('room')->orderBy('day_of_week')->orderBy('sort_order')->get();
        $rooms = Room::orderBy('number')->get();

        return view('admin.cleaning', compact('schedules', 'rooms'));
    }

    public function toiletTimetable()
    {
        $rooms = Room::orderBy('number')->get();
        $days = CleaningSchedule::dayNames();

        $grid = [];
        foreach (CleaningSchedule::TOILET_FACILITIES as $facility) {
            for ($d = 0; $d < 7; $d++) {
                $grid[$facility][$d] = CleaningSchedule::query()
                    ->where('facility', $facility)
                    ->where('day_of_week', $d)
                    ->first();
            }
        }

        return view('admin.cleaning-toilets', compact('rooms', 'days', 'grid'));
    }

    public function syncToiletTimetable(Request $request, PortalNotifier $notifier)
    {
        $validated = $request->validate([
            'timetable' => ['required', 'array'],
            'timetable.toilet_small' => ['array'],
            'timetable.toilet_large' => ['array'],
            'notes' => ['nullable', 'array'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach (CleaningSchedule::TOILET_FACILITIES as $facility) {
                for ($day = 0; $day < 7; $day++) {
                    $roomId = $validated['timetable'][$facility][$day] ?? null;
                    $notes = $validated['notes'][$facility][$day] ?? null;

                    if (! $roomId) {
                        CleaningSchedule::query()
                            ->where('facility', $facility)
                            ->where('day_of_week', $day)
                            ->delete();

                        continue;
                    }

                    CleaningSchedule::updateOrCreate(
                        ['facility' => $facility, 'day_of_week' => $day],
                        [
                            'room_id' => $roomId,
                            'notes' => $notes,
                            'sort_order' => $day,
                        ]
                    );
                }
            }
        });

        $notifier->notifyApprovedResidents(
            'Toilet timetable updated',
            'The Block L small & large toilet cleaning rota was arranged by the administrator.',
            route('cleaning.index')
        );

        return redirect()->route('admin.cleaning.toilets')->with('success', 'Toilet timetable saved.');
    }

    public function reorderToiletDay(Request $request)
    {
        $validated = $request->validate([
            'facility' => ['required', 'in:toilet_small,toilet_large'],
            'day_order' => ['required', 'array', 'size:7'],
            'day_order.*' => ['integer', 'min:0', 'max:6'],
        ]);

        foreach ($validated['day_order'] as $sort => $dayOfWeek) {
            CleaningSchedule::query()
                ->where('facility', $validated['facility'])
                ->where('day_of_week', $dayOfWeek)
                ->update(['sort_order' => $sort]);
        }

        return back()->with('success', 'Day order updated.');
    }

    public function store(Request $request, PortalNotifier $notifier)
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'facility' => ['required', 'in:room,toilet_small,toilet_large'],
            'day_of_week' => ['required', 'integer', 'min:0', 'max:6'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $keys = in_array($validated['facility'], CleaningSchedule::TOILET_FACILITIES, true)
            ? ['facility' => $validated['facility'], 'day_of_week' => $validated['day_of_week']]
            : [
                'room_id' => $validated['room_id'],
                'day_of_week' => $validated['day_of_week'],
                'facility' => $validated['facility'],
            ];

        CleaningSchedule::updateOrCreate(
            $keys,
            [
                'room_id' => $validated['room_id'],
                'notes' => $validated['notes'] ?? null,
            ]
        );

        $room = Room::find($validated['room_id']);
        $facility = CleaningSchedule::FACILITIES[$validated['facility']] ?? 'Area';
        $notifier->notifyApprovedResidents(
            'Cleaning schedule updated',
            "{$facility}: {$room->registeredMemberNames()} on duty.",
            route('cleaning.index')
        );

        return back()->with('success', 'Schedule saved.');
    }

    public function update(Request $request, CleaningSchedule $schedule, PortalNotifier $notifier)
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'facility' => ['required', 'in:room,toilet_small,toilet_large'],
            'day_of_week' => ['required', 'integer', 'min:0', 'max:6'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $conflict = CleaningSchedule::query()
            ->where('id', '!=', $schedule->id)
            ->where('facility', $validated['facility'])
            ->where('day_of_week', $validated['day_of_week'])
            ->exists();

        if ($conflict && in_array($validated['facility'], CleaningSchedule::TOILET_FACILITIES, true)) {
            return back()->withErrors(['day_of_week' => 'This toilet already has an assignment for that day. Use the toilet timetable to replace it.']);
        }

        $schedule->update($validated);

        $room = Room::find($validated['room_id']);
        $facility = CleaningSchedule::FACILITIES[$validated['facility']] ?? 'Area';
        $notifier->notifyApprovedResidents(
            'Cleaning schedule updated',
            "{$facility}: {$room->registeredMemberNames()} on duty.",
            route('cleaning.index')
        );

        return back()->with('success', 'Schedule updated.');
    }

    public function destroy(CleaningSchedule $schedule)
    {
        $schedule->delete();

        return back()->with('success', 'Schedule entry removed.');
    }

    public function complete(Request $request)
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'facility' => ['required', 'in:room,toilet_small,toilet_large'],
            'scheduled_date' => ['required', 'date'],
        ]);

        CleaningCompletion::updateOrCreate(
            [
                'room_id' => $validated['room_id'],
                'scheduled_date' => $validated['scheduled_date'],
                'facility' => $validated['facility'],
            ],
            [
                'completed' => true,
                'marked_by' => Auth::id(),
                'completed_at' => now(),
            ]
        );

        return back()->with('success', 'Cleaning marked complete.');
    }
}
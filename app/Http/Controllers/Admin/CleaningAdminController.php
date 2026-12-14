<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CleaningCompletion;
use App\Models\CleaningSchedule;
use App\Models\Room;
use App\Models\User;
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
        $days = CleaningSchedule::dayNames();
        $residents = User::query()
            ->with('room')
            ->where('role', 'resident')
            ->where('approval_status', 'approved')
            ->orderBy('name')
            ->get();

        $byDuty = [
            'toilet_small' => $residents->where('toilet_duty', 'toilet_small')->values(),
            'toilet_large' => $residents->where('toilet_duty', 'toilet_large')->values(),
            'unset' => $residents->whereNull('toilet_duty')->values(),
        ];

        $grid = [];
        foreach (CleaningSchedule::TOILET_FACILITIES as $facility) {
            for ($d = 0; $d < 7; $d++) {
                $grid[$facility][$d] = CleaningSchedule::query()
                    ->with('resident')
                    ->where('facility', $facility)
                    ->where('day_of_week', $d)
                    ->first();
            }
        }

        return view('admin.cleaning-toilets', compact('days', 'grid', 'residents', 'byDuty'));
    }

    public function syncMemberToiletDuty(Request $request)
    {
        $validated = $request->validate([
            'duties' => ['required', 'array'],
            'duties.*' => ['nullable', 'in:toilet_small,toilet_large'],
        ]);

        foreach ($validated['duties'] as $userId => $duty) {
            $user = User::where('id', $userId)->where('role', 'resident')->first();
            if (! $user) {
                continue;
            }

            $user->update(['toilet_duty' => $duty ?: null]);

            if ($duty === null) {
                CleaningSchedule::query()
                    ->whereIn('facility', CleaningSchedule::TOILET_FACILITIES)
                    ->where('user_id', $user->id)
                    ->delete();
            }
        }

        return back()->with('success', 'Member toilet assignments (small / large) saved.');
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
                    $userId = $validated['timetable'][$facility][$day] ?? null;
                    $notes = $validated['notes'][$facility][$day] ?? null;

                    if (! $userId) {
                        CleaningSchedule::query()
                            ->where('facility', $facility)
                            ->where('day_of_week', $day)
                            ->delete();

                        continue;
                    }

                    $resident = User::query()
                        ->where('id', $userId)
                        ->where('role', 'resident')
                        ->where('approval_status', 'approved')
                        ->first();

                    if (! $resident) {
                        continue;
                    }

                    if ($resident->toilet_duty && $resident->toilet_duty !== $facility) {
                        continue;
                    }

                    CleaningSchedule::updateOrCreate(
                        ['facility' => $facility, 'day_of_week' => $day],
                        [
                            'user_id' => $resident->id,
                            'room_id' => $resident->room_id,
                            'notes' => $notes,
                            'sort_order' => $day,
                        ]
                    );
                }
            }
        });

        $assignees = User::query()
            ->whereIn('id', CleaningSchedule::query()
                ->whereIn('facility', CleaningSchedule::TOILET_FACILITIES)
                ->whereNotNull('user_id')
                ->distinct()
                ->pluck('user_id'))
            ->get();

        $notifier->notifyUsers(
            $assignees,
            'Toilet timetable updated',
            'Your toilet cleaning assignment may have changed. Open the schedule to confirm.',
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

        $this->notifyResidentsAboutCleaningChange($notifier, $validated['room_id'], $validated['facility'], $keys);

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

        $this->notifyResidentsAboutCleaningChange($notifier, $validated['room_id'], $validated['facility'], ['id' => $schedule->id]);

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

    /**
     * @param  array<string, mixed>  $scheduleKeys
     */
    protected function notifyResidentsAboutCleaningChange(
        PortalNotifier $notifier,
        int $roomId,
        string $facility,
        array $scheduleKeys,
    ): void {
        $facilityLabel = CleaningSchedule::FACILITIES[$facility] ?? 'Cleaning';
        $schedule = CleaningSchedule::query()->where($scheduleKeys)->first();

        if (in_array($facility, CleaningSchedule::TOILET_FACILITIES, true) && $schedule?->user_id) {
            $assignee = User::query()->find($schedule->user_id);
            if ($assignee) {
                $notifier->notifyUser(
                    $assignee,
                    'Cleaning schedule updated',
                    "{$facilityLabel}: you have a cleaning assignment update.",
                    route('cleaning.index')
                );
            }

            return;
        }

        $room = Room::query()->find($roomId);
        if (! $room) {
            return;
        }

        $notifier->notifyUsers(
            $room->activeResidents()->get(),
            'Cleaning schedule updated',
            "{$facilityLabel} for {$room->label} was updated.",
            route('cleaning.index')
        );
    }
}

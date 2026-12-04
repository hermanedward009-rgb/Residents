<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ElectricityPayment;
use App\Models\ElectricitySetting;
use App\Models\Room;
use App\Models\User;
use App\Services\ElectricityPaymentRecorder;
use App\Services\PortalNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ElectricityController extends Controller
{
    public function index(Request $request)
    {
        $settings = ElectricitySetting::current();

        $query = ElectricityPayment::with(['user.avatar', 'room', 'verifier'])->latest();

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }

        $payments = $query->paginate(15)->withQueryString();

        $summary = [
            'total_collected' => ElectricityPayment::where('status', 'verified')->sum('amount'),
            'pending_count' => ElectricityPayment::where('status', 'pending')->count(),
            'pending_amount' => ElectricityPayment::where('status', 'pending')->sum('amount'),
            'rejected_count' => ElectricityPayment::where('status', 'rejected')->count(),
        ];

        if ($settings && $settings->contribution_amount && $settings->period_end) {
            $verifiedRoomIds = ElectricityPayment::where('status', 'verified')
                ->whereBetween('payment_date', [$settings->period_start, $settings->period_end])
                ->pluck('room_id')->unique();
            $summary['outstanding_rooms'] = Room::count() - $verifiedRoomIds->count();
            $summary['contribution_amount'] = $settings->contribution_amount;
            $summary['period_end'] = $settings->period_end;
        }

        $rooms = Room::orderBy('number')->get();
        $residents = User::with('avatar')->where('role', 'resident')->where('approval_status', 'approved')->orderBy('name')->get();

        return view('electricity.index', compact('payments', 'summary', 'settings', 'rooms', 'residents'));
    }

    public function create()
    {
        $user = Auth::user();

        return view('electricity.create', compact('user'));
    }

    public function store(Request $request, PortalNotifier $notifier, ElectricityPaymentRecorder $recorder)
    {
        $user = Auth::user();

        $request->validate([
            'receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:6144'],
        ]);

        $payment = $recorder->record(
            $request->only(['amount', 'payment_date', 'payment_method', 'meter_token']),
            $request->file('receipt'),
            $user,
            false
        );

        ActivityLog::record('electricity_submitted', "{$user->name} submitted TZS {$payment->amount}");
        $notifier->notifyAdmins(
            'Electricity payment submitted',
            "{$user->name} ({$user->roomLabel()}) submitted TZS ".number_format($payment->amount),
            route('admin.electricity')
        );

        return redirect()->route('electricity.index')->with(
            'success',
            'Transaction submitted successfully. Wait for approval from the admin.'
        );
    }
}

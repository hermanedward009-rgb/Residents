<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\InternetPayment;
use App\Models\Room;
use App\Models\User;
use App\Services\PortalNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InternetController extends Controller
{
    public function index(Request $request)
    {
        $query = InternetPayment::with(['user', 'room', 'verifier'])->latest('payment_date')->latest('id');

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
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

        $payments = $query->paginate(20)->withQueryString();

        $summary = [
            'total_collected' => (float) InternetPayment::query()->where('status', 'verified')->sum('amount'),
            'pending_count' => InternetPayment::query()->where('status', 'pending')->count(),
            'pending_amount' => (float) InternetPayment::query()->where('status', 'pending')->sum('amount'),
            'verified_count' => InternetPayment::query()->where('status', 'verified')->count(),
        ];

        $rooms = Room::orderBy('number')->get();
        $residents = User::query()
            ->where('role', 'resident')
            ->where('approval_status', 'approved')
            ->orderBy('name')
            ->get();

        return view('internet.index', compact('payments', 'summary', 'rooms', 'residents'));
    }

    public function create()
    {
        $user = Auth::user();

        return view('internet.create', compact('user'));
    }

    public function store(Request $request, PortalNotifier $notifier)
    {
        $user = Auth::user();

        if (! $user->room_id) {
            return back()->withErrors(['room' => 'Your profile has no room assigned. Contact the admin before recording internet payment.']);
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $payment = InternetPayment::create([
            'user_id' => $user->id,
            'room_id' => $user->room_id,
            'amount' => $validated['amount'],
            'payment_date' => $validated['payment_date'],
            'status' => 'pending',
        ]);

        ActivityLog::record('internet_submitted', "{$user->name} recorded internet TZS {$payment->amount}");
        $notifier->notifyAdmins(
            'Internet payment submitted',
            "{$user->name} ({$user->roomLabel()}) submitted TZS ".number_format($payment->amount),
            route('admin.internet')
        );

        return redirect()->route('internet.index')->with(
            'success',
            'Transaction submitted successfully. Wait for approval from the admin.'
        );
    }
}

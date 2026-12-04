<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ElectricityPayment;
use App\Models\ElectricitySetting;
use App\Models\User;
use App\Services\ElectricityPaymentRecorder;
use App\Services\PortalNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ElectricityAdminController extends Controller
{
    public function index()
    {
        $payments = ElectricityPayment::with(['user.avatar', 'room'])->latest()->paginate(20);
        $settings = ElectricitySetting::current();

        return view('admin.electricity', compact('payments', 'settings'));
    }

    public function create()
    {
        $residents = User::query()
            ->with('room')
            ->where('role', 'resident')
            ->whereIn('approval_status', ['approved', 'pending'])
            ->orderBy('name')
            ->get();

        return view('admin.electricity-create', compact('residents'));
    }

    public function store(Request $request, ElectricityPaymentRecorder $recorder, PortalNotifier $notifier)
    {
        $validated = $request->validate([
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', 'resident')],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:Mobile Money,Bank,Cash,Other'],
            'meter_token' => ['required', 'string', 'max:120'],
            'receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:6144'],
            'mark_verified' => ['nullable', 'boolean'],
        ]);

        $resident = User::findOrFail($validated['user_id']);
        $verify = $request->boolean('mark_verified');

        $payment = $recorder->record(
            array_merge($validated, [
                'verified_by' => $verify ? Auth::id() : null,
            ]),
            $request->file('receipt'),
            $resident,
            $verify
        );

        ActivityLog::record(
            'electricity_submitted',
            "Admin recorded electricity for {$resident->name} · TZS ".number_format($payment->amount)
        );

        if (! $verify) {
            $notifier->notifyUser(
                $resident,
                'Electricity payment recorded',
                'An administrator recorded an electricity payment for you. It is pending verification.',
                route('electricity.index')
            );
        } else {
            $notifier->notifyUser(
                $resident,
                'Electricity payment verified',
                'An administrator recorded and verified your electricity payment.',
                route('electricity.index')
            );
        }

        return redirect()->route('admin.electricity')->with('success', 'Electricity payment recorded for '.$resident->name.'.');
    }

    public function verify(ElectricityPayment $payment, PortalNotifier $notifier)
    {
        $payment->update([
            'status' => 'verified',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        ActivityLog::record('electricity_verified', "Verified payment #{$payment->id}");
        $notifier->notifyUser(
            $payment->user,
            'Payment verified',
            'Your electricity contribution was verified.',
            route('electricity.index')
        );

        return back()->with('success', 'Payment verified.');
    }

    public function reject(Request $request, ElectricityPayment $payment, PortalNotifier $notifier)
    {
        $request->validate(['admin_notes' => ['nullable', 'string', 'max:500']]);

        $payment->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        $notifier->notifyUser(
            $payment->user,
            'Payment rejected',
            'Your electricity payment was rejected. Contact admin.',
            route('electricity.index')
        );

        return back()->with('success', 'Payment rejected.');
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'round_number' => ['required', 'integer', 'min:1', 'max:9999'],
            'contribution_amount' => ['nullable', 'numeric', 'min:0'],
            'period_start' => ['nullable', 'date'],
            'period_end' => ['nullable', 'date', 'after_or_equal:period_start'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        ElectricitySetting::create([
            ...$validated,
            'set_by' => Auth::id(),
        ]);

        ActivityLog::record('electricity_settings', 'Electricity contribution settings updated');

        return back()->with('success', 'Contribution settings saved.');
    }

    public function destroy(ElectricityPayment $payment)
    {
        $payment->loadMissing('user');

        $label = "{$payment->user->name} · TZS ".number_format($payment->amount);
        $payment->delete();

        ActivityLog::record('electricity_deleted', "Deleted electricity payment {$label}");

        return back()->with('success', 'Electricity payment deleted.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ElectricityPayment;
use App\Models\ElectricitySetting;
use App\Services\PortalNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ElectricityAdminController extends Controller
{
    public function index()
    {
        $payments = ElectricityPayment::with(['user', 'room'])->latest()->paginate(20);
        $settings = ElectricitySetting::current();

        return view('admin.electricity', compact('payments', 'settings'));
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

        if ($payment->receipt_path) {
            Storage::disk('public')->delete($payment->receipt_path);
        }

        $label = "{$payment->user->name} · TZS ".number_format($payment->amount);
        $payment->delete();

        ActivityLog::record('electricity_deleted', "Deleted electricity payment {$label}");

        return back()->with('success', 'Electricity payment deleted.');
    }
}

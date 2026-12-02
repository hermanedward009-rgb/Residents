<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\InternetPayment;
use App\Services\PortalNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InternetAdminController extends Controller
{
    public function index()
    {
        $payments = InternetPayment::with(['user', 'room', 'verifier'])
            ->latest()
            ->paginate(20);

        return view('admin.internet', compact('payments'));
    }

    public function verify(InternetPayment $payment, PortalNotifier $notifier)
    {
        $payment->update([
            'status' => 'verified',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        ActivityLog::record('internet_verified', "Verified internet payment #{$payment->id}");
        $notifier->notifyUser(
            $payment->user,
            'Internet payment approved',
            'Your internet contribution was approved by the admin.',
            route('internet.index')
        );

        return back()->with('success', 'Internet payment approved.');
    }

    public function reject(Request $request, InternetPayment $payment, PortalNotifier $notifier)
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
            'Internet payment rejected',
            'Your internet payment was rejected. Contact the admin.',
            route('internet.index')
        );

        return back()->with('success', 'Internet payment rejected.');
    }

    public function destroy(InternetPayment $payment)
    {
        $payment->loadMissing('user');
        $label = "{$payment->user->name} · TZS ".number_format($payment->amount);
        $payment->delete();

        ActivityLog::record('internet_deleted', "Deleted internet payment {$label}");

        return back()->with('success', 'Internet payment deleted.');
    }
}

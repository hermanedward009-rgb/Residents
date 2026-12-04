<?php

namespace App\Http\Controllers;

use App\Models\ElectricityPayment;
use App\Support\PersistedBinary;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ElectricityReceiptController extends Controller
{
    public function show(ElectricityPayment $payment): Response
    {
        $viewer = Auth::user();
        if (! $viewer) {
            abort(403);
        }

        if (! $viewer->isAdmin() && $payment->user_id !== $viewer->id) {
            abort(403);
        }

        $bytes = PersistedBinary::bytes($payment->receipt_data);
        if ($bytes === '' && $payment->receipt_path) {
            $path = storage_path('app/public/'.$payment->receipt_path);
            if (is_file($path)) {
                $bytes = (string) file_get_contents($path);
            }
        }

        if ($bytes === '') {
            abort(404);
        }

        $mime = $payment->receipt_mime_type ?: 'application/octet-stream';

        return response($bytes, 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }
}

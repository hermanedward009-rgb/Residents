<?php

namespace App\Services;

use App\Models\ElectricityPayment;
use App\Models\User;
use App\Support\PersistedBinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ElectricityPaymentRecorder
{
    /**
     * @param  array<string, mixed>  $input
     */
    public function record(array $input, UploadedFile $receipt, User $resident, bool $verifyImmediately = false): ElectricityPayment
    {
        $meterToken = preg_replace('/\s+/', '', (string) ($input['meter_token'] ?? ''));

        $validator = validator([
            'amount' => $input['amount'] ?? null,
            'payment_date' => $input['payment_date'] ?? null,
            'payment_method' => $input['payment_method'] ?? null,
            'meter_token' => $meterToken,
        ], [
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:Mobile Money,Bank,Cash,Other'],
            'meter_token' => [
                'required',
                'string',
                'max:120',
                Rule::unique('electricity_payments', 'meter_token'),
            ],
        ], [
            'meter_token.unique' => 'This electricity token was already submitted. Duplicate tokens are not allowed.',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();

        if (! $resident->room_id) {
            throw ValidationException::withMessages([
                'user_id' => 'This resident has no room assigned.',
            ]);
        }

        $binary = PersistedBinary::fromUpload($receipt);

        $diskPath = $receipt->store('receipts', 'public');

        $payment = ElectricityPayment::create([
            'user_id' => $resident->id,
            'room_id' => $resident->room_id,
            'amount' => $validated['amount'],
            'payment_date' => $validated['payment_date'],
            'payment_method' => $validated['payment_method'],
            'transaction_reference' => null,
            'meter_token' => $validated['meter_token'],
            'receipt_path' => $diskPath,
            'receipt_mime_type' => $binary['mime_type'],
            'receipt_data' => $binary['data'],
            'status' => $verifyImmediately ? 'verified' : 'pending',
            'verified_by' => $verifyImmediately ? ($input['verified_by'] ?? null) : null,
            'verified_at' => $verifyImmediately ? now() : null,
        ]);

        return $payment;
    }

    public static function backfillReceiptFromDisk(ElectricityPayment $payment): bool
    {
        if ($payment->receipt_data || ! $payment->receipt_path) {
            return false;
        }

        if (! Storage::disk('public')->exists($payment->receipt_path)) {
            return false;
        }

        $contents = Storage::disk('public')->get($payment->receipt_path);
        if ($contents === null || $contents === '') {
            return false;
        }

        $mime = match (strtolower(pathinfo($payment->receipt_path, PATHINFO_EXTENSION))) {
            'pdf' => 'application/pdf',
            'png' => 'image/png',
            default => 'image/jpeg',
        };

        $payment->forceFill([
            'receipt_mime_type' => $mime,
            'receipt_data' => base64_encode($contents),
        ])->saveQuietly();

        return true;
    }
}

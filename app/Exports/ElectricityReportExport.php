<?php

namespace App\Exports;

use App\Models\ElectricityPayment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ElectricityReportExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return ElectricityPayment::with(['user', 'room'])->orderByDesc('payment_date')->get();
    }

    public function headings(): array
    {
        return [
            'Resident', 'Room', 'Amount (TZS)', 'Date', 'Method', 'Reference', 'Status',
        ];
    }

    public function map($payment): array
    {
        return [
            $payment->user->name,
            $payment->room->label,
            $payment->amount,
            $payment->payment_date->format('Y-m-d'),
            $payment->payment_method,
            $payment->transaction_reference,
            $payment->status,
        ];
    }
}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Block L Electricity Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        th { background: #1e3a5f; color: #fff; }
    </style>
</head>
<body>
    <h1>BLOCK L — Electricity Payments</h1>
    @if($settings)
        <p>Period: {{ $settings->period_start?->format('Y-m-d') }} — {{ $settings->period_end?->format('Y-m-d') }} · Expected: TZS {{ number_format($settings->contribution_amount ?? 0) }}</p>
    @endif
    <table>
        <thead>
            <tr><th>Resident</th><th>Room</th><th>Amount</th><th>Date</th><th>Method</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach($payments as $p)
                <tr>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ $p->room->label }}</td>
                    <td>{{ number_format($p->amount) }}</td>
                    <td>{{ $p->payment_date->format('Y-m-d') }}</td>
                    <td>{{ $p->payment_method }}</td>
                    <td>{{ $p->status === 'verified' ? 'Paid' : $p->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
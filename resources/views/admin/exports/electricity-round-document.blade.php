<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Block L — Electricity Round {{ $round_number }}</title>
    <style>
        @page { margin: 0; }
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111;
            margin: 0;
            padding: 0;
        }
        .sheet {
            position: relative;
            min-height: 100%;
            padding: 28px 36px 80px 36px;
            background: #fff;
        }
        .accent-top {
            position: absolute;
            top: 0;
            left: 0;
            width: 52%;
            height: 118px;
            background: #F9A03F;
            clip-path: polygon(0 0, 100% 0, 78% 100%, 0 100%);
            z-index: 0;
        }
        .accent-bottom {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 45%;
            height: 88px;
            background: #F9A03F;
            clip-path: polygon(22% 0, 100% 0, 100% 100%, 0 100%);
            z-index: 0;
        }
        .content { position: relative; z-index: 1; }
        .brand-row {
            margin-bottom: 16px;
            border-collapse: collapse;
        }
        .brand-row td { vertical-align: middle; padding: 0; }
        .portal-name {
            font-size: 26px;
            font-weight: bold;
            color: #111;
            margin: 0;
            padding: 0 14px 0 0;
            letter-spacing: 0.01em;
            line-height: 1.15;
            white-space: nowrap;
        }
        .logo { width: 82px; height: auto; display: block; margin: 0; }
        .doc-title {
            font-size: 28px;
            font-weight: bold;
            margin: 0 0 20px 0;
            letter-spacing: 0.01em;
            color: #111;
        }
        .meta-row { width: 100%; margin-bottom: 22px; }
        .meta-row td { vertical-align: top; width: 50%; }
        .meta-left { font-size: 11px; line-height: 1.5; }
        .meta-right {
            text-align: right;
            font-size: 12px;
            font-weight: bold;
            color: #F9A03F;
        }
        .approved { font-weight: bold; margin-top: 4px; }
        table.report {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.report thead th {
            background: #1D3557;
            color: #fff;
            padding: 10px 8px;
            text-align: left;
            font-size: 10px;
            font-weight: bold;
        }
        table.report tbody td {
            border: 1px solid #d1d5db;
            padding: 8px;
            font-size: 11px;
        }
        table.report tbody tr:nth-child(even) td {
            background: #f9fafb;
        }
        tr.row-unpaid td {
            background: #fef2f2 !important;
            color: #7f1d1d;
        }
        tr.row-unpaid td.room-cell {
            background: #fecaca !important;
            color: #b91c1c;
            font-weight: bold;
        }
        .unpaid-mark {
            display: inline-block;
            color: #dc2626;
            font-weight: bold;
            margin-right: 4px;
            font-size: 12px;
        }
        .footer-grid { width: 100%; margin-top: 8px; }
        .footer-grid td { vertical-align: top; width: 50%; padding-top: 12px; }
        .terms-title { font-weight: bold; font-size: 11px; margin-bottom: 6px; }
        .terms-body { font-size: 9px; color: #4b5563; line-height: 1.55; max-width: 92%; }
        .total-box { text-align: right; }
        .total-label { font-size: 14px; font-weight: bold; color: #F9A03F; }
        .total-value { font-size: 18px; font-weight: bold; margin-top: 4px; color: #111; }
        .thank-you {
            position: relative;
            z-index: 1;
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            margin-top: 36px;
            padding-bottom: 12px;
        }
        .period-note { font-size: 9px; color: #6b7280; margin-top: 6px; text-align: right; }
    </style>
</head>
<body>
<div class="sheet">
    <div class="accent-top"></div>
    <div class="accent-bottom"></div>
    <div class="content">
        <table class="brand-row">
            <tr>
                <td><p class="portal-name">Block L resident portal</p></td>
                @if($logo_data_uri)
                    <td><img src="{{ $logo_data_uri }}" alt="Block L" class="logo"></td>
                @endif
            </tr>
        </table>
        <h1 class="doc-title">Electricity Payments</h1>

        <table class="meta-row">
            <tr>
                <td class="meta-left">
                    <div class="approved">Approved by the Admin</div>
                    @if($settings?->period_start && $settings?->period_end)
                        <div style="margin-top:8px;font-size:9px;color:#6b7280;">
                            Period: {{ $settings->period_start->format('j M Y') }} — {{ $settings->period_end->format('j M Y') }}
                            @if($settings->contribution_amount)
                                · Expected TZS {{ number_format($settings->contribution_amount, 0) }} per room
                            @endif
                        </div>
                    @endif
                </td>
                <td class="meta-right">
                    Electricity payments for round {{ $round_number }}
                </td>
            </tr>
        </table>

        <table class="report">
            <thead>
                <tr>
                    <th>Room</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Submitted by</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr class="{{ $row->unpaid ? 'row-unpaid' : '' }}">
                        <td class="{{ $row->unpaid ? 'room-cell' : '' }}">
                            @if($row->unpaid)
                                <span class="unpaid-mark">✕</span>
                            @endif
                            {{ $row->room }}
                        </td>
                        <td>{{ $row->amount !== null ? number_format($row->amount, 0) : '—' }}</td>
                        <td>{{ $row->date ? $row->date->format('Y-m-d') : '—' }}</td>
                        <td>{{ $row->method }}</td>
                        <td>{{ $row->status }}</td>
                        <td>{{ $row->submitted_by ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;padding:16px;color:#6b7280;">No rooms configured.</td></tr>
                @endforelse
            </tbody>
        </table>

        <table class="footer-grid">
            <tr>
                <td>
                    <div class="terms-title">Terms and condition</div>
                    <div class="terms-body">
                        For your transaction to be recorded signin in the block L portal - electricity - Submit payment.
                        It is your responsibility to pay electricity bills without enforcement.
                    </div>
                </td>
                <td class="total-box">
                    <div class="total-label">Total amount</div>
                    <div class="total-value">TZS {{ number_format($total_collected, 0) }}</div>
                    @if($unpaid_count > 0)
                        <div class="period-note">{{ $unpaid_count }} room(s) unpaid — marked in red</div>
                    @endif
                </td>
            </tr>
        </table>

        <p class="thank-you">Thankyu for being a member of Block L</p>
    </div>
</div>
</body>
</html>
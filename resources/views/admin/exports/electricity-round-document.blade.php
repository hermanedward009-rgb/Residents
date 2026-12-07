<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Block L — Electricity Round {{ $round_number }}</title>
    <style>
        @page {
            margin: 0;
            size: A4 portrait;
        }
        * { box-sizing: border-box; }
        html, body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #111;
            margin: 0;
            padding: 0;
        }
        .sheet {
            position: relative;
            width: 210mm;
            height: 297mm;
            max-height: 297mm;
            overflow: hidden;
            background: #fff;
            page-break-after: avoid;
            page-break-inside: avoid;
        }
        .accent-top {
            position: absolute;
            top: 0;
            left: 0;
            width: 54%;
            height: 86px;
            background: #F9A03F;
            z-index: 0;
        }
        .accent-bottom {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 42%;
            height: 62px;
            background: #F9A03F;
            z-index: 0;
        }
        .header-zone {
            position: relative;
            z-index: 2;
            height: 86px;
            padding: 18px 32px 0 32px;
        }
        .brand-table {
            width: auto;
            border-collapse: collapse;
        }
        .brand-table td {
            vertical-align: middle;
            padding: 0;
        }
        .logo-cell {
            width: 58px;
            padding-right: 10px;
        }
        .logo {
            width: 56px;
            height: auto;
            display: block;
            background: #fff;
            padding: 3px;
            border-radius: 2px;
        }
        .portal-name {
            font-size: 16px;
            font-weight: bold;
            color: #ffffff;
            margin: 0;
            line-height: 1.2;
            letter-spacing: 0.02em;
        }
        .body-zone {
            position: relative;
            z-index: 1;
            padding: 6px 32px 0 32px;
        }
        .doc-title {
            font-size: 24px;
            font-weight: bold;
            margin: 0 0 10px 0;
            color: #111;
        }
        .meta-row {
            width: 100%;
            margin-bottom: 10px;
            border-collapse: collapse;
        }
        .meta-row td { vertical-align: top; width: 50%; }
        .meta-left { font-size: 10px; line-height: 1.45; }
        .meta-right {
            text-align: right;
            font-size: 11px;
            font-weight: bold;
            color: #F9A03F;
        }
        .approved { font-weight: bold; }
        .period-hint {
            margin-top: 4px;
            font-size: 8px;
            color: #6b7280;
        }
        table.report {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        table.report thead th {
            background-color: #1D3557;
            color: #fff;
            padding: 6px 5px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
        }
        table.report tbody td {
            border: 1px solid #d1d5db;
            padding: 4px 5px;
            font-size: 9px;
            line-height: 1.25;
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
            color: #dc2626;
            font-weight: bold;
            margin-right: 3px;
        }
        .footer-grid {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        .footer-grid td {
            vertical-align: top;
            width: 50%;
            padding-top: 4px;
        }
        .terms-title {
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 4px;
        }
        .terms-body {
            font-size: 8px;
            color: #4b5563;
            line-height: 1.45;
            padding-right: 12px;
        }
        .total-box { text-align: right; }
        .total-label {
            font-size: 12px;
            font-weight: bold;
            color: #F9A03F;
        }
        .total-value {
            font-size: 16px;
            font-weight: bold;
            margin-top: 2px;
            color: #111;
        }
        .period-note {
            font-size: 8px;
            color: #6b7280;
            margin-top: 4px;
            text-align: right;
        }
        .thank-you {
            position: absolute;
            bottom: 18px;
            left: 0;
            right: 0;
            z-index: 2;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            margin: 0;
        }
    </style>
</head>
<body>
<div class="sheet">
    <div class="accent-top"></div>
    <div class="accent-bottom"></div>

    <div class="header-zone">
        <table class="brand-table">
            <tr>
                @if($logo_data_uri)
                    <td class="logo-cell">
                        <img src="{{ $logo_data_uri }}" alt="Block L" class="logo">
                    </td>
                @endif
                <td>
                    <p class="portal-name">Block L resident portal</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="body-zone">
        <h1 class="doc-title">Electricity Payments</h1>

        <table class="meta-row">
            <tr>
                <td class="meta-left">
                    <div class="approved">Approved by the Admin</div>
                    @if($settings?->period_start && $settings?->period_end)
                        <div class="period-hint">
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
                        <td class="{{ $row->unpaid ? 'room-cell' : '' }}" style="width:14%;">
                            @if($row->unpaid)
                                <span class="unpaid-mark">✕</span>
                            @endif
                            {{ $row->room }}
                        </td>
                        <td style="width:12%;">{{ $row->amount !== null ? number_format($row->amount, 0) : '—' }}</td>
                        <td style="width:14%;">{{ $row->date ? $row->date->format('Y-m-d') : '—' }}</td>
                        <td style="width:14%;">{{ $row->method }}</td>
                        <td style="width:12%;">{{ $row->status }}</td>
                        <td>{{ $row->submitted_by ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;padding:12px;color:#6b7280;">No rooms configured.</td></tr>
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
    </div>

    <p class="thank-you">Thankyu for being a member of Block L</p>
</div>
</body>
</html>
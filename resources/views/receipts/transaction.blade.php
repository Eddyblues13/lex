<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $receipt['site_name'] }} — {{ $receipt['document_title'] }} ({{ $receipt['reference'] }})</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if(!empty($settings->favicon))
        <link rel="icon" href="{{ asset('storage/app/public/' . $settings->favicon) }}" type="image/png">
    @endif
    <style>
        :root {
            --brand: {{ $receipt['primary_color'] ?? '#016646' }};
            --brand-dark: {{ $receipt['primary_dark'] ?? '#005f41' }};
            --brand-soft: #eef7f4;
            --ink: #141f1b;
            --muted: #64746e;
            --line: #e4ebe7;
            --surface: #ffffff;
            --canvas: #f2f6f5;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 28px 16px 44px;
            background: var(--canvas);
            color: var(--ink);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .wrap {
            max-width: 820px;
            margin: 0 auto;
        }
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
        }
        .toolbar-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 15px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #d7e0dc;
            background: #ffffff;
            color: var(--ink);
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .btn:hover { background: #f8fbfa; border-color: #b7cbc2; }
        .btn-primary {
            background: var(--brand);
            border-color: var(--brand);
            color: #ffffff;
        }
        .btn-primary:hover {
            background: var(--brand-dark);
            border-color: var(--brand-dark);
        }
        .btn svg { width: 15px; height: 15px; flex-shrink: 0; }
        .alert-banner {
            margin-bottom: 14px;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            background: #e4f6ea;
            border: 1px solid #b8e3c7;
            color: #016646;
        }
        .alert-banner.error {
            background: #fee2e2;
            border-color: #fecaca;
            color: #b91c1c;
        }
        .receipt-sheet {
            background: var(--surface);
            border: 1px solid #dce5e1;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 32px -12px rgba(10, 46, 34, 0.14);
        }
        .accent-bar {
            height: 7px;
            background: linear-gradient(90deg, var(--brand) 0%, #0d9468 55%, var(--brand-dark) 100%);
        }
        .receipt-header {
            padding: 26px 32px 22px;
            border-bottom: 1px solid var(--line);
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            background: #ffffff;
        }
        .brand-block {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .brand-logo {
            max-height: 48px;
            max-width: 240px;
            width: auto;
            height: auto;
            object-fit: contain;
            object-position: left center;
            display: block;
        }
        .brand-fallback {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: 800;
            color: var(--brand);
            letter-spacing: -0.02em;
        }
        .brand-meta {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.5;
        }
        .doc-status-col {
            text-align: right;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 7px;
        }
        .doc-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--brand);
        }
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .status-success { background: #e4f6ea; color: #016646; }
        .status-warning { background: #fef3c7; color: #92400e; }
        .status-danger  { background: #fee2e2; color: #b91c1c; }
        .ref-chip {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12px;
            color: var(--ink);
            background: #f5f8f7;
            border: 1px solid var(--line);
            padding: 4px 10px;
            border-radius: 7px;
        }
        .receipt-body {
            padding: 26px 32px 28px;
        }
        .hero-box {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 20px 24px;
            border-radius: 14px;
            background: linear-gradient(135deg, #f5faf7 0%, #eef7f3 100%);
            border: 1px solid #d2e7dc;
            margin-bottom: 22px;
        }
        .hero-caption {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
            margin-bottom: 4px;
        }
        .hero-amount {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.15;
            font-variant-numeric: tabular-nums;
        }
        .hero-amount.credit { color: var(--brand); }
        .hero-amount.debit  { color: #b91c1c; }
        .hero-summary {
            margin: 6px 0 0;
            font-size: 13px;
            color: #46544e;
            max-width: 470px;
            line-height: 1.45;
        }
        .hero-side {
            text-align: right;
            min-width: 170px;
        }
        .hero-balance {
            font-size: 20px;
            font-weight: 700;
            color: var(--ink);
            font-variant-numeric: tabular-nums;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 18px;
        }
        .panel {
            border: 1px solid var(--line);
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
        }
        .panel-head {
            background: #f8faf9;
            border-bottom: 1px solid var(--line);
            padding: 10px 16px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #45544e;
        }
        .kv-list {
            padding: 6px 16px;
        }
        .kv-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 14px;
            padding: 9px 0;
            border-bottom: 1px solid #f1f5f3;
            font-size: 13px;
        }
        .kv-row:last-child { border-bottom: none; }
        .kv-label { color: var(--muted); flex-shrink: 0; }
        .kv-val {
            font-weight: 600;
            color: var(--ink);
            text-align: right;
            word-break: break-word;
        }
        .kv-val.mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12.5px;
        }
        .note-box {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 13px 16px;
            background: #fcfdfd;
            margin-bottom: 18px;
        }
        .note-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
            margin-bottom: 4px;
        }
        .note-text {
            margin: 0;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--ink);
            line-height: 1.5;
        }
        .receipt-footer {
            margin-top: 22px;
            padding: 18px 32px 22px;
            background: #f8faf9;
            border-top: 1px solid var(--line);
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .seal-block {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
            min-width: 0;
        }
        .seal-icon {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: #e4f6ea;
            color: var(--brand);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .seal-title { font-size: 12.5px; font-weight: 700; color: var(--ink); }
        .seal-sub { font-size: 11.5px; color: var(--muted); margin-top: 2px; line-height: 1.4; }
        .footer-right {
            flex-shrink: 0;
            text-align: right;
            font-size: 11.5px;
            color: var(--muted);
            line-height: 1.5;
        }
        @media (max-width: 680px) {
            body { padding: 14px 10px 28px; }
            .receipt-header, .receipt-body, .receipt-footer { padding-left: 18px; padding-right: 18px; }
            .receipt-footer { flex-wrap: wrap; }
            .doc-status-col, .hero-side, .footer-right { text-align: left; align-items: flex-start; }
            .grid-2 { grid-template-columns: 1fr; }
            .hero-amount { font-size: 26px; }
        }
        @media print {
            @page { size: A4; margin: 12mm; }
            body {
                background: #ffffff !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print { display: none !important; }
            .receipt-sheet {
                box-shadow: none !important;
                border: 1px solid #d4ded9 !important;
                border-radius: 10px !important;
            }
        }
    </style>
</head>
<body>
@php
    $toneClass = 'status-' . ($receipt['status']['tone'] ?? 'success');
    $isCredit = ($receipt['direction'] ?? 'credit') === 'credit';
    $amountClass = $isCredit ? 'credit' : 'debit';
    $forDownload = !empty($forDownload);
@endphp

<div class="wrap">
    @if(!$forDownload)
    <div class="toolbar no-print">
        <a href="{{ $backUrl ?? route('dashboard') }}" class="btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
            <span>{{ $backLabel ?? 'Back' }}</span>
        </a>

        <div class="toolbar-actions">
            @if(!empty($isAdmin) && !empty($emailUrl))
                <form method="POST" action="{{ $emailUrl }}" style="display:inline;margin:0;">
                    @csrf
                    <button type="submit" class="btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <span>Email Receipt to Customer</span>
                    </button>
                </form>
            @endif

            @if(!empty($downloadUrl))
                <a href="{{ $downloadUrl }}" class="btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                    <span>Download Receipt</span>
                </a>
            @endif

            <button type="button" onclick="window.print()" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                <span>Print / Save PDF</span>
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-banner no-print">{{ session('success') }}</div>
    @endif
    @if(session('message') || session('error'))
        <div class="alert-banner error no-print">{{ session('message') ?: session('error') }}</div>
    @endif
    @endif

    <main class="receipt-sheet">
        <div class="accent-bar"></div>

        <!-- Bank Header -->
        <header class="receipt-header">
            <div class="brand-block">
                @if(!empty($receipt['logo_src']))
                    <img src="{{ $receipt['logo_src'] }}" alt="{{ $receipt['site_name'] }}" class="brand-logo">
                @else
                    <div class="brand-fallback">{{ $receipt['site_name'] }}</div>
                @endif
                <div class="brand-meta">
                    <strong style="color:#141f1b;">{{ $receipt['site_name'] }}</strong>
                    @if(!empty($receipt['bank_address']))
                        <span> &bull; {{ $receipt['bank_address'] }}</span>
                    @endif
                    @if(!empty($receipt['support_email']))
                        <div>{{ $receipt['support_email'] }}</div>
                    @endif
                </div>
            </div>

            <div class="doc-status-col">
                <span class="doc-label">{{ $receipt['document_title'] }}</span>
                <span class="status-pill {{ $toneClass }}">
                    {{ $receipt['status']['label'] }}
                </span>
                <span class="ref-chip">Ref: {{ $receipt['reference'] }}</span>
            </div>
        </header>

        <!-- Body -->
        <div class="receipt-body">
            <!-- Hero Amount Banner -->
            <section class="hero-box">
                <div>
                    <div class="hero-caption">{{ $receipt['direction_label'] }} Amount &bull; {{ $receipt['currency_code'] }}</div>
                    <div class="hero-amount {{ $amountClass }}">{{ $receipt['signed_amount'] }}</div>
                    <p class="hero-summary">{{ $receipt['headline_summary'] }}</p>
                </div>

                @if(!empty($receipt['balance_formatted']))
                <div class="hero-side">
                    <div class="hero-caption">Available Balance</div>
                    <div class="hero-balance">{{ $receipt['balance_formatted'] }}</div>
                    <div style="font-size:12px;color:var(--muted);margin-top:4px;">{{ $receipt['datetime_formatted'] }}</div>
                </div>
                @else
                <div class="hero-side">
                    <div class="hero-caption">Processed On</div>
                    <div style="font-size:14px;font-weight:700;color:var(--ink);">{{ $receipt['date_formatted'] }}</div>
                    <div style="font-size:12px;color:var(--muted);margin-top:2px;">{{ $receipt['time_formatted'] }}</div>
                </div>
                @endif
            </section>

            <!-- Account Holder & Transaction Summary -->
            <section class="grid-2">
                <div class="panel">
                    <div class="panel-head">Account Holder Details</div>
                    <div class="kv-list">
                        <div class="kv-row">
                            <span class="kv-label">Account Name</span>
                            <span class="kv-val">{{ $receipt['account_holder'] }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="kv-label">Account Number</span>
                            <span class="kv-val mono">{{ $receipt['account_number'] }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="kv-label">Account Type</span>
                            <span class="kv-val">{{ $receipt['account_type'] }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="kv-label">Customer Email</span>
                            <span class="kv-val">{{ $receipt['account_email'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head">Transaction Details</div>
                    <div class="kv-list">
                        <div class="kv-row">
                            <span class="kv-label">Reference ID</span>
                            <span class="kv-val mono">{{ $receipt['reference'] }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="kv-label">Transaction Type</span>
                            <span class="kv-val">{{ $receipt['direction_label'] }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="kv-label">Channel / Scope</span>
                            <span class="kv-val">{{ $receipt['payment_mode'] }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="kv-label">Date &amp; Time</span>
                            <span class="kv-val">{{ $receipt['datetime_formatted'] }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="kv-label">Fees &amp; Charges</span>
                            <span class="kv-val">{{ $receipt['fee_formatted'] }}</span>
                        </div>
                    </div>
                </div>
            </section>

            @if(!empty($receipt['description']))
            <section class="note-box">
                <div class="note-label">Narration / Description</div>
                <p class="note-text">{{ $receipt['description'] }}</p>
            </section>
            @endif

            @if(!empty($receipt['counterparty_rows']))
            <section class="panel">
                <div class="panel-head">{{ $receipt['counterparty_title'] ?? 'Settlement Details' }}</div>
                <div class="kv-list">
                    @foreach($receipt['counterparty_rows'] as $row)
                        <div class="kv-row">
                            <span class="kv-label">{{ $row['label'] }}</span>
                            <span class="kv-val">{{ $row['value'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
            @endif
        </div>

        <!-- Official Verification Footer -->
        <footer class="receipt-footer">
            <div class="seal-block">
                <div class="seal-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
                </div>
                <div>
                    <div class="seal-title">Verified Electronic Bank Receipt</div>
                    <div class="seal-sub">This document was generated automatically by {{ $receipt['site_name'] }} and requires no physical signature.</div>
                </div>
            </div>
            <div class="footer-right">
                <div>Generated {{ $receipt['generated_at'] }}</div>
                <div>&copy; {{ date('Y') }} {{ $receipt['site_name'] }}. All rights reserved.</div>
            </div>
        </footer>
    </main>
</div>

@if(!empty($autoPrint) && !$forDownload)
<script>
    window.addEventListener('load', function () {
        setTimeout(function () { window.print(); }, 250);
    });
</script>
@endif
</body>
</html>

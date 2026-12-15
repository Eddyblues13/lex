<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $receipt['site_name'] ?? 'Transaction Receipt' }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f2f6f5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#141f1b;">
@php
    $primary = $receipt['primary_color'] ?? '#016646';
    $isCredit = ($receipt['direction'] ?? 'credit') === 'credit';
    $amountColor = $isCredit ? $primary : '#b91c1c';
    $statusTone = $receipt['status']['tone'] ?? 'success';
    $statusBg = $statusTone === 'success' ? '#e4f6ea' : ($statusTone === 'danger' ? '#fee2e2' : '#fef3c7');
    $statusFg = $statusTone === 'success' ? '#016646' : ($statusTone === 'danger' ? '#b91c1c' : '#92400e');
    $logoSrc = null;
    if (isset($message) && !empty($receipt['logo_local_path']) && @is_file($receipt['logo_local_path'])) {
        $logoSrc = $message->embed($receipt['logo_local_path']);
    } elseif (!empty($receipt['logo_url'])) {
        $logoSrc = $receipt['logo_url'];
    } elseif (!empty($receipt['logo_data_uri'])) {
        $logoSrc = $receipt['logo_data_uri'];
    }
    $receiptOnlineUrl = !empty($receipt['id'])
        ? (($receipt['source'] ?? 'withdrawal') === 'deposit'
            ? route('previewtransfer', ['id' => $receipt['id'], 'source' => 'deposit'])
            : (($receipt['source'] ?? 'withdrawal') === 'card'
                ? route('cards')
                : route('previewtransfer', ['id' => $receipt['id']])))
        : route('dashboard');
@endphp
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f2f6f5;padding:28px 14px;">
    <tr>
        <td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background-color:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #dce5e1;box-shadow:0 6px 20px rgba(0,0,0,0.04);">
                <!-- Emerald Top Accent -->
                <tr>
                    <td style="height:6px;background-color:{{ $primary }};font-size:0;line-height:0;">&nbsp;</td>
                </tr>

                <!-- White Brand Header with Bank Logo -->
                <tr>
                    <td style="padding:24px 28px 20px;border-bottom:1px solid #edf2ef;background-color:#ffffff;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="vertical-align:middle;">
                                    @if($logoSrc)
                                        <img src="{{ $logoSrc }}" alt="{{ $receipt['site_name'] }}" style="max-height:44px;width:auto;display:block;border:0;">
                                    @else
                                        <span style="font-size:18px;font-weight:700;color:#141f1b;">{{ $receipt['site_name'] }}</span>
                                    @endif
                                    <div style="font-size:12px;color:#6c7873;margin-top:6px;">
                                        {{ $receipt['document_title'] ?? 'Official Transaction Receipt' }}
                                    </div>
                                </td>
                                <td align="right" style="vertical-align:middle;">
                                    <span style="display:inline-block;padding:5px 12px;border-radius:999px;background-color:{{ $statusBg }};color:{{ $statusFg }};font-size:12px;font-weight:700;letter-spacing:0.02em;">
                                        {{ $receipt['status']['label'] ?? 'Completed' }}
                                    </span>
                                    <div style="font-size:11px;color:#6c7873;margin-top:6px;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;">
                                        Ref: {{ $receipt['reference'] }}
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Greeting & Headline Amount Card -->
                <tr>
                    <td style="padding:24px 28px 16px;">
                        <p style="margin:0 0 8px;font-size:15px;font-weight:600;color:#141f1b;">
                            Hello {{ $user->name ?? $receipt['account_holder'] }},
                        </p>
                        <p style="margin:0 0 20px;font-size:14px;line-height:1.55;color:#52605a;">
                            {{ $receipt['headline_summary'] }}
                        </p>

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f6faf8;border:1px solid #d5e8df;border-radius:12px;">
                            <tr>
                                <td style="padding:18px 20px;">
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td>
                                                <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.06em;color:#6c7873;font-weight:600;">
                                                    {{ $receipt['direction_label'] }} Amount ({{ $receipt['currency_code'] }})
                                                </div>
                                                <div style="font-size:28px;font-weight:800;color:{{ $amountColor }};margin-top:4px;letter-spacing:-0.02em;">
                                                    {{ $receipt['signed_amount'] }}
                                                </div>
                                            </td>
                                            @if(!empty($receipt['balance_formatted']))
                                            <td align="right" style="vertical-align:bottom;">
                                                <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.06em;color:#6c7873;font-weight:600;">
                                                    Available Balance
                                                </div>
                                                <div style="font-size:16px;font-weight:700;color:#141f1b;margin-top:4px;">
                                                    {{ $receipt['balance_formatted'] }}
                                                </div>
                                            </td>
                                            @endif
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Transaction Summary Table -->
                <tr>
                    <td style="padding:8px 28px 22px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e6ebe8;border-radius:10px;overflow:hidden;">
                            <tr>
                                <td colspan="2" style="background-color:#f8faf9;padding:10px 16px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#4a5852;border-bottom:1px solid #e6ebe8;">
                                    Transaction Summary
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:10px 16px;font-size:13px;color:#6c7873;border-bottom:1px solid #f0f3f1;width:42%;">Reference ID</td>
                                <td style="padding:10px 16px;font-size:13px;font-weight:600;color:#141f1b;border-bottom:1px solid #f0f3f1;text-align:right;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;">{{ $receipt['reference'] }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 16px;font-size:13px;color:#6c7873;border-bottom:1px solid #f0f3f1;">Account Holder</td>
                                <td style="padding:10px 16px;font-size:13px;font-weight:600;color:#141f1b;border-bottom:1px solid #f0f3f1;text-align:right;">{{ $receipt['account_holder'] }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 16px;font-size:13px;color:#6c7873;border-bottom:1px solid #f0f3f1;">Account Number</td>
                                <td style="padding:10px 16px;font-size:13px;font-weight:600;color:#141f1b;border-bottom:1px solid #f0f3f1;text-align:right;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;">{{ $receipt['account_number'] }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 16px;font-size:13px;color:#6c7873;border-bottom:1px solid #f0f3f1;">Payment Method</td>
                                <td style="padding:10px 16px;font-size:13px;font-weight:600;color:#141f1b;border-bottom:1px solid #f0f3f1;text-align:right;">{{ $receipt['payment_mode'] }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 16px;font-size:13px;color:#6c7873;border-bottom:1px solid #f0f3f1;">Date &amp; Time</td>
                                <td style="padding:10px 16px;font-size:13px;font-weight:600;color:#141f1b;border-bottom:1px solid #f0f3f1;text-align:right;">{{ $receipt['datetime_formatted'] }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 16px;font-size:13px;color:#6c7873;">Description</td>
                                <td style="padding:10px 16px;font-size:13px;font-weight:600;color:#141f1b;text-align:right;">{{ $receipt['description'] }}</td>
                            </tr>
                        </table>

                        <div style="text-align:center;margin-top:22px;">
                            <a href="{{ $receiptOnlineUrl }}" style="display:inline-block;padding:12px 24px;background-color:{{ $primary }};color:#ffffff;text-decoration:none;font-size:13px;font-weight:600;border-radius:10px;">
                                View &amp; Print Official Receipt
                            </a>
                        </div>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="padding:18px 28px;background-color:#f8faf9;border-top:1px solid #e6ebe8;text-align:center;font-size:11px;line-height:1.6;color:#788580;">
                        <div>This receipt serves as an official electronic confirmation of your transaction.</div>
                        @if(!empty($receipt['support_email']))
                            <div>Questions? Contact {{ $receipt['support_email'] }}</div>
                        @endif
                        <div style="margin-top:4px;color:#9aa6a1;">&copy; {{ date('Y') }} {{ $receipt['site_name'] }}. All rights reserved.</div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>

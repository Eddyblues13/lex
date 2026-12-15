@php
    $receipt = $receipt ?? \App\Helpers\ReceiptHelper::buildFromWithdrawal($dp, Auth::user(), $settings);
    $backUrl = $backUrl ?? route('accounthistory');
    $backLabel = $backLabel ?? 'Back to Transactions';
    $downloadUrl = $downloadUrl ?? (!empty($dp->id) ? route('user.receipt.download', ['source' => 'withdrawal', 'id' => $dp->id]) : null);
@endphp
@include('receipts.transaction')

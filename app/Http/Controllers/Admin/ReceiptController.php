<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ReceiptHelper;
use App\Http\Controllers\Controller;
use App\Models\CardTransaction;
use App\Models\Deposit;
use App\Models\Settings;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function show(Request $request, string $source, $id)
    {
        [$source, $model, $owner] = $this->resolveTransaction($source, $id);
        $settings = Settings::where('id', '1')->first();
        $receipt = ReceiptHelper::buildReceiptData($source, $model, $owner, $settings);

        return view('receipts.transaction', [
            'receipt' => $receipt,
            'settings' => $settings,
            'isAdmin' => true,
            'backUrl' => $owner ? route('viewuser', $owner->id) : route('admin.dashboard'),
            'backLabel' => $owner ? ('Back to ' . $owner->name) : 'Back to Dashboard',
            'downloadUrl' => route('admin.receipt.download', ['source' => $source, 'id' => $model->id]),
            'emailUrl' => route('admin.receipt.email', ['source' => $source, 'id' => $model->id]),
            'autoPrint' => $request->boolean('print'),
        ]);
    }

    public function download(string $source, $id)
    {
        [$source, $model, $owner] = $this->resolveTransaction($source, $id);
        $settings = Settings::where('id', '1')->first();
        $receipt = ReceiptHelper::buildReceiptData($source, $model, $owner, $settings);

        $html = view('receipts.transaction', [
            'receipt' => $receipt,
            'settings' => $settings,
            'forDownload' => true,
        ])->render();

        $safeRef = preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) $receipt['reference']) ?: ('receipt-' . $model->id);
        $filename = 'Receipt-' . trim($safeRef, '-') . '.html';

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function email(string $source, $id)
    {
        [$source, $model, $owner] = $this->resolveTransaction($source, $id);
        if (!$owner || empty($owner->email)) {
            return redirect()->back()->with('message', 'Customer email address could not be found.');
        }

        $settings = Settings::where('id', '1')->first();
        $receipt = ReceiptHelper::buildReceiptData($source, $model, $owner, $settings);
        $sent = ReceiptHelper::sendReceiptEmail($owner, $receipt);

        if ($sent) {
            return redirect()->back()->with('success', 'Official receipt emailed to ' . $owner->email . '.');
        }

        return redirect()->back()->with('message', 'Unable to send receipt email right now. Please check mail settings.');
    }

    private function resolveTransaction(string $source, $id): array
    {
        $normalized = strtolower(trim($source));

        if ($normalized === 'deposit') {
            $model = Deposit::findOrFail($id);
            $owner = $model->user ? User::find($model->user) : null;
            return ['deposit', $model, $owner];
        }

        if ($normalized === 'card') {
            $model = CardTransaction::findOrFail($id);
            $owner = $model->user_id ? User::find($model->user_id) : null;
            return ['card', $model, $owner];
        }

        $model = Withdrawal::findOrFail($id);
        $owner = $model->user ? User::find($model->user) : null;
        return ['withdrawal', $model, $owner];
    }
}

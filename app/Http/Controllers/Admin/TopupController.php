<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ReceiptHelper;
use App\Http\Controllers\Controller;
use App\Models\Settings;
use App\Models\User;
use App\Traits\PingServer;
use Illuminate\Http\Request;
use Twilio\Rest\Client;

class TopupController extends Controller
{
    use PingServer;

    /**
     * Handle admin Fund / Debit account action and automatically generate an official receipt.
     */
    public function topup(Request $request)
    {
        $user = User::where('id', $request->user_id)->first();
        if (!$user) {
            return redirect()->back()->with('message', 'User account not found.');
        }

        $settings = Settings::where('id', '1')->first();

        try {
            $result = ReceiptHelper::recordAdminAccountAdjustment($user, [
                'direction' => $request->input('t_type', 'Credit'),
                'target' => $request->input('type', 'balance'),
                'amount' => $request->input('amount'),
                'scope' => $request->input('scope'),
                'description' => $request->input('Description'),
                'date' => $request->input('date'),
                'notify_email' => (string) $request->input('notifymailuser') === '1',
                'settings' => $settings,
            ]);
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }

        if ((string) $request->input('notifymailuser') === '1' && ($settings->sms ?? null) == '1' && !empty($user->phone)) {
            $receipt = $result['receipt'];
            $isCredit = $receipt['direction'] === 'credit';
            $smsBody = sprintf(
                "Your account has been %s.\nAccount Number: %s\nAccount Name: %s\nDescription: %s\nAmount: %s\nDate: %s\nRef: %s\nAvailable Balance: %s",
                $isCredit ? 'Credited' : 'Debited',
                $receipt['account_number'],
                $receipt['account_holder'],
                $receipt['description'],
                $receipt['amount_formatted'],
                $receipt['datetime_formatted'],
                $receipt['reference'],
                $receipt['balance_formatted'] ?? ''
            );

            try {
                $client = new Client(getenv('TWILIO_SID'), getenv('TWILIO_TOKEN'));
                $client->messages->create($user->phone, [
                    'from' => getenv('TWILIO_FROM'),
                    'body' => $smsBody,
                ]);
            } catch (\Throwable $e) {
                // Keep transaction successful even if SMS gateway is unavailable.
            }
        }

        return redirect()->back()
            ->with('success', 'Action Successful! Official receipt generated.')
            ->with('generated_receipt', $result['session_payload']);
    }
}

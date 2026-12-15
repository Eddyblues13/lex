<?php

namespace App\Helpers;

use App\Mail\TransactionReceiptMail;
use App\Models\AppearanceSettings;
use App\Models\Card;
use App\Models\CardTransaction;
use App\Models\Deposit;
use App\Models\Settings;
use App\Models\Tp_Transaction;
use App\Models\User;
use App\Models\Withdrawal;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ReceiptHelper
{
    /**
     * Resolve bank branding logo URL, local filesystem path, and inline data URI.
     */
    public static function resolveLogo(?Settings $settings = null): array
    {
        $logoRel = $settings && !empty($settings->logo) ? ltrim((string) $settings->logo, '/') : '';
        $publicUrl = $logoRel !== '' ? asset('storage/app/public/' . $logoRel) : null;
        $localPath = null;
        $dataUri = null;

        if ($logoRel !== '') {
            $candidates = [
                base_path('storage/app/public/' . $logoRel),
                storage_path('app/public/' . $logoRel),
                public_path('storage/' . $logoRel),
                base_path($logoRel),
            ];

            foreach ($candidates as $candidate) {
                if ($candidate && @is_file($candidate) && @is_readable($candidate)) {
                    $localPath = $candidate;
                    $ext = strtolower(pathinfo($candidate, PATHINFO_EXTENSION) ?: 'png');
                    $mime = match ($ext) {
                        'jpg', 'jpeg' => 'image/jpeg',
                        'svg' => 'image/svg+xml',
                        'webp' => 'image/webp',
                        'gif' => 'image/gif',
                        default => 'image/png',
                    };
                    $raw = @file_get_contents($candidate);
                    if ($raw !== false && $raw !== '') {
                        $dataUri = 'data:' . $mime . ';base64,' . base64_encode($raw);
                    }
                    break;
                }
            }
        }

        return [
            'url' => $publicUrl,
            'local_path' => $localPath,
            'data_uri' => $dataUri,
            'src' => $dataUri ?: $publicUrl,
        ];
    }

    /**
     * Generate a clean uppercase bank transaction reference string.
     */
    public static function generateReference(?Settings $settings = null, string $prefix = ''): string
    {
        $sitePrefix = $prefix !== ''
            ? $prefix
            : strtoupper(preg_replace('/[^A-Za-z0-9]/', '', substr((string) ($settings->site_name ?? 'LHB'), 0, 4)) ?: 'LHB');

        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $random = '';
        $max = strlen($chars) - 1;
        for ($i = 0; $i < 8; $i++) {
            $random .= $chars[random_int(0, $max)];
        }

        return $sitePrefix . '/' . $random . '-' . Carbon::now()->format('Y');
    }

    /**
     * Record an admin account credit or debit across balances and generate a receipt record.
     *
     * @throws \InvalidArgumentException
     */
    public static function recordAdminAccountAdjustment(User $user, array $options): array
    {
        $settings = $options['settings'] ?? Settings::where('id', '1')->first();
        $amount = self::parseAmount($options['amount'] ?? 0);

        if ($amount <= 0) {
            throw new \InvalidArgumentException('Transaction amount must be greater than zero.');
        }

        $direction = strcasecmp((string) ($options['direction'] ?? 'Credit'), 'Debit') === 0 ? 'Debit' : 'Credit';
        $isCredit = $direction === 'Credit';
        $target = (string) ($options['target'] ?? 'balance');
        if ($target === '') {
            $target = 'balance';
        }

        $scope = trim((string) ($options['scope'] ?? ''));
        if ($scope === '') {
            $scope = $target !== 'balance'
                ? ucfirst(str_replace('_', ' ', $target)) . ' Adjustment'
                : ($isCredit ? 'Direct Account Credit' : 'Direct Account Debit');
        }

        $description = trim((string) ($options['description'] ?? ''));
        if ($description === '') {
            $description = $isCredit
                ? 'Account credited by administration'
                : 'Account debited by administration';
        }

        $txDate = !empty($options['date']) ? Carbon::parse($options['date']) : Carbon::now();
        $tpPlan = (string) ($options['tp_plan'] ?? ($isCredit ? 'Credit' : 'Credit reversal'));
        $txnId = self::generateReference($settings);

        [$withdrawal, $newBalance] = DB::transaction(function () use (
            $user,
            $settings,
            $amount,
            $direction,
            $isCredit,
            $target,
            $scope,
            $description,
            $txDate,
            $tpPlan,
            $txnId
        ) {
            $freshUser = User::where('id', $user->id)->lockForUpdate()->first() ?: $user;
            $currentBal = self::parseAmount($freshUser->account_bal ?? 0);
            $newBalance = $isCredit ? ($currentBal + $amount) : ($currentBal - $amount);

            $updates = ['account_bal' => $newBalance];
            if ($target === 'Bonus') {
                $cur = self::parseAmount($freshUser->bonus ?? 0);
                $updates['bonus'] = $isCredit ? ($cur + $amount) : ($cur - $amount);
            } elseif ($target === 'Profit') {
                $cur = self::parseAmount($freshUser->roi ?? 0);
                $updates['roi'] = $isCredit ? ($cur + $amount) : ($cur - $amount);
            } elseif ($target === 'Ref_Bonus') {
                $cur = self::parseAmount($freshUser->ref_bonus ?? 0);
                $updates['ref_bonus'] = $isCredit ? ($cur + $amount) : ($cur - $amount);
            }

            User::where('id', $freshUser->id)->update($updates);

            $fullName = trim(implode(' ', array_filter([
                $freshUser->name ?? '',
                $freshUser->middlename ?? '',
                $freshUser->lastname ?? '',
            ])));

            $dp = new Withdrawal();
            $dp->amount = $amount;
            $dp->to_deduct = $isCredit ? null : $amount;
            $dp->payment_mode = $scope;
            $dp->Description = $description;
            $dp->columns = $target;
            $dp->bal = $newBalance;
            $dp->type = $direction;
            $dp->date = $txDate;
            $dp->created_at = $txDate;
            $dp->updated_at = Carbon::now();
            $dp->accountname = $fullName !== '' ? $fullName : ($freshUser->username ?? 'Account Holder');
            $dp->bankname = $settings->site_name ?? config('app.name', 'Heritage Bank');
            $dp->accountnumber = $freshUser->usernumber;
            $dp->Accounttype = $freshUser->accounttype;
            $dp->country = $freshUser->country;
            $dp->bankaddress = $settings->address ?? null;
            $dp->status = 'Processed';
            $dp->user = $freshUser->id;
            $dp->txn_id = $txnId;
            $dp->save();

            Tp_Transaction::create([
                'user' => $freshUser->id,
                'plan' => $tpPlan,
                'amount' => $amount,
                'type' => $target,
            ]);

            return [$dp, $newBalance];
        });

        $user->account_bal = $newBalance;
        $receipt = self::buildFromWithdrawal($withdrawal, $user, $settings);

        NotificationHelper::create(
            $user,
            sprintf(
                'Your account has been %s with %s (%s). Ref: %s. Available balance: %s.',
                $isCredit ? 'credited' : 'debited',
                $receipt['amount_formatted'],
                $receipt['payment_mode'],
                $receipt['reference'],
                $receipt['balance_formatted'] ?? ($receipt['currency_symbol'] . number_format($newBalance, 2))
            ),
            $isCredit ? 'Account Credited' : 'Account Debited',
            $isCredit ? 'success' : 'info',
            $isCredit ? 'arrow-down-left' : 'arrow-up-right',
            route('previewtransfer', ['id' => $withdrawal->id])
        );

        $emailSent = false;
        if (!empty($options['notify_email'])) {
            $emailSubject = sprintf(
                '%s Alert Notification [%s]',
                $direction,
                $receipt['amount_formatted']
            );
            $emailSent = self::sendReceiptEmail($user, $receipt, $emailSubject);
        }

        return [
            'withdrawal' => $withdrawal,
            'receipt' => $receipt,
            'session_payload' => self::sessionPayload('withdrawal', $withdrawal, $user, $emailSent, $settings),
            'email_sent' => $emailSent,
        ];
    }

    /**
     * Dispatch a formatted receipt email safely without breaking transaction completion on mail failure.
     */
    public static function sendReceiptEmail(?User $user, array $receipt, ?string $subject = null): bool
    {
        if (!$user || empty($user->email)) {
            return false;
        }

        $finalSubject = $subject ?: sprintf(
            '%s - %s (%s)',
            $receipt['site_name'],
            $receipt['document_title'],
            $receipt['reference']
        );

        try {
            Mail::to($user->email)->send(new TransactionReceiptMail($receipt, $user, $finalSubject));
            return true;
        } catch (\Throwable $e) {
            Log::warning('Failed to send transaction receipt email: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'reference' => $receipt['reference'] ?? null,
            ]);
            return false;
        }
    }

    /**
     * Normalize any supported model ('withdrawal', 'deposit', 'card') into a receipt array.
     */
    public static function buildReceiptData(string $source, $model, ?User $owner = null, ?Settings $settings = null): array
    {
        return match (strtolower($source)) {
            'deposit' => self::buildFromDeposit($model, $owner, $settings),
            'card' => self::buildFromCardTransaction($model, $owner, $settings),
            default => self::buildFromWithdrawal($model, $owner, $settings),
        };
    }

    /**
     * Build canonical receipt data from a Withdrawal record (covers credits, debits, transfers, loans).
     */
    public static function buildFromWithdrawal(Withdrawal $dp, ?User $owner = null, ?Settings $settings = null): array
    {
        $settings = $settings ?: Settings::where('id', '1')->first();
        $owner = $owner ?: ($dp->user ? User::find($dp->user) : null);

        $amount = self::parseAmount($dp->amount ?? 0);
        $isCredit = strcasecmp((string) ($dp->type ?? 'Debit'), 'Credit') === 0;
        $direction = $isCredit ? 'credit' : 'debit';
        $directionLabel = $isCredit ? 'Credit' : 'Debit';

        [$currencyCode, $currencySymbol] = self::resolveCurrency($owner, $settings);
        $amountFormatted = $currencySymbol . number_format($amount, 2, '.', ',');
        $signedAmount = ($isCredit ? '+' : '-') . $amountFormatted;

        $balRaw = $dp->bal;
        $balanceAfter = ($balRaw !== null && $balRaw !== '') ? self::parseAmount($balRaw) : null;
        $balanceFormatted = $balanceAfter !== null ? ($currencySymbol . number_format($balanceAfter, 2, '.', ',')) : null;

        $rawDate = $dp->date ?? $dp->created_at ?? $dp->updated_at ?? Carbon::now();
        $parsedDate = Carbon::parse($rawDate);

        $paymentMode = trim((string) ($dp->payment_mode ?: ($isCredit ? 'Account Credit' : 'Account Transfer')));
        $description = trim((string) ($dp->Description ?: ($isCredit ? 'Account Credit Transaction' : 'Account Debit Transaction')));
        $statusMeta = self::resolveStatusMeta((string) ($dp->status ?: 'Processed'));

        $holderName = self::formatUserName($owner) ?: ($dp->accountname ?: 'Account Holder');
        $accountNumber = $owner?->usernumber ?: ($dp->accountnumber ?: 'N/A');
        $accountType = $owner?->accounttype ?: ($dp->Accounttype ?: 'Checking / Savings');

        $isAdminAdjustment = in_array($paymentMode, [
            'International transfer',
            'Local transfer',
            'Crypto Deposit',
            'Check Deposit',
            'Direct Account Credit',
            'Direct Account Debit',
            'Loan Disbursement',
        ], true) || str_contains($paymentMode, 'Adjustment');

        if ($isCredit) {
            $documentTitle = $paymentMode === 'Loan Disbursement'
                ? 'Loan Disbursement Advice'
                : 'Official Credit Receipt';
            $headlineSummary = sprintf(
                'A credit of %s has been posted to account %s via %s.',
                $amountFormatted,
                $accountNumber,
                $paymentMode
            );
        } else {
            $documentTitle = $isAdminAdjustment
                ? 'Official Debit Advice'
                : 'Transaction Confirmation Receipt';
            $headlineSummary = $isAdminAdjustment
                ? sprintf('A debit of %s was processed on account %s via %s.', $amountFormatted, $accountNumber, $paymentMode)
                : sprintf('Transfer of %s via %s (%s).', $amountFormatted, $paymentMode, $statusMeta['label']);
        }

        $counterpartyRows = self::extractWithdrawalPartyRows($dp, $settings, $isCredit, $isAdminAdjustment);

        return self::assembleReceipt([
            'source' => 'withdrawal',
            'id' => $dp->id,
            'reference' => (string) ($dp->txn_id ?: self::generateReference($settings)),
            'direction' => $direction,
            'direction_label' => $directionLabel,
            'document_title' => $documentTitle,
            'headline_summary' => $headlineSummary,
            'status' => $statusMeta,
            'amount' => $amount,
            'amount_formatted' => $amountFormatted,
            'signed_amount' => $signedAmount,
            'fee_formatted' => $currencySymbol . '0.00',
            'currency_code' => $currencyCode,
            'currency_symbol' => $currencySymbol,
            'balance_formatted' => $balanceFormatted,
            'payment_mode' => $paymentMode,
            'description' => $description,
            'date_formatted' => $parsedDate->format('M d, Y'),
            'time_formatted' => $parsedDate->format('h:i A'),
            'datetime_formatted' => $parsedDate->format('M d, Y \a\t h:i A'),
            'account_holder' => $holderName,
            'account_number' => $accountNumber,
            'account_type' => $accountType,
            'account_email' => $owner?->email ?: 'N/A',
            'counterparty_title' => $isCredit ? 'Originating & Channel Details' : 'Beneficiary & Routing Details',
            'counterparty_rows' => $counterpartyRows,
        ], $settings);
    }

    /**
     * Build canonical receipt data from a Deposit record.
     */
    public static function buildFromDeposit(Deposit $deposit, ?User $owner = null, ?Settings $settings = null): array
    {
        $settings = $settings ?: Settings::where('id', '1')->first();
        $owner = $owner ?: ($deposit->user ? User::find($deposit->user) : null);

        $amount = self::parseAmount($deposit->amount ?? 0);
        [$currencyCode, $currencySymbol] = self::resolveCurrency($owner, $settings);
        $amountFormatted = $currencySymbol . number_format($amount, 2, '.', ',');

        $rawDate = $deposit->created_at ?? $deposit->updated_at ?? Carbon::now();
        $parsedDate = Carbon::parse($rawDate);
        $paymentMode = trim((string) ($deposit->payment_mode ?: 'Account Deposit'));
        $description = trim((string) ($deposit->Description ?: ($paymentMode . ' Deposit')));
        $statusMeta = self::resolveStatusMeta((string) ($deposit->status ?: 'Processed'));

        $holderName = self::formatUserName($owner) ?: ($deposit->accountname ?: 'Account Holder');
        $accountNumber = $owner?->usernumber ?: 'N/A';
        $accountType = $owner?->accounttype ?: 'Checking / Savings';
        $currentBalance = $owner ? ($currencySymbol . number_format(self::parseAmount($owner->account_bal ?? 0), 2, '.', ',')) : null;

        return self::assembleReceipt([
            'source' => 'deposit',
            'id' => $deposit->id,
            'reference' => (string) ($deposit->txn_id ?: self::generateReference($settings, 'DEP')),
            'direction' => 'credit',
            'direction_label' => 'Credit',
            'document_title' => 'Official Deposit Receipt',
            'headline_summary' => sprintf(
                'Deposit of %s received via %s (%s).',
                $amountFormatted,
                $paymentMode,
                $statusMeta['label']
            ),
            'status' => $statusMeta,
            'amount' => $amount,
            'amount_formatted' => $amountFormatted,
            'signed_amount' => '+' . $amountFormatted,
            'fee_formatted' => $currencySymbol . '0.00',
            'currency_code' => $currencyCode,
            'currency_symbol' => $currencySymbol,
            'balance_formatted' => $statusMeta['tone'] === 'success' ? $currentBalance : null,
            'payment_mode' => $paymentMode,
            'description' => $description,
            'date_formatted' => $parsedDate->format('M d, Y'),
            'time_formatted' => $parsedDate->format('h:i A'),
            'datetime_formatted' => $parsedDate->format('M d, Y \a\t h:i A'),
            'account_holder' => $holderName,
            'account_number' => $accountNumber,
            'account_type' => $accountType,
            'account_email' => $owner?->email ?: 'N/A',
            'counterparty_title' => 'Deposit Settlement Details',
            'counterparty_rows' => array_values(array_filter([
                ['label' => 'Funding Method', 'value' => $paymentMode],
                ['label' => 'Crediting Institution', 'value' => $settings->site_name ?? config('app.name')],
                $deposit->accountname ? ['label' => 'Remitter / Name', 'value' => $deposit->accountname] : null,
                ['label' => 'Settlement Channel', 'value' => 'Treasury Deposit Processing'],
            ])),
        ], $settings);
    }

    /**
     * Build canonical receipt data from a virtual CardTransaction record.
     */
    public static function buildFromCardTransaction(CardTransaction $tx, ?User $owner = null, ?Settings $settings = null): array
    {
        $settings = $settings ?: Settings::where('id', '1')->first();
        $owner = $owner ?: ($tx->user_id ? User::find($tx->user_id) : null);
        $card = $tx->card ?: ($tx->card_id ? Card::find($tx->card_id) : null);

        $rawAmount = (float) ($tx->amount ?? 0);
        $isCredit = in_array(strtolower((string) $tx->transaction_type), ['topup', 'refund', 'credit'], true)
            || ($rawAmount > 0 && strtolower((string) $tx->transaction_type) !== 'deduction' && strtolower((string) $tx->transaction_type) !== 'purchase');
        $absAmount = abs($rawAmount);

        $currencyCode = strtoupper((string) ($tx->currency ?: ($card->currency ?? ($owner?->currency ?: 'USD'))));
        $currencySymbol = config('currencies.' . $currencyCode, $tx->currency ?: '$');
        if (strlen($currencySymbol) > 4 || $currencySymbol === $currencyCode) {
            $currencySymbol = config('currencies.' . ($owner?->currency ?: 'USD'), '$');
        }
        $amountFormatted = $currencySymbol . number_format($absAmount, 2, '.', ',');

        $rawDate = $tx->transaction_date ?? $tx->created_at ?? Carbon::now();
        $parsedDate = Carbon::parse($rawDate);
        $statusMeta = self::resolveStatusMeta((string) ($tx->status ?: 'completed'));
        $cardMasked = $card ? ('•••• ' . ($card->last_four ?: substr((string) $card->card_number, -4))) : 'Virtual Card';
        $cardTitle = $card
            ? (ucfirst((string) $card->card_level) . ' ' . ucwords(str_replace('_', ' ', (string) $card->card_type)) . ' (' . $cardMasked . ')')
            : 'Virtual Card Account';

        $cardBalance = $card ? ($currencySymbol . number_format((float) ($card->balance ?? 0), 2, '.', ',')) : null;

        return self::assembleReceipt([
            'source' => 'card',
            'id' => $tx->id,
            'reference' => (string) ($tx->transaction_reference ?: self::generateReference($settings, 'CRD')),
            'direction' => $isCredit ? 'credit' : 'debit',
            'direction_label' => $isCredit ? 'Credit' : 'Debit',
            'document_title' => $isCredit ? 'Virtual Card Top-Up Receipt' : 'Virtual Card Debit Receipt',
            'headline_summary' => sprintf(
                '%s %s %s (%s).',
                $cardTitle,
                $isCredit ? 'credited with' : 'debited by',
                $amountFormatted,
                $statusMeta['label']
            ),
            'status' => $statusMeta,
            'amount' => $absAmount,
            'amount_formatted' => $amountFormatted,
            'signed_amount' => ($isCredit ? '+' : '-') . $amountFormatted,
            'fee_formatted' => $currencySymbol . '0.00',
            'currency_code' => $currencyCode,
            'currency_symbol' => $currencySymbol,
            'balance_formatted' => $cardBalance,
            'payment_mode' => 'Virtual Card ' . ucfirst((string) $tx->transaction_type),
            'description' => trim((string) ($tx->description ?: ($isCredit ? 'Card Balance Top-Up' : 'Card Balance Deduction'))),
            'date_formatted' => $parsedDate->format('M d, Y'),
            'time_formatted' => $parsedDate->format('h:i A'),
            'datetime_formatted' => $parsedDate->format('M d, Y \a\t h:i A'),
            'account_holder' => self::formatUserName($owner) ?: 'Card Holder',
            'account_number' => $cardMasked,
            'account_type' => $cardTitle,
            'account_email' => $owner?->email ?: 'N/A',
            'counterparty_title' => 'Card & Authorization Details',
            'counterparty_rows' => array_values(array_filter([
                ['label' => 'Card Product', 'value' => $cardTitle],
                $tx->merchant_name ? ['label' => 'Issuer / Merchant', 'value' => $tx->merchant_name] : null,
                ['label' => 'Operation', 'value' => ucfirst((string) $tx->transaction_type)],
                $cardBalance ? ['label' => 'Current Card Balance', 'value' => $cardBalance] : null,
            ])),
        ], $settings);
    }

    /**
     * Build a compact session payload used by the automatic admin receipt popup modal.
     */
    public static function sessionPayload(
        string $source,
        $model,
        ?User $owner = null,
        bool $emailSent = false,
        ?Settings $settings = null,
        int $batchCount = 1
    ): array {
        $receipt = self::buildReceiptData($source, $model, $owner, $settings);

        return [
            'source' => $source,
            'id' => $receipt['id'],
            'reference' => $receipt['reference'],
            'direction' => $receipt['direction'],
            'direction_label' => $receipt['direction_label'],
            'document_title' => $receipt['document_title'],
            'status_label' => $receipt['status']['label'],
            'status_tone' => $receipt['status']['tone'],
            'signed_amount' => $receipt['signed_amount'],
            'amount_formatted' => $receipt['amount_formatted'],
            'currency_code' => $receipt['currency_code'],
            'balance_formatted' => $receipt['balance_formatted'],
            'account_holder' => $receipt['account_holder'],
            'account_number' => $receipt['account_number'],
            'account_email' => $receipt['account_email'],
            'payment_mode' => $receipt['payment_mode'],
            'description' => $receipt['description'],
            'datetime_formatted' => $receipt['datetime_formatted'],
            'site_name' => $receipt['site_name'],
            'logo_src' => $receipt['logo_src'],
            'primary_color' => $receipt['primary_color'],
            'email_sent' => $emailSent,
            'batch_count' => $batchCount,
            'view_url' => route('admin.receipt.show', ['source' => $source, 'id' => $receipt['id']]),
            'print_url' => route('admin.receipt.show', ['source' => $source, 'id' => $receipt['id'], 'print' => 1]),
            'download_url' => route('admin.receipt.download', ['source' => $source, 'id' => $receipt['id']]),
            'email_url' => route('admin.receipt.email', ['source' => $source, 'id' => $receipt['id']]),
        ];
    }

    private static function assembleReceipt(array $fields, ?Settings $settings): array
    {
        $logo = self::resolveLogo($settings);
        $theme = self::resolveThemeColors();

        return array_merge($fields, [
            'site_name' => $settings->site_name ?? config('app.name', 'Lexingtona Heritage Bank'),
            'site_address' => $settings->site_address ?? url('/'),
            'bank_address' => $settings->address ?? '',
            'support_email' => $settings->contact_email ?? config('mail.from.address', 'support@example.com'),
            'logo_url' => $logo['url'],
            'logo_local_path' => $logo['local_path'],
            'logo_data_uri' => $logo['data_uri'],
            'logo_src' => $logo['src'],
            'primary_color' => $theme['primary_color'],
            'primary_dark' => $theme['primary_color_dark'],
            'primary_soft' => $theme['primary_color_light'],
            'generated_at' => Carbon::now()->format('M d, Y H:i \U\T\C'),
        ]);
    }

    private static function resolveThemeColors(): array
    {
        $appearance = null;
        try {
            if (class_exists(AppearanceSettings::class)) {
                $appearance = AppearanceSettings::first();
            }
        } catch (\Throwable $e) {
            $appearance = null;
        }

        if (class_exists(ThemeHelper::class)) {
            return ThemeHelper::resolve($appearance);
        }

        return [
            'primary_color' => '#016646',
            'primary_color_dark' => '#005f41',
            'primary_color_light' => '#eef7f4',
        ];
    }

    private static function resolveCurrency(?User $owner, ?Settings $settings): array
    {
        $code = strtoupper(trim((string) ($owner?->currency ?: ($settings->s_currency ?: 'USD'))));
        if (strlen($code) !== 3) {
            $code = 'USD';
        }
        $symbol = config('currencies.' . $code, $settings->currency ?? '$');
        if (empty($symbol)) {
            $symbol = '$';
        }
        return [$code, $symbol];
    }

    private static function resolveStatusMeta(string $rawStatus): array
    {
        $normalized = strtolower(trim($rawStatus));
        if (in_array($normalized, ['processed', 'completed', 'approved', 'paid', 'success', 'successful'], true)) {
            return ['label' => 'Completed', 'raw' => $rawStatus, 'tone' => 'success'];
        }
        if (in_array($normalized, ['rejected', 'failed', 'declined', 'cancelled', 'canceled'], true)) {
            return ['label' => ucfirst($normalized), 'raw' => $rawStatus, 'tone' => 'danger'];
        }
        return ['label' => $rawStatus !== '' ? ucfirst($rawStatus) : 'Pending', 'raw' => $rawStatus, 'tone' => 'warning'];
    }

    private static function extractWithdrawalPartyRows(
        Withdrawal $dp,
        ?Settings $settings,
        bool $isCredit,
        bool $isAdminAdjustment
    ): array {
        $rows = [];
        $mode = (string) ($dp->payment_mode ?? '');

        if ($mode === 'International Wire Transfer' || $mode === 'Domestic Transfer') {
            $rows[] = ['label' => 'Beneficiary Name', 'value' => $dp->accountname];
            $rows[] = ['label' => 'Account Number', 'value' => $dp->accountnumber];
            $rows[] = ['label' => 'Bank Name', 'value' => $dp->bankname];
            $rows[] = ['label' => 'Account Type', 'value' => $dp->Accounttype];
            if ($mode === 'International Wire Transfer') {
                $rows[] = ['label' => 'Routing / IBAN', 'value' => $dp->iban];
                $rows[] = ['label' => 'SWIFT / BIC Code', 'value' => $dp->swiftcode];
                $rows[] = ['label' => 'Bank Address', 'value' => $dp->bankaddress];
                $rows[] = ['label' => 'Country', 'value' => $dp->country];
            }
        } elseif ($mode === 'Cryptocurrency') {
            $rows[] = ['label' => 'Asset / Currency', 'value' => $dp->crypto_currency];
            $rows[] = ['label' => 'Blockchain Network', 'value' => $dp->crypto_network];
            $rows[] = ['label' => 'Wallet Address', 'value' => $dp->wallet_address];
        } elseif ($mode === 'PayPal') {
            $rows[] = ['label' => 'PayPal Account', 'value' => $dp->paypal_email];
        } elseif ($mode === 'Wise Transfer') {
            $rows[] = ['label' => 'Recipient Name', 'value' => $dp->wise_fullname];
            $rows[] = ['label' => 'Wise Email', 'value' => $dp->wise_email];
            $rows[] = ['label' => 'Destination Country', 'value' => $dp->wise_country];
        } elseif ($mode === 'Skrill') {
            $rows[] = ['label' => 'Recipient Name', 'value' => $dp->skrill_fullname];
            $rows[] = ['label' => 'Skrill Email', 'value' => $dp->skrill_email];
        } elseif ($mode === 'Venmo') {
            $rows[] = ['label' => 'Venmo Username', 'value' => $dp->venmo_username];
            $rows[] = ['label' => 'Phone Number', 'value' => $dp->venmo_phone];
        } elseif ($mode === 'Zelle') {
            $rows[] = ['label' => 'Recipient Name', 'value' => $dp->zelle_name];
            $rows[] = ['label' => 'Zelle Email', 'value' => $dp->zelle_email];
            $rows[] = ['label' => 'Phone Number', 'value' => $dp->zelle_phone];
        } elseif ($mode === 'Cash App') {
            $rows[] = ['label' => '$Cashtag', 'value' => $dp->cash_app_tag];
            $rows[] = ['label' => 'Recipient Name', 'value' => $dp->cash_app_fullname];
        } elseif ($mode === 'Revolut') {
            $rows[] = ['label' => 'Recipient Name', 'value' => $dp->revolut_fullname];
            $rows[] = ['label' => 'Revolut Email', 'value' => $dp->revolut_email];
            $rows[] = ['label' => 'Phone Number', 'value' => $dp->revolut_phone];
        } elseif ($mode === 'Alipay') {
            $rows[] = ['label' => 'Alipay ID', 'value' => $dp->alipay_id];
            $rows[] = ['label' => 'Recipient Name', 'value' => $dp->alipay_fullname];
        } elseif ($mode === 'WeChat Pay') {
            $rows[] = ['label' => 'WeChat ID', 'value' => $dp->wechat_id];
            $rows[] = ['label' => 'Recipient Name', 'value' => $dp->wechat_name];
        }

        $rows = array_values(array_filter($rows, fn ($row) => !empty($row['value'])));

        if (empty($rows) || $isAdminAdjustment || $isCredit) {
            $rows = array_values(array_filter([
                ['label' => 'Issuing Institution', 'value' => $dp->bankname ?: ($settings->site_name ?? config('app.name'))],
                $dp->accountname ? ['label' => $isCredit ? 'Credited Account Name' : 'Account Name', 'value' => $dp->accountname] : null,
                $dp->accountnumber ? ['label' => 'Account Number', 'value' => $dp->accountnumber] : null,
                ['label' => 'Transaction Channel', 'value' => $mode ?: 'Bank Ledger'],
                !empty($dp->country) ? ['label' => 'Jurisdiction', 'value' => $dp->country] : null,
            ], fn ($row) => !empty($row['value'])));
        }

        return $rows;
    }

    private static function formatUserName(?User $user): string
    {
        if (!$user) {
            return '';
        }
        return trim(implode(' ', array_filter([
            $user->name ?? '',
            $user->middlename ?? '',
            $user->lastname ?? '',
        ])));
    }

    public static function parseAmount($value): float
    {
        return (float) str_replace(',', '', (string) ($value ?? 0));
    }
}

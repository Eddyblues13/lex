@extends('layouts.dash2')
@section('title', $title)
@section('content')

@php
    $user = Auth::user();
    $currencyCode = !empty($user->currency) ? $user->currency : 'USD';
    $currencySymbol = config('currencies.' . $currencyCode, '$');
    $rawAccountType = trim((string) ($user->accounttype ?: 'Savings'));
    $accountTypeLabel = trim(str_ireplace(' Account', '', $rawAccountType)) ?: 'Savings';

    $quickActions = [
        [
            'label' => 'Deposit',
            'icon' => 'arrow-down-left',
            'href' => route('deposits'),
            'bg' => '#e4f6ea',
            'fg' => '#178651',
        ],
        [
            'label' => 'Withdraw',
            'icon' => 'arrow-up-right',
            'href' => route('internationaltransfer'),
            'bg' => '#fef2e2',
            'fg' => '#d6a034',
        ],
        [
            'label' => 'Transfer',
            'icon' => 'send',
            'action' => 'showSendMoney = true',
            'bg' => '#dff2ee',
            'fg' => '#1a6550',
        ],
        [
            'label' => 'History',
            'icon' => 'receipt',
            'href' => route('accounthistory'),
            'bg' => '#fcf5e3',
            'fg' => '#bfac45',
        ],
        [
            'label' => 'Loan',
            'icon' => 'banknote',
            'href' => route('loan'),
            'bg' => '#fceaea',
            'fg' => '#b46d71',
        ],
        [
            'label' => 'Cheque',
            'icon' => 'file-text',
            'href' => route('cheque.deposit'),
            'bg' => '#fef2e2',
            'fg' => '#cea623',
        ],
        [
            'label' => 'IRS Refund',
            'icon' => 'shield-check',
            'href' => route('irs-refund'),
            'bg' => '#dff2ec',
            'fg' => '#206e58',
        ],
        [
            'label' => 'Cards',
            'icon' => 'credit-card',
            'href' => route('cards'),
            'bg' => '#edefee',
            'fg' => '#66726e',
        ],
    ];

    $allTransactions = collect()
        ->merge($withdrawals ?? collect())
        ->merge($deposits ?? collect())
        ->sortByDesc(function ($item) {
            $date = $item->created_at ?? $item->updated_at ?? '1970-01-01 00:00:00';
            return [\Carbon\Carbon::parse($date)->timestamp, $item->id];
        })
        ->take(5)
        ->values();

    $runningBalance = (float) ($user->account_bal ?? 0);
    $transactionRows = $allTransactions->map(function ($transaction) use (&$runningBalance) {
        $isWithdrawalModel = $transaction instanceof \App\Models\Withdrawal;
        $isCredit = ($transaction->type ?? 'Credit') === 'Credit';
        $amount = (float) str_replace(',', '', (string) ($transaction->amount ?? 0));
        $status = (string) ($transaction->status ?? '');

        if (isset($transaction->bal) && $transaction->bal !== null && $transaction->bal !== '') {
            $balanceAfter = (float) str_replace(',', '', (string) $transaction->bal);
            $runningBalance = $isCredit ? ($balanceAfter - $amount) : ($balanceAfter + $amount);
        } else {
            $balanceAfter = $runningBalance;
            $affectsBalance = $isWithdrawalModel
                ? ($status !== 'Rejected')
                : in_array($status, ['Processed', 'Completed'], true);

            if ($affectsBalance) {
                $runningBalance = $isCredit ? ($runningBalance - $amount) : ($runningBalance + $amount);
            }
        }

        $title = !empty($transaction->Description)
            ? $transaction->Description
            : (!empty($transaction->payment_mode)
                ? $transaction->payment_mode
                : ($isCredit ? 'Account Funding' : 'Account Withdrawal'));

        $category = $isCredit
            ? 'Deposit'
            : (!empty($transaction->payment_mode) ? $transaction->payment_mode : 'Withdrawal');

        return (object) [
            'model' => $transaction,
            'isWithdrawalModel' => $isWithdrawalModel,
            'isCredit' => $isCredit,
            'amount' => $amount,
            'balanceAfter' => $balanceAfter,
            'status' => $status,
            'title' => $title,
            'category' => $category,
            'created_at' => $transaction->created_at ?? $transaction->updated_at,
            'href' => $isWithdrawalModel
                ? route('previewtransfer', ['id' => $transaction->id])
                : route('previewtransfer', ['id' => $transaction->id, 'source' => 'deposit']),
        ];
    });
@endphp

<div class="max-w-6xl mx-auto"
    x-data="{
        balanceVisible: true,
        copiedAccount: false,
        showSendMoney: false,
        toggleBalance() {
            this.balanceVisible = !this.balanceVisible;
        },
        copyAccountNumber(value) {
            const markCopied = () => {
                this.copiedAccount = true;
                setTimeout(() => { this.copiedAccount = false; }, 1800);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(value).then(markCopied).catch(() => {});
            } else {
                const temp = document.createElement('textarea');
                temp.value = value;
                temp.style.position = 'fixed';
                temp.style.opacity = '0';
                document.body.appendChild(temp);
                temp.select();
                try {
                    document.execCommand('copy');
                    markCopied();
                } finally {
                    document.body.removeChild(temp);
                }
            }
        }
    }"
    @keydown.escape.window="showSendMoney = false">

    <!-- Alerts -->
    <div>
        <x-danger-alert />
        <x-success-alert />
    </div>

    <!-- Greeting Header -->
    <section class="mb-4 sm:mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-[22px] sm:text-[26px] font-bold tracking-tight text-[#141f1b] leading-snug">
                Hi there, {{ $user->name }}!
            </h1>
            <p class="text-[13px] sm:text-sm text-[#6c7873] mt-0.5">
                Here's what's happening with your account today.
            </p>
        </div>

        <div class="hidden lg:flex items-center gap-3">
            <button type="button"
                @click="showSendMoney = true"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium text-[#141f1b] bg-white border border-[#dce3df] hover:bg-[#eef7f4] hover:border-[#bfe5d9] shadow-[0_1px_2px_rgba(0,0,0,0.03)] transition-colors">
                <i data-lucide="send" class="h-4 w-4 text-[#016646]" aria-hidden="true"></i>
                <span>Transfer</span>
            </button>
            <a href="{{ route('deposits') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium text-white bg-[#016646] hover:bg-[#005b3d] shadow-sm transition-colors">
                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                <span>Deposit Funds</span>
            </a>
        </div>
    </section>

    <!-- Primary Row: Emerald Balance Card + Quick Actions (stacked on phone, 2-col aligned on laptop) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6 items-stretch">
        <!-- Emerald Account Summary Card -->
        <section class="lg:col-span-5 flex" aria-label="Account summary">
            <div class="relative overflow-hidden rounded-2xl text-white w-full flex flex-col justify-between"
                style="background: linear-gradient(135deg, #00855a 0%, #00724d 50%, #005b3d 100%); box-shadow: 0 10px 24px -8px rgba(0, 91, 61, 0.35);">
                <!-- Soft circular surface accents -->
                <div class="pointer-events-none absolute -top-12 -right-12 w-48 h-48 rounded-full bg-white/[0.06]" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -bottom-14 -left-10 w-40 h-40 rounded-full bg-white/[0.05]" aria-hidden="true"></div>

                <div class="relative z-10 p-5 sm:p-6 flex-1 flex flex-col justify-between">
                    <!-- Total Balance -->
                    <div>
                        <p class="text-xs sm:text-sm font-normal text-white/80">Total Balance</p>
                        <div class="mt-1 flex items-center gap-3 flex-wrap">
                            <div x-show="balanceVisible" class="text-[30px] sm:text-[34px] font-bold tracking-tight leading-tight text-white tabular-nums">
                                {{ $currencySymbol }}{{ number_format((float) $user->account_bal, 2, '.', ',') }}
                            </div>
                            <div x-show="!balanceVisible" x-cloak class="text-[30px] sm:text-[34px] font-bold tracking-widest leading-tight text-white" aria-label="Balance hidden">
                                ••••••••
                            </div>
                            <button type="button"
                                @click="toggleBalance()"
                                :aria-label="balanceVisible ? 'Hide balance' : 'Show balance'"
                                class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 inline-flex items-center justify-center transition-colors focus:outline-none focus:ring-2 focus:ring-white/40">
                                <i x-show="balanceVisible" data-lucide="eye-off" class="h-4 w-4 text-white" aria-hidden="true"></i>
                                <i x-show="!balanceVisible" x-cloak data-lucide="eye" class="h-4 w-4 text-white" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Account Number -->
                    <div class="mt-4">
                        <p class="text-xs sm:text-sm font-normal text-white/75">Account Number</p>
                        <div class="mt-0.5 flex items-center gap-2.5">
                            <span class="text-base sm:text-lg font-semibold tracking-wider text-white tabular-nums">
                                {{ $user->usernumber }}
                            </span>
                            <button type="button"
                                @click="copyAccountNumber('{{ $user->usernumber }}')"
                                aria-label="Copy account number"
                                class="w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 inline-flex items-center justify-center transition-colors focus:outline-none focus:ring-2 focus:ring-white/40">
                                <i x-show="!copiedAccount" data-lucide="copy" class="h-3.5 w-3.5 text-white" aria-hidden="true"></i>
                                <i x-show="copiedAccount" x-cloak data-lucide="check" class="h-3.5 w-3.5 text-white" aria-hidden="true"></i>
                            </button>
                            <span x-show="copiedAccount" x-cloak x-transition
                                class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-white/20 text-white">
                                Copied
                            </span>
                        </div>
                    </div>

                    <!-- Account Type -->
                    <div class="mt-4">
                        <p class="text-xs sm:text-sm font-normal text-white/75">Account Type</p>
                        <div class="mt-1.5">
                            <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-medium bg-white/15 text-white border border-white/10">
                                {{ $accountTypeLabel }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quick Actions -->
        <section class="lg:col-span-7 flex flex-col" aria-label="Quick Actions">
            <h2 class="text-[16px] sm:text-lg font-bold text-[#141f1b] mb-3 lg:hidden">Quick Actions</h2>
            <div class="grid grid-cols-4 gap-2.5 sm:gap-3.5 lg:flex-1 lg:auto-rows-fr">
                @foreach ($quickActions as $action)
                    @if (isset($action['action']))
                        <button type="button"
                            @click="{{ $action['action'] }}"
                            class="group bg-white rounded-2xl border border-[#e6ebe8] shadow-[0_1px_3px_rgba(0,0,0,0.03)] hover:shadow-md hover:border-[#bfe5d9] active:scale-[0.98] transition-all px-1 py-3 sm:py-4 flex flex-col items-center justify-center text-center min-h-[84px] sm:min-h-[96px] focus:outline-none focus:ring-2 focus:ring-[#016646]/30">
                            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-full flex items-center justify-center mb-2 transition-transform group-hover:scale-105"
                                style="background-color: {{ $action['bg'] }};">
                                <i data-lucide="{{ $action['icon'] }}" class="h-5 w-5" style="color: {{ $action['fg'] }};" aria-hidden="true"></i>
                            </div>
                            <span class="text-[11px] sm:text-xs font-medium text-[#141f1b] leading-tight">{{ $action['label'] }}</span>
                        </button>
                    @else
                        <a href="{{ $action['href'] }}"
                            class="group bg-white rounded-2xl border border-[#e6ebe8] shadow-[0_1px_3px_rgba(0,0,0,0.03)] hover:shadow-md hover:border-[#bfe5d9] active:scale-[0.98] transition-all px-1 py-3 sm:py-4 flex flex-col items-center justify-center text-center min-h-[84px] sm:min-h-[96px] focus:outline-none focus:ring-2 focus:ring-[#016646]/30">
                            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-full flex items-center justify-center mb-2 transition-transform group-hover:scale-105"
                                style="background-color: {{ $action['bg'] }};">
                                <i data-lucide="{{ $action['icon'] }}" class="h-5 w-5" style="color: {{ $action['fg'] }};" aria-hidden="true"></i>
                            </div>
                            <span class="text-[11px] sm:text-xs font-medium text-[#141f1b] leading-tight">{{ $action['label'] }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
        </section>
    </div>

    <!-- Secondary Row: Recent Transactions + Desktop Account Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Recent Transactions -->
        <section class="lg:col-span-8" aria-label="Recent Transactions">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-[16px] sm:text-lg font-bold text-[#141f1b]">Recent Transactions</h2>
                <a href="{{ route('accounthistory') }}"
                    class="inline-flex items-center gap-0.5 text-xs sm:text-sm font-medium text-[#016646] hover:text-[#005f41] transition-colors py-1">
                    <span>View all</span>
                    <i data-lucide="chevron-right" class="h-4 w-4" aria-hidden="true"></i>
                </a>
            </div>

            <div class="space-y-2.5">
                @forelse ($transactionRows as $row)
                    <a href="{{ $row->href }}"
                        class="flex items-center justify-between gap-3 px-4 py-3.5 sm:px-5 sm:py-4 bg-white rounded-2xl border border-[#e6ebe8] shadow-[0_1px_3px_rgba(0,0,0,0.03)] hover:bg-[#f7fbf9] hover:border-[#bfe5d9] transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-full shrink-0 flex items-center justify-center"
                                style="background-color: {{ $row->isCredit ? '#e4f6ea' : '#fceaea' }};">
                                <i data-lucide="{{ $row->isCredit ? 'arrow-down-left' : 'arrow-up-right' }}"
                                    class="h-4 w-4"
                                    style="color: {{ $row->isCredit ? '#178651' : '#b46d71' }};"
                                    aria-hidden="true"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#141f1b] truncate">{{ $row->title }}</p>
                                <p class="text-xs text-[#788580] mt-0.5 truncate">
                                    {{ $row->category }} &bull; {{ \Carbon\Carbon::parse($row->created_at)->format('M j, g:i A') }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-sm font-semibold tabular-nums {{ $row->isCredit ? 'text-[#016646]' : 'text-[#dc2626]' }}">
                                {{ $row->isCredit ? '+' : '-' }}{{ $currencySymbol }}{{ number_format($row->amount, 2, '.', ',') }}
                            </p>
                            <p class="text-[11px] sm:text-xs text-[#788580] mt-0.5 tabular-nums">
                                Bal: {{ $currencySymbol }}{{ number_format($row->balanceAfter, 2, '.', ',') }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="bg-white rounded-2xl border border-[#e6ebe8] shadow-[0_1px_3px_rgba(0,0,0,0.03)] px-6 py-10 text-center">
                        <div class="w-12 h-12 rounded-full bg-[#eef7f4] text-[#016646] flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="inbox" class="h-6 w-6" aria-hidden="true"></i>
                        </div>
                        <p class="text-sm font-semibold text-[#141f1b]">No transactions yet</p>
                        <p class="text-xs text-[#6c7873] mt-1 mb-4">Your recent account activity will appear here.</p>
                        <a href="{{ route('deposits') }}"
                            class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-medium text-white bg-[#016646] hover:bg-[#005f41] transition-colors">
                            Make a deposit
                        </a>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Account Overview (Desktop / Laptop only) -->
        <aside class="hidden lg:block lg:col-span-4" aria-label="Account overview">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-bold text-[#141f1b]">Account Overview</h2>
                <a href="{{ route('profile') }}"
                    class="inline-flex items-center gap-0.5 text-sm font-medium text-[#016646] hover:text-[#005f41] transition-colors py-1">
                    <span>Settings</span>
                    <i data-lucide="chevron-right" class="h-4 w-4" aria-hidden="true"></i>
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-[#e6ebe8] shadow-[0_1px_3px_rgba(0,0,0,0.03)] p-4 space-y-2.5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#e4f6ea] flex items-center justify-center">
                            <i data-lucide="shield-check" class="h-4 w-4 text-[#178651]" aria-hidden="true"></i>
                        </div>
                        <span class="text-sm text-[#6c7873]">Account Status</span>
                    </div>
                    @php
                        $overviewFrozen = !empty($user->account_frozen);
                        $overviewRawStatus = strtolower(trim((string) ($user->account_status ?? 'inactive')));
                        $overviewIsActive = !$overviewFrozen && $overviewRawStatus === 'active';
                        $overviewStatusLabel = $overviewFrozen
                            ? 'Frozen'
                            : ($overviewIsActive ? 'Active' : ($overviewRawStatus === '' || $overviewRawStatus === 'inactive' ? 'Inactive' : ucfirst($overviewRawStatus)));
                    @endphp
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $overviewIsActive ? 'bg-[#e4f6ea] text-[#016646]' : 'bg-[#fde8e8] text-[#9b2c2c]' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $overviewIsActive ? 'bg-[#16a34a]' : 'bg-[#dc2626]' }}"></span>
                        {{ $overviewStatusLabel }}
                    </span>
                </div>

                <div class="border-t border-[#eef1ef] pt-2.5 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#dff2ee] flex items-center justify-center">
                            <i data-lucide="gauge" class="h-4 w-4 text-[#1a6550]" aria-hidden="true"></i>
                        </div>
                        <span class="text-sm text-[#6c7873]">Transfer Limit</span>
                    </div>
                    <span class="text-sm font-semibold text-[#141f1b] tabular-nums">
                        {{ $currencySymbol }}{{ number_format((float) ($user->limit ?? 0), 2, '.', ',') }}
                    </span>
                </div>

                <div class="border-t border-[#eef1ef] pt-2.5 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#fef2e2] flex items-center justify-center">
                            <i data-lucide="clock" class="h-4 w-4 text-[#d6a034]" aria-hidden="true"></i>
                        </div>
                        <span class="text-sm text-[#6c7873]">Pending Volume</span>
                    </div>
                    <span class="text-sm font-semibold text-[#141f1b] tabular-nums">
                        {{ $currencySymbol }}{{ number_format((float) (($total_deposited_pending ?? 0) + ($total_withdrawal_pending ?? 0)), 2, '.', ',') }}
                    </span>
                </div>

                <div class="border-t border-[#eef1ef] pt-2.5 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#edefee] flex items-center justify-center">
                            <i data-lucide="credit-card" class="h-4 w-4 text-[#66726e]" aria-hidden="true"></i>
                        </div>
                        <span class="text-sm text-[#6c7873]">Virtual Cards</span>
                    </div>
                    <a href="{{ route('cards') }}" class="text-sm font-semibold text-[#016646] hover:text-[#005f41]">
                        {{ isset($cards) ? count($cards) : 0 }} {{ (isset($cards) && count($cards) === 1) ? 'Card' : 'Cards' }} &rarr;
                    </a>
                </div>
            </div>
        </aside>
    </div>

    <!-- Transfer Options Modal -->
    <div x-show="showSendMoney"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto"
        aria-labelledby="transfer-modal-title"
        role="dialog"
        aria-modal="true">
        <div class="flex items-end sm:items-center justify-center min-h-screen px-4 pt-4 pb-6 text-center sm:p-0">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity"
                @click="showSendMoney = false"
                aria-hidden="true"></div>

            <div x-show="showSendMoney"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                class="relative w-full max-w-md bg-white rounded-2xl p-6 text-left shadow-xl transform transition-all z-10">
                <button type="button"
                    @click="showSendMoney = false"
                    aria-label="Close modal"
                    class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 min-w-[36px] min-h-[36px] flex items-center justify-center rounded-lg">
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>

                <div class="text-center mb-5">
                    <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-[#dff2ec] mb-3">
                        <i data-lucide="send" class="h-6 w-6 text-[#016646]" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-lg font-bold text-[#141f1b]" id="transfer-modal-title">Transfer Funds</h3>
                    <p class="mt-1 text-xs sm:text-sm text-[#6c7873]">Choose how you would like to send money</p>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('localtransfer') }}"
                        class="flex items-center justify-between p-4 rounded-xl bg-[#f7fbf9] hover:bg-[#eef7f4] border border-gray-200/80 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-full bg-[#e4f6ea] flex items-center justify-center shrink-0">
                                <i data-lucide="landmark" class="h-5 w-5 text-[#178651]" aria-hidden="true"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-[#141f1b]">Local Transfer</p>
                                <p class="text-xs text-[#6c7873]">Fast domestic bank transfer</p>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" class="h-5 w-5 text-gray-400" aria-hidden="true"></i>
                    </a>

                    <a href="{{ route('internationaltransfer') }}"
                        class="flex items-center justify-between p-4 rounded-xl bg-[#f7fbf9] hover:bg-[#eef7f4] border border-gray-200/80 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-full bg-[#dff2ee] flex items-center justify-center shrink-0">
                                <i data-lucide="globe" class="h-5 w-5 text-[#016646]" aria-hidden="true"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-[#141f1b]">Bank &amp; International Transfer</p>
                                <p class="text-xs text-[#6c7873]">Wire, crypto, and global payouts</p>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" class="h-5 w-5 text-gray-400" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

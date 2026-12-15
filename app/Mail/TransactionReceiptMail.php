<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TransactionReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $receipt;
    public ?User $user;
    public string $receiptSubject;

    /**
     * Create a new transaction receipt email instance.
     */
    public function __construct(array $receipt, ?User $user, string $receiptSubject)
    {
        $this->receipt = $receipt;
        $this->user = $user;
        $this->receiptSubject = $receiptSubject;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->view('emails.transaction-receipt', [
            'receipt' => $this->receipt,
            'user' => $this->user,
        ])->subject($this->receiptSubject);
    }
}

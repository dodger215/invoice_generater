<?php

namespace App\Mail;

use App\Models\User;
use App\Models\UserInvoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ThankYouMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $invoice;
    public $amount;
    public $paymentMethod;

    public function __construct(User $user, UserInvoice $invoice, $amount, $paymentMethod = 'Mobile Money')
    {
        $this->user = $user;
        $this->invoice = $invoice;
        $this->amount = $amount;
        $this->paymentMethod = $paymentMethod;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Thank You for Your Payment - Invoice #' . $this->invoice->unique_id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.thank_you',
        );
    }
}

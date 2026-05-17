<?php

namespace App\Mail;

use App\Models\UserInvoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $invoice;
    public $clientName;
    public $businessName;
    public $total;

    public function __construct(UserInvoice $invoice, $clientName, $businessName, $total)
    {
        $this->invoice = $invoice;
        $this->clientName = $clientName;
        $this->businessName = $businessName;
        $this->total = $total;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Invoice Issued - #' . $this->invoice->unique_id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice',
        );
    }
}

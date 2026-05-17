@extends('emails.layout', ['title' => 'Thank You for Your Payment'])

@section('content')
<h2 style="margin-top: 0; color: #1e293b;">Thank You for Your Business!</h2>
<p>Hi {{ $user->name }},</p>
<p>This is a quick note to confirm that we've received your payment for invoice <strong>#{{ $invoice->unique_id }}</strong>.</p>

<div class="invoice-details">
    <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; margin-bottom: 10px;">
        <span style="font-weight: 700; color: #1e293b;">Transaction Summary</span>
    </div>
    <div style="display: table; width: 100%;">
        <div style="display: table-row;">
            <div style="display: table-cell; padding: 5px 0; color: #64748b;">Amount Paid:</div>
            <div style="display: table-cell; padding: 5px 0; text-align: right; font-weight: 600;">${{ number_format($amount, 2) }}</div>
        </div>
        <div style="display: table-row;">
            <div style="display: table-cell; padding: 5px 0; color: #64748b;">Date:</div>
            <div style="display: table-cell; padding: 5px 0; text-align: right; font-weight: 600;">{{ now()->format('M d, Y') }}</div>
        </div>
        <div style="display: table-row;">
            <div style="display: table-cell; padding: 5px 0; color: #64748b;">Payment Method:</div>
            <div style="display: table-cell; padding: 5px 0; text-align: right; font-weight: 600;">{{ $paymentMethod ?? 'Credit Card' }}</div>
        </div>
    </div>
</div>

<p style="margin-top: 20px;">You can view and download your full receipt by clicking the button below.</p>
<a href="{{ url('/invoices/' . $invoice->id) }}" class="button">View Receipt</a>

<p style="margin-top: 30px;">We appreciate your prompt payment and look forward to working with you again soon.</p>
@endsection

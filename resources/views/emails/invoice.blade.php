@extends('emails.layout', ['title' => 'Invoice ' . $invoice->unique_id])

@section('content')
<h2 style="margin-top: 0; color: #1e293b;">New Invoice Issued</h2>
<p>Hi {{ $clientName }},</p>
<p>An invoice has been generated for your recent transaction with <strong>{{ $businessName }}</strong>.</p>

<div class="invoice-details" style="border-left: 4px solid #2563eb;">
    <div style="display: table; width: 100%;">
        <div style="display: table-row;">
            <div style="display: table-cell; padding: 5px 0; color: #64748b;">Invoice ID:</div>
            <div style="display: table-cell; padding: 5px 0; text-align: right; font-weight: 700; color: #1e293b;">{{ $invoice->unique_id }}</div>
        </div>
        <div style="display: table-row;">
            <div style="display: table-cell; padding: 5px 0; color: #64748b;">Due Date:</div>
            <div style="display: table-cell; padding: 5px 0; text-align: right; font-weight: 600; color: #ef4444;">{{ \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') }}</div>
        </div>
        <div style="display: table-row; font-size: 1.2em;">
            <div style="display: table-cell; padding: 15px 0 5px 0; color: #1e293b; font-weight: 700;">Total Amount:</div>
            <div style="display: table-cell; padding: 15px 0 5px 0; text-align: right; font-weight: 800; color: #2563eb;">${{ number_format($total, 2) }}</div>
        </div>
    </div>
</div>

<p style="margin-top: 20px;">Please ensure payment is made by the due date to avoid any late fees.</p>
<a href="{{ url('/pay/' . $invoice->id) }}" class="button">Pay Invoice Now</a>

<p style="margin-top: 30px; font-size: 0.9em; color: #94a3b8;">You are receiving this email because a transaction was initiated under your account. If this wasn't you, please contact support immediately.</p>
@endsection

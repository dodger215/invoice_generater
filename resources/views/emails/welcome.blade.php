@extends('emails.layout', ['title' => 'Welcome to ' . config('app.name')])

@section('content')
<h2 style="margin-top: 0; color: #1e293b;">Welcome, {{ $user->name }}!</h2>
<p>We're thrilled to have you join us. Your account is now active and you can start generating professional invoices in seconds.</p>
<p>With our platform, you can:</p>
<ul style="padding-left: 20px;">
    <li>Create custom invoice templates</li>
    <li>Track transaction history</li>
    <li>Manage client information securely</li>
    <li>Accept payments with ease</li>
</ul>
<a href="{{ url('/dashboard') }}" class="button">Go to Dashboard</a>
<p style="margin-top: 30px;">If you have any questions, simply reply to this email. We're here to help!</p>
@endsection

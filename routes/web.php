<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleOAuthController;
use App\Http\Controllers\PaymentController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;

use App\Models\Template;

Route::get('/', function () {
    $templates = Template::take(20)->get();
    return view('welcome', compact('templates'));
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/test-login', function () {
    $user = \App\Models\User::first();
    if ($user) {
        \Illuminate\Support\Facades\Auth::login($user);
        return redirect('/home');
    }
    return 'No user found. Please seed the database.';
});

Route::get('/auth/google', [GoogleOAuthController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleOAuthController::class, 'callback'])->name('google.callback');

Route::middleware(['auth'])->group(function () {
    // Dashboard & Settings
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/settings', [HomeController::class, 'settings'])->name('settings');
    Route::post('/settings', [HomeController::class, 'updateSettings'])->name('settings.update');
    
    // Custom Invoice Builder Page
    Route::get('/invoices/create', [HomeController::class, 'createTemplate'])->name('templates.create');
    Route::post('/invoices/create', [HomeController::class, 'storeTemplate'])->name('templates.store_custom');
    
    // Existing Template Customization Page
    Route::get('/templates/{template}/customize', [HomeController::class, 'customizeTemplate'])->name('templates.customize');

    // Payments
    Route::post('/pay/{invoice}', [PaymentController::class, 'initiate'])->name('payment.initiate');
    Route::get('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
    Route::post('/pay/export/{invoice}', [PaymentController::class, 'initiateExport'])->name('payment.initiate_export');
    Route::get('/payment/verify/{reference}', [PaymentController::class, 'verifyAjax'])->name('payment.verify_ajax');

    // Invoices with Rate Limits
    Route::post('/invoices/generate', [InvoiceController::class, 'store'])->name('invoices.store')->middleware('throttle:10,1');
    Route::post('/invoices/bulk-generate', [InvoiceController::class, 'bulkStore'])->name('invoices.bulk_store')->middleware('throttle:5,1');
    Route::get('/invoices/{invoice}/export/{format}', [InvoiceController::class, 'export'])->name('invoices.export');

    Route::get('/logout', function () {
        Illuminate\Support\Facades\Auth::logout();
        return redirect('/');
    })->name('logout');
});

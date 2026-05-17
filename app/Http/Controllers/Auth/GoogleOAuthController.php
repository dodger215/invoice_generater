<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\GoogleOAuthService;
use Laravel\Socialite\Facades\Socialite;

class GoogleOAuthController extends Controller
{
    protected $googleOAuthService;

    public function __construct(GoogleOAuthService $googleOAuthService)
    {
        $this->googleOAuthService = $googleOAuthService;
    }

    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $this->googleOAuthService->handleProviderCallback();

        return redirect()->intended('/home');
    }
}

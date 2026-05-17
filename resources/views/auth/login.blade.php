<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - InvoiceGen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0f172a; color: #f8fafc; }
        .accent-bg { background-color: #1e40af; }
        .accent-hover:hover { background-color: #1d4ed8; }
        .border-premium { border-color: #334155; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-6">
    <div class="w-full max-w-md bg-slate-900 border border-premium p-10 rounded-3xl card-shadow">
        <div class="text-center mb-8">
            <a href="/" class="text-3xl font-extrabold tracking-tight">Invoice<span class="text-blue-500">Gen</span></a>
            <h2 class="text-xl font-bold text-white mt-4">Welcome Back</h2>
            <p class="text-sm text-slate-400 mt-2">Log in instantly to access your customizable invoice workspace.</p>
        </div>

        <div class="space-y-4">
            <a href="/auth/google" class="w-full flex items-center justify-center gap-3 px-6 py-4 bg-white text-slate-900 hover:bg-slate-100 transition rounded-2xl font-bold text-center">
                <svg class="w-5 h-5" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l3.66-2.85z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.85c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                Continue with Google
            </a>

            <div class="relative flex py-4 items-center">
                <div class="flex-grow border-t border-slate-800"></div>
                <span class="flex-shrink mx-4 text-slate-500 text-xs uppercase font-bold tracking-wider">Passwordless System</span>
                <div class="flex-grow border-t border-slate-800"></div>
            </div>

            <p class="text-xs text-center text-slate-500">
                To guarantee maximum account security, InvoiceGen uses a secure Google OAuth flow. No password registration is required.
            </p>
        </div>
    </div>
</body>
</html>

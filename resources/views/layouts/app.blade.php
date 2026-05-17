<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'InvoiceGen') - Professional Invoice Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; }
        .card-shadow { box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col justify-between">

    <!-- Premium Top Navigation Navbar (No Sidebar) -->
    <nav class="bg-slate-900 text-white shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center gap-8">
                    <!-- Brand Logo -->
                    <div class="flex-shrink-0">
                        <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight">
                            Invoice<span class="text-blue-400">Gen</span>
                        </a>
                    </div>
                    <!-- Navigation Links -->
                    <div class="hidden md:flex space-x-2">
                        <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl font-bold transition hover:bg-white/5 {{ request()->routeIs('home') ? 'bg-white/10 text-white' : 'text-slate-300' }}">
                            Home Studio
                        </a>
                        <a href="{{ route('templates.create') }}" class="px-4 py-2.5 rounded-xl font-bold transition hover:bg-white/5 {{ request()->routeIs('templates.create') ? 'bg-white/10 text-white' : 'text-slate-300' }}">
                            Create Your Invoice
                        </a>
                        <a href="{{ route('settings') }}" class="px-4 py-2.5 rounded-xl font-bold transition hover:bg-white/5 {{ request()->routeIs('settings') ? 'bg-white/10 text-white' : 'text-slate-300' }}">
                            Appearance
                        </a>
                    </div>
                </div>

                <!-- Right Side User Menu -->
                <div class="flex items-center gap-4">
                    <div class="flex items-center space-x-3 bg-white/5 px-4 py-2 rounded-2xl border border-white/5">
                        @if(Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar }}" class="w-8 h-8 rounded-full">
                        @else
                            <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center font-bold text-xs text-white">
                                {{ substr(Auth::user()->name, 0, 2) }}
                            </div>
                        @endif
                        <span class="hidden sm:inline text-sm font-bold text-slate-200">{{ Auth::user()->name }}</span>
                    </div>

                    <a href="{{ route('logout') }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold rounded-xl border border-slate-700 transition">
                        Sign Out
                    </a>
                </div>
            </div>
            
            <!-- Mobile Navigation Tab Row -->
            <div class="flex md:hidden justify-around border-t border-white/5 py-2">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-0.5 text-xs font-bold {{ request()->routeIs('home') ? 'text-blue-400' : 'text-slate-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Home</span>
                </a>
                <a href="{{ route('templates.create') }}" class="flex flex-col items-center gap-0.5 text-xs font-bold {{ request()->routeIs('templates.create') ? 'text-blue-400' : 'text-slate-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Builder</span>
                </a>
                <a href="{{ route('settings') }}" class="flex flex-col items-center gap-0.5 text-xs font-bold {{ request()->routeIs('settings') ? 'text-blue-400' : 'text-slate-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Settings</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content Panel -->
    <main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Global Alert Notification UI -->
        @if(session('success') || session('error'))
            <div class="mb-6 p-4 rounded-2xl border transition duration-300 flex items-center gap-3 {{ session('success') ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800' }}">
                <span class="w-2 h-2 rounded-full {{ session('success') ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500 animate-pulse' }}"></span>
                <span class="text-sm font-semibold">{{ session('success') ?? session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-500 border-t border-slate-800 py-8 text-center text-sm">
        <p>&copy; {{ date('Y') }} InvoiceGen. Built for speed, styled for impact.</p>
    </footer>
</body>
</html>

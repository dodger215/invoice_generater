<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InvoiceGen - Modern Invoice Customization Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0f172a; color: #f8fafc; }
        .accent-bg { background-color: #1e40af; }
        .accent-hover:hover { background-color: #1d4ed8; }
        .border-premium { border-color: #334155; }
        
        @keyframes zoomPulse {
            0%, 100% { transform: scale(1); opacity: 0.8; }
            50% { transform: scale(1.15); opacity: 1; }
        }
        .zoom-pulse { animation: zoomPulse 2s infinite ease-in-out; }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between overflow-x-hidden">
    <!-- Premium Zooming Logo Page Render Loader -->
    <div id="page-loader" class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-slate-950 transition duration-700">
        <div class="text-4xl font-extrabold tracking-tight text-white zoom-pulse">
            Invoice<span class="text-blue-500">Gen</span>
        </div>
        <div class="mt-4 text-[10px] text-slate-500 font-bold tracking-widest uppercase">Loading Creative Studio...</div>
    </div>

    <!-- Navigation -->
    <nav class="container mx-auto px-6 py-6 flex items-center justify-between border-b border-premium">
        <a href="/" class="text-2xl font-extrabold tracking-tight">Invoice<span class="text-blue-500">Gen</span></a>
        <div class="flex items-center space-x-4">
            <a href="/login" class="px-6 py-2.5 bg-slate-800 text-slate-200 border border-slate-700 rounded-xl hover:bg-slate-700 transition font-medium">Log In</a>
            <a href="/auth/google" class="px-6 py-2.5 accent-bg text-white rounded-xl accent-hover transition font-medium">Get Started</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="container mx-auto px-6 py-20 flex flex-col lg:flex-row items-center justify-between gap-12 flex-1">
        <div class="flex-1 space-y-8">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20">
                Premium Invoice Customization
            </span>
            <h1 class="text-5xl lg:text-7xl font-extrabold leading-tight text-white tracking-tight">
                Design Invoices like a <span class="text-blue-500">Professional</span>.
            </h1>
            <p class="text-lg text-slate-400 max-w-xl">
                A highly customizable workspace built for modern businesses. Instantly generate, customize, and export high-converting invoice layouts styled to your branding.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 pt-4">
                <a href="/auth/google" class="flex items-center justify-center gap-3 px-8 py-4 accent-bg text-white font-bold rounded-2xl accent-hover shadow-xl shadow-blue-500/10 transition">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                        <path d="M12.24 10.285V14.4h6.887c-.648 2.41-2.519 4.114-5.136 4.114-3.51 0-6.386-2.876-6.386-6.386 0-3.51 2.876-6.386 6.386-6.386 1.63 0 3.122.617 4.254 1.62l3.059-3.059C19.345 2.1 15.977 1 12.24 1 6.033 1 1 6.033 1 12.24s5.033 11.24 11.24 11.24c5.897 0 10.867-4.25 10.867-11.24 0-.748-.093-1.428-.267-1.955H12.24z"/>
                    </svg>
                    Continue with Google
                </a>
                <a href="/login" class="flex items-center justify-center px-8 py-4 bg-slate-800 border border-slate-700 text-white font-bold rounded-2xl hover:bg-slate-700 transition">
                    Try Demo Workspace
                </a>
            </div>
            <div class="flex items-center gap-6 pt-6 border-t border-premium max-w-lg">
                <div>
                    <p class="text-2xl font-extrabold text-white">250+</p>
                    <p class="text-sm text-slate-500">Premium Styles</p>
                </div>
                <div class="h-8 w-px bg-slate-700"></div>
                <div>
                    <p class="text-2xl font-extrabold text-white">7 GHS</p>
                    <p class="text-sm text-slate-500">Flat Export Fee</p>
                </div>
                <div class="h-8 w-px bg-slate-700"></div>
                <div>
                    <p class="text-2xl font-extrabold text-white">100%</p>
                    <p class="text-sm text-slate-500">Mobile Money Integrated</p>
                </div>
            </div>
        </div>

        <!-- Right Side Mockup -->
        <div class="flex-1 w-full max-w-xl bg-slate-900 border border-premium p-8 rounded-3xl relative card-shadow">
            <div class="flex items-center justify-between border-b border-premium pb-4 mb-6">
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                    <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                </div>
                <span class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Live Design Studio</span>
            </div>
            <div class="space-y-6">
                <div class="h-12 bg-slate-800 rounded-xl w-3/4 animate-pulse"></div>
                <div class="space-y-3">
                    <div class="h-4 bg-slate-800 rounded-lg w-full animate-pulse"></div>
                    <div class="h-4 bg-slate-800 rounded-lg w-5/6 animate-pulse"></div>
                </div>
                <div class="pt-6 border-t border-premium flex justify-between items-center">
                    <div class="h-8 bg-slate-800 rounded-lg w-1/4 animate-pulse"></div>
                    <div class="h-10 w-28 bg-blue-600 rounded-xl"></div>
                </div>
            </div>
        </div>
    </main>

    <!-- Showcase Templates Section with Category Tabs and Search -->
    <section class="border-t border-premium bg-slate-900/40 py-20" x-data="showcase()">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20 mb-4">
                    Explore Premium Styles
                </span>
                <h3 class="text-3xl font-extrabold text-white tracking-tight">Available Premium Layout Variations</h3>
                <p class="text-sm text-slate-400 mt-2">Browse the first 20 stunning custom-styled designs loaded and ready to use in your creative studio.</p>
            </div>

            <!-- Categories and Search Filters -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 bg-slate-900/80 p-6 rounded-3xl border border-premium mb-10">
                <div class="flex flex-wrap gap-2">
                    @foreach(['All', 'Standard Invoice', 'Pro Forma Invoice', 'Commercial Invoice', 'Recurring Invoice', 'Credit Memo', 'Past-Due Invoice'] as $cat)
                        <button 
                            @click="activeCategory = '{{ $cat }}'" 
                            :class="activeCategory === '{{ $cat }}' ? 'bg-blue-600 text-white' : 'bg-slate-800 text-slate-400 hover:bg-slate-700'"
                            class="px-4 py-2.5 rounded-xl font-bold transition text-xs">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
                <div class="relative w-full lg:w-64">
                    <input type="text" x-model="search" placeholder="Search templates..." class="w-full pl-10 pr-4 py-2.5 bg-slate-800 border border-slate-700 focus:border-blue-500 focus:outline-none rounded-xl text-xs text-white">
                    <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <!-- Templates Grid Wrapper with Loader -->
            <div class="relative min-h-[350px]">
                <!-- Fetching Skeletal Loader -->
                <div x-show="loading" class="absolute inset-0 z-20 flex items-center justify-center bg-slate-950/40 backdrop-blur-sm rounded-3xl" style="display: none;">
                    <div class="flex flex-col items-center gap-3">
                        <div class="w-10 h-10 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
                        <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">Syncing Studio Layouts...</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($templates as $template)
                    <div 
                        x-show="matches('{{ $template->type }}', '{{ $template->description }}')"
                        class="bg-slate-900 border border-premium p-6 rounded-2xl flex flex-col justify-between hover:border-blue-500 transition duration-300">
                        <div>
                            <!-- Live Miniature Layout Preview -->
                            <div class="relative w-full h-48 overflow-hidden rounded-xl border border-slate-800 bg-white mb-4 shadow-inner">
                                <div class="absolute inset-0 select-none pointer-events-none" style="transform: scale(0.27); transform-origin: top left; width: 370%; height: 370%;">
                                    {!! \Illuminate\Support\Facades\Blade::render($template->html_template, [
                                        'logo_url' => '',
                                        'header_text' => 'INVOICE',
                                        'unique_id' => 'INV-001',
                                        'issue_date' => date('Y-m-d'),
                                        'due_date' => date('Y-m-d'),
                                        'business_name' => 'Acme Inc.',
                                        'business_address' => 'Accra, Ghana',
                                        'client_info' => ['name' => 'John Doe', 'address' => 'Ghana', 'email' => 'client@email.com'],
                                        'custom_1' => '',
                                        'custom_2' => '',
                                        'tax_rate' => 10,
                                        'terms' => 'Net 30',
                                        'notes' => 'Thank you!'
                                    ]) !!}
                                </div>
                            </div>
                            <h4 class="font-bold text-sm text-white truncate">{{ $template->type }}</h4>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $template->description }}</p>
                        </div>
                        <button 
                            @click="previewTemplate('{{ $template->id }}', '{{ $template->type }}', '{{ $template->description }}')"
                            class="mt-4 w-full py-2.5 bg-slate-800 border border-slate-700 hover:bg-slate-700 text-slate-200 text-xs font-bold rounded-xl text-center block transition">
                            Preview Layout
                        </button>
                    </div>
                @endforeach
            </div>
            </div>
        </div>

        <!-- Interactive Preview Modal (PC View Dialog / Mobile Bottom Sheet) -->
        <div 
            x-show="modalOpen" 
            class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            style="display: none;">
            
            <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-sm" @click="modalOpen = false"></div>

            <div 
                class="relative bg-slate-900 border border-premium w-full max-w-2xl rounded-3xl overflow-hidden shadow-2xl flex flex-col justify-between"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="translate-y-full sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="translate-y-0 sm:scale-100"
                x-transition:leave-end="translate-y-full sm:translate-y-0 sm:scale-95">

                <div class="p-6 md:p-8 space-y-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-lg font-bold text-white" x-text="activeTemplate.name"></h4>
                            <p class="text-xs text-slate-400 mt-1" x-text="activeTemplate.description"></p>
                        </div>
                        <button @click="modalOpen = false" class="text-slate-400 hover:text-white">&times;</button>
                    </div>

                    <!-- Sandbox Layout Preview representation inside modal -->
                    <div class="bg-white rounded-2xl shadow-xl overflow-y-auto max-h-[55vh]" x-html="activeTemplate.html">
                    </div>
                </div>

                <div class="p-6 bg-slate-950/60 border-t border-premium flex gap-3">
                    <button @click="modalOpen = false" class="flex-1 py-3 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl transition text-xs text-center">Close Preview</button>
                    <a href="/login" class="flex-1 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition text-xs text-center flex items-center justify-center gap-2">
                        Try this Template
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-premium py-8 text-center text-slate-500 text-sm">
        <p>&copy; {{ date('Y') }} InvoiceGen. Built for speed, styled for impact.</p>
    </footer>

    @php
        $compiledPreviews = [];
        foreach ($templates as $t) {
            $compiledPreviews[$t->id] = \Illuminate\Support\Facades\Blade::render($t->html_template, [
                'logo_url' => '',
                'header_text' => 'PREVIEW INVOICE',
                'unique_id' => 'INV-2026-XYZ',
                'issue_date' => date('Y-m-d'),
                'due_date' => date('Y-m-d', strtotime('+30 days')),
                'business_name' => 'Acme Global Services Ltd.',
                'business_address' => '78 Boundary Road, East Legon, Accra',
                'client_info' => [
                    'name' => 'Dr. Abigail Kwarteng',
                    'address' => 'Suite 10, Premier Towers, Accra',
                    'email' => 'client@abigailkwarteng.com',
                    'country' => 'Ghana',
                    'weight' => '1.5kg'
                ],
                'custom_1' => '',
                'custom_2' => '',
                'tax_rate' => 12.5,
                'terms' => 'COD / Cash On Delivery',
                'notes' => 'Thank you for choosing Acme Services. We look forward to working with you again!'
            ]);
        }
    @endphp

    <script>
        function showcase() {
            return {
                activeCategory: 'All',
                search: '',
                loading: false,
                modalOpen: false,
                previews: @json($compiledPreviews),
                activeTemplate: {
                    id: '',
                    name: '',
                    description: '',
                    html: ''
                },

                init() {
                    this.$watch('activeCategory', () => this.triggerLoad());
                    this.$watch('search', () => this.triggerLoad());
                },

                triggerLoad() {
                    this.loading = true;
                    setTimeout(() => { this.loading = false; }, 350);
                },

                matches(type, desc) {
                    const searchLower = this.search.toLowerCase();
                    const matchesSearch = type.toLowerCase().includes(searchLower) || desc.toLowerCase().includes(searchLower);
                    if (this.activeCategory === 'All') return matchesSearch;
                    return type.toLowerCase().includes(this.activeCategory.toLowerCase()) && matchesSearch;
                },

                previewTemplate(id, name, desc) {
                    this.activeTemplate = { id, name, description: desc, html: this.previews[id] };
                    this.modalOpen = true;
                }
            }
        }

        window.addEventListener('load', () => {
            const loader = document.getElementById('page-loader');
            if (loader) {
                loader.classList.add('opacity-0');
                setTimeout(() => loader.remove(), 700);
            }
        });
    </script>
</body>
</html>

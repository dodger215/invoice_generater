@extends('layouts.app')

@section('title', 'Workspace')
@section('header_title', 'Design Studio Workspace')

@section('content')
<div class="space-y-8" x-data="workspace()">
    <!-- Recently Used & Exported Blueprints Section -->
    @if($recentInvoices->isNotEmpty())
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-slate-800 uppercase tracking-widest flex items-center gap-2 select-none">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600 animate-pulse"></span>
                    Recently Used & Exported Blueprints
                </h3>
                <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">{{ $recentInvoices->count() }} active designs</span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($recentInvoices as $invoice)
                    @if($invoice->template)
                        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm hover:border-blue-500 transition duration-300 flex flex-col justify-between">
                            <div>
                                <!-- Miniature Compiled User Invoice Layout -->
                                <div class="relative w-full h-36 overflow-hidden rounded-2xl border border-slate-200 bg-white mb-4 shadow-inner">
                                    <div class="absolute inset-0 select-none pointer-events-none" style="transform: scale(0.20); transform-origin: top left; width: 500%; height: 500%;">
                                        {!! \Illuminate\Support\Facades\Blade::render($invoice->template->html_template, [
                                            'logo_url' => $invoice->logo_url ?? '',
                                            'header_text' => $invoice->standardElement->header_text ?? 'INVOICE',
                                            'unique_id' => $invoice->standardElement->unique_id ?? 'INV-001',
                                            'issue_date' => optional($invoice->standardElement->issue_date)->format('Y-m-d') ?? date('Y-m-d'),
                                            'due_date' => optional($invoice->standardElement->due_date)->format('Y-m-d') ?? date('Y-m-d'),
                                            'business_name' => $invoice->standardElement->business_name ?? 'Acme Inc.',
                                            'business_address' => $invoice->standardElement->business_address ?? 'Accra, Ghana',
                                            'client_info' => $invoice->standardElement->client_info ?? ['name' => 'John Doe', 'address' => 'Ghana', 'email' => 'client@email.com'],
                                            'custom_1' => $invoice->standardElement->custom_field_1 ?? '',
                                            'custom_2' => $invoice->standardElement->custom_field_2 ?? '',
                                            'tax_rate' => $invoice->standardElement->tax_rate ?? 10,
                                            'terms' => $invoice->standardElement->terms_and_conditions ?? 'Net 30',
                                            'notes' => $invoice->standardElement->notes ?? 'Thank you!'
                                        ]) !!}
                                    </div>
                                </div>
                                <h4 class="font-bold text-slate-800 text-xs truncate">{{ $invoice->standardElement->business_name ?? 'Acme Inc' }}</h4>
                                <p class="text-[10px] text-blue-600 font-extrabold mt-0.5">#{{ $invoice->standardElement->unique_id ?? 'INV-001' }}</p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-400">
                                <span>Used {{ $invoice->created_at->diffForHumans() }}</span>
                                <a href="{{ route('invoices.export', ['invoice' => $invoice->id, 'format' => 'pdf']) }}" class="text-blue-600 hover:underline font-bold">Download PDF</a>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    <!-- Category Tabs & Filters -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-100 card-shadow">
        <div class="flex flex-wrap gap-2">
            @foreach(['All', 'Standard Invoice', 'Pro Forma Invoice', 'Commercial Invoice', 'Recurring Invoice', 'Credit Memo', 'Past-Due Invoice'] as $cat)
                <button 
                    @click="activeCategory = '{{ $cat }}'" 
                    :class="activeCategory === '{{ $cat }}' ? 'bg-blue-600 text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'"
                    class="px-4 py-2.5 rounded-xl font-bold transition text-xs">
                    {{ $cat }}
                </button>
            @endforeach
        </div>
        <div class="relative w-full md:w-64">
            <input type="text" x-model="search" placeholder="Search templates..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-xs">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <!-- Template Showcases Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($templates as $template)
            <div 
                x-show="matches('{{ $template->type }}', '{{ $template->description }}')"
                class="group bg-white rounded-3xl border border-slate-200 p-6 hover:border-blue-500 transition duration-300 flex flex-col justify-between">
                <div>
                    <!-- Live Miniature Layout Preview -->
                    <div class="relative w-full h-44 overflow-hidden rounded-xl border border-slate-200 bg-white mb-4 shadow-inner">
                        <div class="absolute inset-0 select-none pointer-events-none" style="transform: scale(0.24); transform-origin: top left; width: 417%; height: 417%;">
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
                    
                    <h4 class="font-extrabold text-slate-800 text-sm mb-1 truncate">{{ $template->type }}</h4>
                    <p class="text-xs text-slate-500 line-clamp-2">{{ $template->description }}</p>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between mt-4">
                    <span class="text-xs font-bold text-slate-400">Canva Ready</span>
                    <a 
                        href="{{ route('templates.customize', $template->id) }}"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition text-center">
                        Customize
                    </a>
                </div>
            </div>
        @endforeach
    </div>

</div>

<script>
    function workspace() {
        return {
            activeCategory: 'All',
            search: '',
            
            matches(type, desc) {
                const searchLower = this.search.toLowerCase();
                const matchesSearch = type.toLowerCase().includes(searchLower) || desc.toLowerCase().includes(searchLower);
                if (this.activeCategory === 'All') return matchesSearch;
                return type.toLowerCase().includes(this.activeCategory.toLowerCase()) && matchesSearch;
            }
        }
    }
</script>
@endsection

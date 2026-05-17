@extends('layouts.app')

@section('title', 'Customize Template')

@section('content')
<div class="max-w-7xl mx-auto space-y-8" x-data="templateBuilder()">
    
    <!-- Title & Description Header -->
    <div class="flex items-center justify-between border-b border-slate-200 pb-6">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Customize Template: {{ $template->type }}</h2>
            <p class="text-sm text-slate-500 mt-1">Refine options, update business details, change currencies, add custom items, and preview live before saving.</p>
        </div>
        <a href="{{ route('home') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
            Back to Studio
        </a>
    </div>

    <!-- Main Creation Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Interactive Layout Config Panel (Left) -->
        <div class="lg:col-span-7 space-y-8">
            <form @submit.prevent="submitWithPayment($event)" action="{{ route('templates.store_custom') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <!-- SECTION 1: STYLE & LOGO SPECIFICATIONS -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 md:p-8 space-y-6 shadow-sm">
                    <div class="border-b border-slate-100 pb-4">
                        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                            <span class="w-1.5 h-3 bg-blue-600 rounded-full"></span>
                            1. Layout, Logo & Styling
                        </h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name Input -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Invoice Reference Title</label>
                            <input 
                                type="text" 
                                name="name" 
                                x-model="name"
                                placeholder="e.g. Qwabstech Creative Consulting Invoice" 
                                required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition">
                        </div>

                        <!-- Currency Preset Dropdown -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Currency Symbol</label>
                            <select 
                                name="currency" 
                                x-model="currency"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition bg-white font-bold text-slate-700">
                                <option value="GH₵">GH₵ (Ghana Cedi)</option>
                                <option value="$">$ (US Dollar)</option>
                                <option value="€">€ (Euro)</option>
                                <option value="£">£ (British Pound)</option>
                                <option value="₦">₦ (Nigerian Naira)</option>
                                <option value="¥">¥ (Japanese Yen)</option>
                            </select>
                        </div>

                        <!-- Font Selection -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Typography Preset</label>
                            <select 
                                name="font" 
                                x-model="font"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition bg-white">
                                <option value="Outfit, sans-serif">Outfit Sans (Modern Premium)</option>
                                <option value="'Playfair Display', serif">Playfair Serif (Classic Elegant)</option>
                                <option value="'Fira Code', monospace">Fira Mono (Tech / Creative)</option>
                                <option value="'Inter', sans-serif">Inter Clean (Neutral Corporate)</option>
                            </select>
                        </div>

                        <!-- Layout style selection -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Structure Base Style</label>
                            <select 
                                name="layout" 
                                x-model="layout"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition bg-white">
                                <option value="Standard Invoice">Standard Invoice</option>
                                <option value="Pro Forma Invoice">Pro Forma Invoice</option>
                                <option value="Commercial Invoice">Commercial Invoice</option>
                                <option value="Recurring Invoice">Recurring Invoice</option>
                                <option value="Credit Memo">Credit Memo</option>
                                <option value="Past-Due Invoice">Past-Due Invoice</option>
                            </select>
                        </div>
                    </div>

                    <!-- Logo Upload Fields -->
                    <div class="space-y-2 border-t border-slate-100 pt-4">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Brand Logo Upload</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- File Upload -->
                            <div class="relative flex items-center justify-center border-2 border-dashed border-slate-200 hover:border-blue-400 rounded-xl p-4 bg-slate-50 transition cursor-pointer">
                                <input 
                                    type="file" 
                                    name="logo_file" 
                                    accept="image/*"
                                    @change="onLogoChange"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <div class="text-center space-y-1">
                                    <svg class="mx-auto h-8 w-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="block text-xs font-bold text-slate-600">Choose Image File</span>
                                    <span class="block text-[10px] text-slate-400">PNG, JPG or SVG up to 2MB</span>
                                </div>
                            </div>
                            <!-- Logo URL -->
                            <div class="space-y-2 flex flex-col justify-center">
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Or Paste Image URL</label>
                                <input 
                                    type="url" 
                                    name="logo_url" 
                                    x-model="logo_url"
                                    placeholder="https://example.com/logo.png" 
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-xs transition">
                                </div>
                        </div>
                    </div>

                    <!-- Color Accent picker -->
                    <div class="space-y-3 border-t border-slate-100 pt-4">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Primary Color Highlight</label>
                        <div class="flex flex-wrap items-center gap-3">
                            <template x-for="c in colors">
                                <button 
                                    type="button"
                                    @click="color = c.hex"
                                    :style="{ backgroundColor: c.hex }"
                                    :class="color === c.hex ? 'ring-4 ring-offset-2 ring-slate-800 scale-105' : 'hover:scale-105'"
                                    class="w-10 h-10 rounded-full border border-slate-200 transition duration-150 relative">
                                    <span x-show="color === c.hex" class="absolute inset-0 flex items-center justify-center text-white text-xs font-extrabold">&checkmark;</span>
                                </button>
                            </template>
                            <input type="hidden" name="color" :value="color">
                            <div class="flex items-center gap-2 ml-2">
                                <input type="color" @input="color = $event.target.value" :value="color" class="w-10 h-10 rounded-xl border border-slate-200 cursor-pointer">
                                <span class="text-xs font-mono text-slate-500" x-text="color"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: BUSINESS SENDER -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 md:p-8 space-y-6 shadow-sm">
                    <div class="border-b border-slate-100 pb-4">
                        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                            <span class="w-1.5 h-3 bg-blue-600 rounded-full"></span>
                            2. Business Sender Information
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Business Name -->
                        <div class="space-y-2 col-span-1 md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Your Business Name</label>
                            <input 
                                type="text" 
                                name="business_name" 
                                x-model="business_name"
                                placeholder="e.g. Acme Services Ltd" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition">
                        </div>

                        <!-- Business Address -->
                        <div class="space-y-2 col-span-1 md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Business Address</label>
                            <textarea 
                                name="business_address" 
                                x-model="business_address"
                                rows="2"
                                placeholder="e.g. Boundary Road, East Legon, Accra" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition"></textarea>
                        </div>

                        <!-- Optional Billing Contact Toggle Switch -->
                        <div class="col-span-1 md:col-span-2 flex items-center justify-between p-3.5 bg-slate-50 rounded-2xl border border-slate-100 select-none">
                            <div>
                                <span class="block text-xs font-bold text-slate-700">Include Sender Contact Details</span>
                                <span class="block text-[10px] text-slate-400">Add email and phone info to the header</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" x-model="showBillingContact" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>

                        <!-- Slide-down Sender Contact Inputs -->
                        <template x-if="showBillingContact">
                            <div class="col-span-1 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6 pt-2 border-t border-slate-100/50">
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Sender Email</label>
                                    <input 
                                        type="email" 
                                        name="billing_contact_email" 
                                        x-model="billing_contact_email"
                                        placeholder="e.g. accounts@acme.com" 
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Sender Phone</label>
                                    <input 
                                        type="text" 
                                        name="billing_contact_phone" 
                                        x-model="billing_contact_phone"
                                        placeholder="e.g. +233 24 000 0000" 
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition">
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- SECTION 3: CLIENT DETAILS WITH TOGGLE -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 md:p-8 space-y-6 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                            <span class="w-1.5 h-3 bg-blue-600 rounded-full"></span>
                            3. Client / Recipient Details
                        </h3>
                        <label class="relative inline-flex items-center cursor-pointer select-none">
                            <input type="checkbox" x-model="showClient" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div x-show="showClient" x-collapse class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Client Name -->
                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Client Name</label>
                                <input 
                                    type="text" 
                                    name="client_name" 
                                    x-model="client_name"
                                    placeholder="e.g. Dr. Abigail Kwarteng" 
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition">
                            </div>

                            <!-- Client Email -->
                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Client Email</label>
                                <input 
                                    type="email" 
                                    name="client_email" 
                                    x-model="client_email"
                                    placeholder="e.g. client@example.com" 
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition">
                            </div>

                            <!-- Client Address -->
                            <div class="space-y-2 col-span-1 md:col-span-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Client Billing Address</label>
                                <textarea 
                                    name="client_address" 
                                    x-model="client_address"
                                    rows="2"
                                    placeholder="e.g. East Legon, Accra, Ghana" 
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition"></textarea>
                            </div>
                        </div>

                        <!-- Optional Shipping Address Toggle Switch -->
                        <div class="flex items-center justify-between p-3.5 bg-slate-50 rounded-2xl border border-slate-100 select-none">
                            <div>
                                <span class="block text-xs font-bold text-slate-700">Add Shipping / Representative Info</span>
                                <span class="block text-[10px] text-slate-400">Add delivery address details</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" x-model="showShipping" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>

                        <!-- Slide-down Shipping details -->
                        <template x-if="showShipping">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100/50">
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Attention To (Representative)</label>
                                    <input 
                                        type="text" 
                                        name="attention_to" 
                                        x-model="attention_to"
                                        placeholder="e.g. Head of Procurement" 
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Shipping Address</label>
                                    <input 
                                        type="text" 
                                        name="shipping_address" 
                                        x-model="shipping_address"
                                        placeholder="e.g. Cargo Terminal Alpha, Accra" 
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition">
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- SECTION 4: METADATA & FINANCIALS -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 md:p-8 space-y-6 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                            <span class="w-1.5 h-3 bg-blue-600 rounded-full"></span>
                            4. PO Reference & Project
                        </h3>
                        <label class="relative inline-flex items-center cursor-pointer select-none">
                            <input type="checkbox" x-model="showPOProject" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div x-show="showPOProject" x-collapse class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- PO Number -->
                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Purchase Order (PO) Number</label>
                                <input 
                                    type="text" 
                                    name="po_number" 
                                    x-model="po_number"
                                    placeholder="e.g. PO-9090" 
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition">
                            </div>

                            <!-- Project Name -->
                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Project / Campaign</label>
                                <input 
                                    type="text" 
                                    name="project_name" 
                                    x-model="project_name"
                                    placeholder="e.g. Brand Refresh Campaign" 
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECTION 5: DYNAMIC ITEMIZED ENTRIES -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 md:p-8 space-y-6 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                            <span class="w-1.5 h-3 bg-blue-600 rounded-full"></span>
                            5. Dynamic Itemized Entries
                        </h3>
                        <button 
                            type="button" 
                            @click="addItem()" 
                            class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-600 text-xs font-bold rounded-xl transition flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Add Item Row</span>
                        </button>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-100/80 relative group">
                                <!-- Index Counter -->
                                <div class="text-[10px] font-black text-slate-300 w-4 text-center" x-text="index + 1"></div>

                                <!-- Item Description -->
                                <div class="flex-1 space-y-1">
                                    <label class="block text-[9px] font-bold uppercase tracking-wider text-slate-400">Description</label>
                                    <input 
                                        type="text" 
                                        :name="'items['+index+'][description]'" 
                                        x-model="item.description" 
                                        placeholder="Consulting Services, Suite Configuration..." 
                                        required 
                                        class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-xs transition bg-white">
                                </div>

                                <!-- Item Amount -->
                                <div class="w-32 space-y-1">
                                    <label class="block text-[9px] font-bold uppercase tracking-wider text-slate-400">Amount (<span x-text="currency"></span>)</label>
                                    <input 
                                        type="number" 
                                        :name="'items['+index+'][amount]'" 
                                        x-model.number="item.amount" 
                                        step="0.01" 
                                        placeholder="0.00" 
                                        required 
                                        class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-xs transition bg-white font-bold text-slate-700">
                                </div>

                                <!-- Remove button -->
                                <div class="pt-4">
                                    <button 
                                        type="button" 
                                        @click="removeItem(index)" 
                                        :disabled="items.length <= 1"
                                        class="p-2 text-slate-400 hover:text-red-500 disabled:opacity-30 disabled:cursor-not-allowed transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- SECTION 6: TAX & DEDUCTIONS -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 md:p-8 space-y-6 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                            <span class="w-1.5 h-3 bg-blue-600 rounded-full"></span>
                            6. Tax & Deductions Preset
                        </h3>
                        <label class="relative inline-flex items-center cursor-pointer select-none">
                            <input type="checkbox" x-model="showTaxDiscount" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div x-show="showTaxDiscount" x-collapse class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Tax Rate -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Tax Rate (%)</label>
                            <input 
                                type="number" 
                                name="tax_rate" 
                                x-model="tax_rate"
                                step="0.01"
                                placeholder="e.g. 10.00" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition">
                        </div>

                        <!-- Discount percentage -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Discount Percentage (%)</label>
                            <input 
                                type="number" 
                                name="discount_percentage" 
                                x-model="discount_percentage"
                                step="0.01"
                                placeholder="e.g. 5.00" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition">
                        </div>
                    </div>
                </div>

                <!-- SECTION 7: NOTES & TERMS -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 md:p-8 space-y-6 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                            <span class="w-1.5 h-3 bg-blue-600 rounded-full"></span>
                            7. Terms & Invoice Footnotes
                        </h3>
                        <label class="relative inline-flex items-center cursor-pointer select-none">
                            <input type="checkbox" x-model="showNotesTerms" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div x-show="showNotesTerms" x-collapse class="space-y-6">
                        <!-- Terms and conditions -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Terms & Conditions</label>
                            <textarea 
                                name="terms_and_conditions" 
                                x-model="terms_and_conditions"
                                rows="2"
                                placeholder="Payment is strictly due within 30 days of issue date." 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition"></textarea>
                        </div>

                        <!-- Invoice notes -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Invoice Notes</label>
                            <textarea 
                                name="notes" 
                                x-model="notes"
                                rows="2"
                                placeholder="Thank you for your continued partnership with Acme!" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition"></textarea>
                        </div>
                    </div>
                </div>

                <!-- SECTION 8: SLOT CHECKLIST -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 md:p-8 space-y-6 shadow-sm">
                    <div class="border-b border-slate-100 pb-4">
                        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                            <span class="w-1.5 h-3 bg-blue-600 rounded-full"></span>
                            8. Hardcoded Visual Slot Components
                        </h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Checkbox 1: Logo -->
                        <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-100 hover:border-blue-200 transition cursor-pointer select-none">
                            <input type="checkbox" name="elements[]" value="logo" x-model="elements" class="mt-1 w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                            <div>
                                <span class="block text-xs font-bold text-slate-700">Company Logo Space</span>
                                <span class="block text-[10px] text-slate-400">Allocates slot for your high-res branding mark</span>
                            </div>
                        </label>
                        <!-- Checkbox 2: Header Text -->
                        <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-100 hover:border-blue-200 transition cursor-pointer select-none">
                            <input type="checkbox" name="elements[]" value="header_text" x-model="elements" class="mt-1 w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                            <div>
                                <span class="block text-xs font-bold text-slate-700">Unique Title Header</span>
                                <span class="block text-[10px] text-slate-400">Adds bold Invoice title branding at the top</span>
                            </div>
                        </label>
                        <!-- Checkbox 3: Invoice ID -->
                        <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-100 hover:border-blue-200 transition cursor-pointer select-none">
                            <input type="checkbox" name="elements[]" value="unique_id" x-model="elements" class="mt-1 w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                            <div>
                                <span class="block text-xs font-bold text-slate-700">Invoice Reference Number</span>
                                <span class="block text-[10px] text-slate-400">Generate unique sequence identifiers</span>
                            </div>
                        </label>
                        <!-- Checkbox 4: Dates -->
                        <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-100 hover:border-blue-200 transition cursor-pointer select-none">
                            <input type="checkbox" name="elements[]" value="dates" x-model="elements" class="mt-1 w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                            <div>
                                <span class="block text-xs font-bold text-slate-700">Issue / Due Dates</span>
                                <span class="block text-[10px] text-slate-400">Adds dynamic payment deadlines</span>
                            </div>
                        </label>
                        <!-- Checkbox 5: Business Address -->
                        <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-100 hover:border-blue-200 transition cursor-pointer select-none">
                            <input type="checkbox" name="elements[]" value="business_details" x-model="elements" class="mt-1 w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                            <div>
                                <span class="block text-xs font-bold text-slate-700">Business Details</span>
                                <span class="block text-[10px] text-slate-400">Hardcodes your own sender address block</span>
                            </div>
                        </label>
                        <!-- Checkbox 6: Client details -->
                        <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-100 hover:border-blue-200 transition cursor-pointer select-none">
                            <input type="checkbox" name="elements[]" value="client_details" x-model="elements" class="mt-1 w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                            <div>
                                <span class="block text-xs font-bold text-slate-700">Client Details Block</span>
                                <span class="block text-[10px] text-slate-400">Adds recipient customer details</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Submit Action -->
                <div class="pt-6">
                    <button 
                        type="submit" 
                        class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl shadow-lg shadow-blue-600/15 transition flex items-center justify-center gap-2 text-sm uppercase tracking-wider">
                        <span>Compile & Save Customized Invoice</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Real-Time visual canvas mockup preview (Right Column) -->
        <div class="lg:col-span-5 flex flex-col gap-4 lg:sticky lg:top-8">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">Real-Time Canvas Mockup</h3>
            
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-md min-h-[500px] flex flex-col justify-between" :style="{ fontFamily: font }">
                <!-- Inner Page Simulator -->
                <div>
                    <!-- Red Warning for Past Due layout style -->
                    <div x-show="layout === 'Past-Due Invoice'" class="bg-red-50 text-red-700 p-3 rounded-lg border border-red-200 text-[10px] font-bold text-center mb-6">
                        URGENT: THIS INVOICE IS PAST DUE. LATE FEES APPLY.
                    </div>

                    <!-- Header -->
                    <div class="flex justify-between items-start pb-4 border-b border-slate-100 mb-6">
                        <div>
                            <!-- Company Logo Space -->
                            <div x-show="elements.includes('logo')" class="mb-4">
                                <template x-if="logo_file_preview || logo_url">
                                    <img :src="logo_file_preview || logo_url" alt="Logo" class="max-h-12 rounded border border-slate-100 object-contain">
                                </template>
                                <template x-if="!logo_file_preview && !logo_url">
                                    <div class="w-12 h-6 bg-slate-100 rounded border border-slate-200 flex items-center justify-center text-[7px] text-slate-400 font-bold select-none">
                                        LOGO
                                    </div>
                                </template>
                            </div>
                            
                            <div x-show="elements.includes('business_details')">
                                <h4 class="text-xs font-extrabold text-slate-800" x-text="business_name || 'Acme Services Ltd'"></h4>
                                <span class="text-[9px] text-slate-400 block" x-text="business_address || 'Boundary Road, East Legon'"></span>
                                <template x-if="showBillingContact && (billing_contact_email || billing_contact_phone)">
                                    <div class="mt-1 text-[8px] text-slate-400 space-y-0.5">
                                        <div x-show="billing_contact_email">Email: <span x-text="billing_contact_email"></span></div>
                                        <div x-show="billing_contact_phone">Phone: <span x-text="billing_contact_phone"></span></div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <div class="text-right">
                            <h2 x-show="elements.includes('header_text')" class="text-sm font-black uppercase" :style="{ color: color }" x-text="name || 'INVOICE'"></h2>
                            <span x-show="elements.includes('unique_id')" class="block text-[8px] font-bold mt-1" :style="{ color: color }">#INV-2026-XYZ</span>
                        </div>
                    </div>

                    <!-- Details Row -->
                    <div class="flex justify-between mb-6 text-[10px]">
                        <div>
                            <div x-show="elements.includes('client_details') && showClient">
                                <span class="block text-[8px] uppercase tracking-wider text-slate-400 font-bold mb-1">Bill To</span>
                                <span class="block font-bold text-slate-700" x-text="client_name || 'Dr. Abigail Kwarteng'"></span>
                                <span class="block text-slate-400" x-text="client_address || 'East Legon, Accra'"></span>
                                <span class="block text-slate-400" x-text="client_email"></span>
                                
                                <template x-if="showShipping && (shipping_address || attention_to)">
                                    <div class="mt-2 pt-2 border-t border-slate-100">
                                        <span class="block text-[8px] uppercase tracking-wider text-slate-400 font-bold mb-0.5">Ship To / Attn</span>
                                        <span class="block text-[9px] text-slate-600" x-text="attention_to"></span>
                                        <span class="block text-[9px] text-slate-500" x-text="shipping_address"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <div class="text-right">
                            <div x-show="elements.includes('dates')">
                                <div class="mb-0.5"><span class="text-[8px] text-slate-400">Issue Date:</span> <strong class="text-slate-600">2026-05-16</strong></div>
                                <div class="mb-0.5"><span class="text-[8px] text-slate-400">Due Date:</span> <strong class="text-slate-600">2026-06-16</strong></div>
                            </div>
                            <template x-if="showPOProject && (po_number || project_name)">
                                <div class="mt-2 text-[8px] text-slate-500">
                                    <div x-show="po_number">PO Ref: <span class="font-bold text-slate-700" x-text="po_number"></span></div>
                                    <div x-show="project_name">Project: <span class="font-bold text-slate-700" x-text="project_name"></span></div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="space-y-2 mb-6">
                        <div class="flex justify-between border-b pb-1 text-[8px] font-extrabold text-slate-400 uppercase">
                            <span>Item</span>
                            <span class="text-right">Total</span>
                        </div>
                        <div class="space-y-1.5">
                            <template x-for="(item, idx) in items" :key="idx">
                                <div class="flex justify-between text-[9px] font-semibold text-slate-700">
                                    <span x-text="item.description || 'New Service Item'"></span>
                                    <span class="text-right" x-text="currency + (parseFloat(item.amount) || 0).toFixed(2)"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Total Calculation Mock -->
                    <div class="flex justify-end text-[10px] font-bold">
                        <div class="w-36 space-y-1">
                            <div class="flex justify-between text-slate-400">
                                <span>Subtotal:</span> 
                                <span><span x-text="currency"></span><span x-text="getSubtotal().toFixed(2)"></span></span>
                            </div>
                            <template x-if="showTaxDiscount">
                                <div class="space-y-1">
                                    <div x-show="getVAT() > 0" class="flex justify-between text-slate-500">
                                        <span>VAT (<span x-text="tax_rate || 0"></span>%):</span>
                                        <span><span x-text="currency"></span><span x-text="getVAT().toFixed(2)"></span></span>
                                    </div>
                                    <div x-show="getDiscount() > 0" class="flex justify-between text-slate-500">
                                        <span>Discount (<span x-text="discount_percentage || 0"></span>%):</span>
                                        <span>-<span x-text="currency"></span><span x-text="getDiscount().toFixed(2)"></span></span>
                                    </div>
                                </div>
                            </template>
                            <div class="flex justify-between border-t pt-1.5 font-extrabold text-xs">
                                <span>Grand Total:</span>
                                <span :style="{ color: color }">
                                    <span x-text="currency"></span><span x-text="getGrandTotal().toFixed(2)"></span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Notes -->
                <div x-show="showNotesTerms" class="border-t border-slate-100 pt-4 mt-6 text-[8px] text-slate-400 leading-relaxed">
                    <p x-show="terms_and_conditions"><strong>Terms:</strong> <span x-text="terms_and_conditions"></span></p>
                    <p x-show="notes" class="mt-0.5"><strong>Notes:</strong> <span x-text="notes"></span></p>
                </div>
            </div>
        </div>

    </div>

    <!-- Alert / Checkout Popup Modal (7 GHS MoMo Authorization Prompt) -->
    <div 
        x-show="checkoutOpen"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        style="display: none;">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="if (!loading) checkoutOpen = false"></div>
        
        <div class="relative bg-white w-full max-w-md p-8 rounded-3xl shadow-2xl border border-slate-100 text-slate-800 space-y-6">
            <div class="text-center space-y-2">
                <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto text-blue-600 mb-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <h3 class="text-lg font-bold">Initiate Export Payment</h3>
                <p class="text-xs text-slate-500">Pay GHS 7.00 to compile and lock in your designs, and enable site-wide PDF export permissions.</p>
            </div>

            <!-- MoMo input form -->
            <div class="space-y-4">
                <div>
                    <label class="block text-[10px] font-extrabold text-slate-500 uppercase mb-2">Mobile Number (Ghana)</label>
                    <input type="text" x-model="momo.phone" placeholder="024 123 4567" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-[10px] font-extrabold text-slate-500 uppercase mb-2">Network Provider</label>
                    <select x-model="momo.provider" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm font-semibold">
                        <option value="mtn">MTN Mobile Money</option>
                        <option value="vod">Vodafone Cash</option>
                        <option value="tgo">AirtelTigo Money</option>
                    </select>
                </div>

                <!-- Live Loader / Interactive Success Animation -->
                <div x-show="loading" class="flex flex-col items-center justify-center py-4 space-y-2 border-t border-slate-100 pt-4">
                    <div class="w-8 h-8 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
                    <span class="text-xs text-slate-500 font-bold text-center" x-text="loadingMessage"></span>
                </div>

                <div x-show="paymentSuccess" class="p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-3 text-emerald-700 text-xs font-semibold">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Payment completed! Activating your custom invoice design...</span>
                </div>

                <div class="pt-4 flex gap-3" x-show="!loading && !paymentSuccess">
                    <button type="button" @click="checkoutOpen = false" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition text-sm text-center">Cancel</button>
                    <button type="button" @click="processPayment()" class="flex-1 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition text-sm text-center">
                        Confirm & Pay 7 GHS
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    function templateBuilder() {
        return {
            name: '{{ $template->type }} Customization',
            business_name: 'Acme Services Ltd',
            business_address: 'Boundary Road, East Legon',
            billing_contact_email: '',
            billing_contact_phone: '',
            client_name: 'Dr. Abigail Kwarteng',
            client_address: 'East Legon, Accra',
            client_email: 'client@example.com',
            attention_to: '',
            shipping_address: '',
            po_number: '',
            project_name: '',
            tax_rate: '10',
            discount_percentage: '0',
            notes: 'Thank you for your business!',
            terms_and_conditions: 'Net 30 days',
            font: 'Outfit, sans-serif',
            layout: '{{ str_contains($template->type, "Pro Forma") ? "Pro Forma Invoice" : (str_contains($template->type, "Past-Due") ? "Past-Due Invoice" : (str_contains($template->type, "Recurring") ? "Recurring Invoice" : (str_contains($template->type, "Commercial") ? "Commercial Invoice" : "Standard Invoice"))) }}',
            color: '#2563eb',
            currency: 'GH₵',
            elements: ['logo', 'header_text', 'unique_id', 'dates', 'business_details', 'client_details'],
            
            // Dynamic itemized rows
            items: [
                { description: 'Creative Consulting Services', amount: 1000 },
                { description: 'Branding Layout Suite Customization', amount: 250 }
            ],

            // Payment integration variables
            checkoutOpen: false,
            loading: false,
            paymentSuccess: false,
            loadingMessage: '',
            checkoutFormData: null,
            momo: {
                phone: '',
                provider: 'mtn'
            },

            submitWithPayment(event) {
                if (!event.target.checkValidity()) {
                    event.target.reportValidity();
                    return;
                }
                this.checkoutFormData = new FormData(event.target);
                this.checkoutOpen = true;
            },

            async processPayment() {
                if (!this.momo.phone) {
                    alert('Please enter your Mobile Money phone number.');
                    return;
                }
                
                try {
                    this.loading = true;
                    this.loadingMessage = 'Initiating customization invoice creation...';

                    // 1. Submit layout details to pre-save
                    const res = await fetch('{{ route("templates.store_custom") }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: this.checkoutFormData
                    });

                    if (!res.ok) {
                        throw new Error('Failed to create layout draft.');
                    }

                    const data = await res.json();
                    const invoiceId = data.invoice_id;

                    this.loadingMessage = 'Sending 7 GHS Mobile Money authorization prompt...';

                    // 2. Initiate export pay GHS 7
                    const payRes = await fetch(`/pay/export/${invoiceId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            phone: this.momo.phone,
                            provider: this.momo.provider
                        })
                    });

                    if (!payRes.ok) {
                        throw new Error('Failed to charge Mobile Money.');
                    }

                    const payData = await payRes.json();
                    const reference = payData.reference;

                    this.loadingMessage = 'Awaiting payment authorization on your phone...';

                    // 3. Poll payment verification
                    const verifyInterval = setInterval(async () => {
                        try {
                            const verifyRes = await fetch(`/payment/verify/${reference}?invoice_id=${invoiceId}`);
                            const verifyData = await verifyRes.json();
                            
                            if (verifyData.status === 'success') {
                                clearInterval(verifyInterval);
                                this.loading = false;
                                this.paymentSuccess = true;
                                setTimeout(() => {
                                    window.location.href = '/home?success=Your customized invoice layout has been compiled and activated successfully!';
                                }, 1500);
                            }
                        } catch (err) {
                            console.error('Verification check error', err);
                        }
                    }, 2000);

                } catch (err) {
                    this.loading = false;
                    alert(err.message || 'An error occurred during payment processing. Please try again.');
                }
            },
            
            addItem() {
                this.items.push({ description: '', amount: 0 });
            },
            removeItem(index) {
                if (this.items.length > 1) {
                    this.items.splice(index, 1);
                }
            },
            getSubtotal() {
                return this.items.reduce((sum, item) => sum + (parseFloat(item.amount) || 0), 0);
            },
            getVAT() {
                return (this.getSubtotal() * (parseFloat(this.tax_rate) || 0)) / 100;
            },
            getDiscount() {
                return (this.getSubtotal() * (parseFloat(this.discount_percentage) || 0)) / 100;
            },
            getGrandTotal() {
                return this.getSubtotal() + this.getVAT() - this.getDiscount();
            },

            // Logo specific variables
            logo_file_preview: '',
            logo_url: '',
            onLogoChange(event) {
                const file = event.target.files[0];
                if (file) {
                    this.logo_file_preview = URL.createObjectURL(file);
                }
            },

            // Visibility Toggles
            showClient: true,
            showShipping: false,
            showBillingContact: false,
            showPOProject: false,
            showTaxDiscount: true,
            showNotesTerms: true,

            colors: [
                { name: 'Brilliant Blue', hex: '#2563eb' },
                { name: 'Emerald Forest', hex: '#10b981' },
                { name: 'Crimson Bold', hex: '#ef4444' },
                { name: 'Elegant Violet', hex: '#6366f1' },
                { name: 'Teal Minimal', hex: '#14b8a6' },
                { name: 'Warm Amber', hex: '#f59e0b' }
            ]
        }
    }
</script>
@endsection

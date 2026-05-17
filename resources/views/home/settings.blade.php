@extends('layouts.app')

@section('title', 'Appearance Settings')
@section('header_title', 'App Appearance')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white p-8 rounded-3xl card-shadow border border-slate-100">
        <h3 class="text-lg font-bold text-slate-800 mb-6">Default Appearance Settings</h3>
        <p class="text-sm text-slate-500 mb-8">These settings will apply to all invoices you generate by default.</p>

        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-600 mb-3">Primary Brand Color</label>
                <div class="flex items-center space-x-4">
                    <input type="color" name="primary_color" value="#2563eb" class="w-16 h-16 p-1 rounded-xl cursor-pointer">
                    <input type="text" value="#2563eb" class="flex-1 px-4 py-3 rounded-xl border border-slate-200 uppercase font-mono">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-600 mb-3">Main Font Family</label>
                <select name="font_family" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Inter, sans-serif">Inter (Modern Sans)</option>
                    <option value="Playfair Display, serif">Playfair (Classic Serif)</option>
                    <option value="Fira Code, monospace">Fira Code (Technical)</option>
                    <option value="Georgia, serif">Georgia (Traditional)</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-600 mb-3">Company Logo</label>
                <div class="p-8 border-2 border-dashed border-slate-200 rounded-2xl text-center">
                    <input type="file" name="logo" class="w-full text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full py-4 bg-blue-600 text-white rounded-xl font-bold shadow-lg shadow-blue-600/20">
                    Save Appearance Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

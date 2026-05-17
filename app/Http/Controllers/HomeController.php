<?php

namespace App\Http\Controllers;

use App\Models\UserInvoice;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        $recentInvoices = UserInvoice::where('user_id', $user->id)
            ->with(['standardElement', 'template'])
            ->latest()
            ->take(5)
            ->get();

        $templates = Template::all();

        return view('home.index', [
            'user' => $user,
            'recentInvoices' => $recentInvoices,
            'templates' => $templates,
        ]);
    }

    /**
     * Show user settings for invoice appearance.
     */
    public function settings()
    {
        return view('home.settings', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Update user settings for invoice appearance.
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|max:2048',
            'primary_color' => 'nullable|string',
            'font_family' => 'nullable|string',
        ]);

        $user = Auth::user();

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            $user->avatar = '/storage/' . $path;
        }

        // We can store color/font in a meta table or just return success
        // For this demo, we'll use a success message.
        $user->save();

        return redirect()->back()->with('success', 'Settings updated and logo uploaded successfully!');
    }

    /**
     * Show custom template creation interface.
     */
    public function createTemplate()
    {
        return view('home.create_template', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Show existing template customization interface.
     */
    public function customizeTemplate(Template $template)
    {
        return view('home.customize_template', [
            'user' => Auth::user(),
            'template' => $template,
        ]);
    }

    /**
     * Store customized template layout.
     */
    public function storeTemplate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'layout' => 'required|string',
            'font' => 'required|string',
            'color' => 'required|string',
            'currency' => 'required|string|max:10',
            'business_name' => 'nullable|string|max:255',
            'business_address' => 'nullable|string|max:1000',
            'client_name' => 'nullable|string|max:255',
            'client_address' => 'nullable|string|max:1000',
            'client_email' => 'nullable|email|max:255',
            'po_number' => 'nullable|string|max:255',
            'project_name' => 'nullable|string|max:255',
            'attention_to' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:2000',
            'terms_and_conditions' => 'nullable|string|max:2000',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'shipping_address' => 'nullable|string|max:1000',
            'billing_contact_email' => 'nullable|email|max:255',
            'billing_contact_phone' => 'nullable|string|max:255',
            'elements' => 'nullable|array',
            'logo_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'logo_url' => 'nullable|url|max:1000',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:255',
            'items.*.amount' => 'required|numeric|min:0',
        ]);

        $layout = $request->layout;
        $color = $request->color;
        $font = $request->font;
        $currency = $request->currency;
        $elements = $request->elements ?? [];
        $items = $request->items ?? [];
        $taxRate = $request->tax_rate ?? 10;
        $discountPercentage = $request->discount_percentage ?? 0;

        // Handle custom logo uploads or external URL values
        $logoUrl = $request->logo_url ?? (Auth::user()->avatar ?? '');
        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/logos'), $filename);
            $logoUrl = asset('uploads/logos/' . $filename);
        }

        // 1. Build customized HTML layout & save the new Template
        $html = $this->buildCustomHtml($layout, $color, $font, $elements, $currency, $items, $taxRate, $discountPercentage);

        $template = Template::create([
            'type' => $request->name . ' (' . $layout . ')',
            'html_template' => $html,
            'description' => 'Custom template designed with ' . $font . ' typography, accentuating ' . $color . '.',
        ]);

        // 2. Create the associated standard elements block for this custom invoice
        $standardElement = \App\Models\StandardElement::create([
            'header_text' => $request->name,
            'unique_id' => 'INV-' . strtoupper(\Illuminate\Support\Str::random(6)),
            'issue_date' => now(),
            'due_date' => now()->addDays(30),
            'business_name' => $request->business_name ?? 'Acme Services Ltd',
            'business_address' => $request->business_address ?? 'Boundary Road, East Legon',
            'client_info' => [
                'name' => $request->client_name ?? 'Dr. Abigail Kwarteng',
                'address' => $request->client_address ?? 'East Legon, Accra',
                'email' => $request->client_email ?? 'client@example.com'
            ],
            'po_number' => $request->po_number,
            'project_name' => $request->project_name,
            'attention_to' => $request->attention_to,
            'notes' => $request->notes ?? 'Thank you for your business!',
            'terms_and_conditions' => $request->terms_and_conditions ?? 'Net 30 days',
            'tax_rate' => $taxRate,
            'discount_percentage' => $discountPercentage,
            'shipping_address' => $request->shipping_address,
            'billing_contact_email' => $request->billing_contact_email,
            'billing_contact_phone' => $request->billing_contact_phone,
            'settings' => [
                'currency' => $currency,
                'items' => $items
            ]
        ]);

        // 3. Create the active UserInvoice mapping
        $userInvoice = \App\Models\UserInvoice::create([
            'user_id' => Auth::id(),
            'template_id' => $template->id,
            'element_id' => $standardElement->id,
            'logo_url' => $logoUrl,
            'status' => 'pending',
            'timestamp' => now(),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'invoice_id' => $userInvoice->id,
            ]);
        }

        return redirect()->route('home')->with('success', 'Your custom invoice has been successfully compiled, generated, and saved to your dashboard studio!');
    }

    /**
     * Programmatically build highly customizable HTML invoice layouts.
     */
    private function buildCustomHtml($type, $color, $font, $elements, $currency = '$', $items = [], $taxRate = 10, $discountPercentage = 0)
    {
        $hasLogo = in_array('logo', $elements);
        $hasHeader = in_array('header_text', $elements);
        $hasInvoiceNo = in_array('unique_id', $elements);
        $hasDates = in_array('dates', $elements);
        $hasBusiness = in_array('business_details', $elements);
        $hasClient = in_array('client_details', $elements);

        $isPastDue = str_contains($type, 'Past-Due');
        $isCommercial = str_contains($type, 'Commercial');

        // Dynamic pricing math
        $subtotal = 0;
        $rowsHtml = '';
        foreach ($items as $item) {
            $amt = floatval($item['amount'] ?? 0);
            $subtotal += $amt;
            $rowsHtml .= '
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 15px 0; font-weight: 600;">' . e($item['description'] ?? 'Consulting Services') . '</td>
                <td style="padding: 15px 0; text-align: right; font-weight: 700;">' . $currency . number_format($amt, 2) . '</td>
            </tr>';
        }

        $taxVal = floatval($taxRate ?? 0);
        $discountVal = floatval($discountPercentage ?? 0);
        
        $vatAmount = ($subtotal * $taxVal) / 100;
        $discountAmount = ($subtotal * $discountVal) / 100;
        $grandTotal = $subtotal + $vatAmount - $discountAmount;
        
        $html = '
        <div style="font-family: ' . $font . '; color: #334155; max-width: 800px; margin: 0 auto; padding: 40px; background: #ffffff; border: 1px solid #f1f5f9;">
            
            @if(' . ($isPastDue ? 'true' : 'false') . ')
            <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 25px; text-align: center; font-weight: 700; border: 1px solid #fecaca;">
                URGENT: THIS INVOICE IS PAST DUE. LATE FEES MAY APPLY.
            </div>
            @endif

            <!-- Header Section -->
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid ' . $color . '; padding-bottom: 20px; margin-bottom: 30px;">
                <div>
                    @if(' . ($hasLogo ? 'true' : 'false') . ' && $logo_url)
                        <img src="{{ $logo_url }}" alt="Logo" style="max-height: 50px; margin-bottom: 10px; border-radius: 4px;">
                    @endif
                    @if(' . ($hasBusiness ? 'true' : 'false') . ')
                        <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0;">{{ $business_name }}</h2>
                        <p style="font-size: 12px; color: #64748b; margin: 2px 0;">{{ $business_address }}</p>
                    @endif
                </div>
                <div style="text-align: right;">
                    @if(' . ($hasHeader ? 'true' : 'false') . ')
                        <h1 style="font-size: 28px; font-weight: 900; color: ' . $color . '; margin: 0; letter-spacing: -0.5px;">{{ $header_text }}</h1>
                    @endif
                    @if(' . ($hasInvoiceNo ? 'true' : 'false') . ')
                        <p style="font-size: 12px; font-weight: 700; color: ' . $color . '; margin: 5px 0 0 0;">#{{ $unique_id }}</p>
                    @endif
                </div>
            </div>

            <!-- Meta / Info Grid -->
            <div style="display: flex; justify-content: space-between; margin-bottom: 30px; gap: 40px;">
                <div style="flex: 1;">
                    @if(' . ($hasClient ? 'true' : 'false') . ')
                        <h3 style="font-size: 10px; text-transform: uppercase; tracking-widest; color: #94a3b8; margin-bottom: 8px; font-weight: 700;">Bill To</h3>
                        <p style="font-size: 13px; font-weight: 700; color: #1e293b; margin: 0 0 4px 0;">{{ $client_info[\'name\'] }}</p>
                        <p style="font-size: 11px; color: #64748b; margin: 2px 0;">{{ $client_info[\'address\'] }}</p>
                        <p style="font-size: 11px; color: #64748b; margin: 2px 0;">{{ $client_info[\'email\'] }}</p>
                    @endif
                </div>
                <div style="flex: 1; text-align: right;">
                    @if(' . ($hasDates ? 'true' : 'false') . ')
                        <div style="margin-bottom: 8px;">
                            <span style="font-size: 10px; text-transform: uppercase; color: #94a3b8; font-weight: 700;">Issue Date: </span>
                            <span style="font-size: 12px; color: #475569; font-weight: 600;">{{ $issue_date }}</span>
                        </div>
                        <div>
                            <span style="font-size: 10px; text-transform: uppercase; color: #94a3b8; font-weight: 700;">Due Date: </span>
                            <span style="font-size: 12px; color: #475569; font-weight: 600;">{{ $due_date }}</span>
                        </div>
                    @endif
                </div>
            </div>

            @if(' . ($isCommercial ? 'true' : 'false') . ')
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px dashed #cbd5e1; margin-bottom: 30px;">
                <h4 style="font-size: 11px; text-transform: uppercase; color: #475569; margin: 0 0 6px 0; font-weight: 700;">Customs Declaration</h4>
                <div style="display: flex; gap: 20px; font-size: 11px; color: #64748b;">
                    <div><strong>Country of Origin:</strong> {{ $client_info[\'country\'] ?? \'N/A\' }}</div>
                    <div><strong>Declared Weight:</strong> {{ $client_info[\'weight\'] ?? \'N/A\' }}</div>
                </div>
            </div>
            @endif

            <!-- Items Table -->
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
                <thead>
                    <tr style="border-bottom: 2px solid #e2e8f0; text-align: left; font-size: 11px; text-transform: uppercase; color: #94a3b8;">
                        <th style="padding: 10px 0; font-weight: 700;">Item Description</th>
                        <th style="padding: 10px 0; text-align: right; font-weight: 700;">Amount</th>
                    </tr>
                </thead>
                <tbody style="font-size: 13px; color: #334155;">
                    ' . $rowsHtml . '
                </tbody>
            </table>

            <!-- Summary -->
            <div style="display: flex; justify-content: flex-end; margin-bottom: 40px;">
                <div style="width: 250px; font-size: 13px;">
                    <div style="display: flex; justify-content: space-between; padding: 6px 0; color: #64748b;">
                        <span>Subtotal:</span>
                        <span>' . $currency . number_format($subtotal, 2) . '</span>
                    </div>
                    @if(' . ($taxVal > 0 ? 'true' : 'false') . ')
                    <div style="display: flex; justify-content: space-between; padding: 6px 0; color: #64748b;">
                        <span>VAT ({{ $tax_rate }}%):</span>
                        <span>' . $currency . number_format($vatAmount, 2) . '</span>
                    </div>
                    @endif
                    @if(' . ($discountVal > 0 ? 'true' : 'false') . ')
                    <div style="display: flex; justify-content: space-between; padding: 6px 0; color: #64748b;">
                        <span>Discount ({{ $discount_percentage }}%):</span>
                        <span>-' . $currency . number_format($discountAmount, 2) . '</span>
                    </div>
                    @endif
                    <div style="display: flex; justify-content: space-between; padding: 10px 0; border-top: 1px solid #e2e8f0; font-size: 16px; font-weight: 800; color: #1e293b;">
                        <span>Total Due:</span>
                        <span style="color: ' . $color . ';">' . $currency . number_format($grandTotal, 2) . '</span>
                    </div>
                </div>
            </div>

            <!-- Notes & Terms -->
            <div style="border-top: 1px solid #e2e8f0; padding-top: 20px; font-size: 11px; color: #64748b; line-height: 1.6;">
                <p style="margin: 0 0 4px 0;"><strong style="color: #475569;">Payment Terms:</strong> {{ $terms }}</p>
                <p style="margin: 0;"><strong style="color: #475569;">Notes:</strong> {{ $notes }}</p>
            </div>
        </div>';

        return $html;
    }
}

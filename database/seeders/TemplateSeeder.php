<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            'Standard Invoice' => 'The regular bill for a one-time purchase or completed project.',
            'Pro Forma Invoice' => 'A "quotation" or estimate sent before work starts.',
            'Commercial Invoice' => 'A specific type for international shipping with customs details.',
            'Recurring Invoice' => 'For subscriptions or retainer fees sent automatically.',
            'Credit Memo' => 'Issued to formally reduce a balance (returns/billing errors).',
            'Past-Due Invoice' => 'A reminder sent after the due date has passed with late fees.'
        ];

        $colors = ['#2563eb', '#10b981', '#ef4444', '#f59e0b', '#6366f1', '#14b8a6', '#f43f5e', '#06b6d4'];
        $fonts = ['Inter, sans-serif', 'Playfair Display, serif', 'Fira Code, monospace', 'Roboto, sans-serif', 'Georgia, serif'];

        $count = 0;

        foreach ($types as $type => $desc) {
            for ($i = 0; $i < 42; $i++) { // 6 types * 42 = 252 templates
                $color = $colors[array_rand($colors)];
                $font = $fonts[array_rand($fonts)];
                $layoutStyle = $i % 3 === 0 ? 'Minimalist' : ($i % 3 === 1 ? 'Corporate' : 'Modern Bold');

                $html = $this->generateHtmlTemplate($type, $color, $font, $layoutStyle);

                Template::create([
                    'type' => $type . ' (' . $layoutStyle . ' - Style ' . ($i + 1) . ')',
                    'html_template' => $html,
                    'description' => "$desc Styled with $layoutStyle theme using $font font.",
                ]);

                $count++;
                if ($count >= 250) {
                    break 2;
                }
            }
        }
    }

    /**
     * Programmatically generate HTML templates with CSS customization and structural variety.
     */
    private function generateHtmlTemplate($type, $color, $font, $layoutStyle)
    {
        $typeLabel = strtoupper($type);
        $isPastDue = str_contains($type, 'Past-Due');
        $isCommercial = str_contains($type, 'Commercial');
        $isCredit = str_contains($type, 'Credit');
        $isRecurring = str_contains($type, 'Recurring');

        $headerBg = $layoutStyle === 'Modern Bold' ? $color : 'transparent';
        $headerText = $layoutStyle === 'Modern Bold' ? '#ffffff' : $color;

        $html = '
        <div style="font-family: ' . $font . '; color: #334155; max-width: 800px; margin: 0 auto; padding: 40px; background: #ffffff; border: 1px solid #f1f5f9;">
            
            @if(' . ($isPastDue ? 'true' : 'false') . ')
            <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 25px; text-align: center; font-weight: 700; border: 1px solid #fecaca;">
                URGENT: THIS INVOICE IS PAST DUE. LATE FEES MAY APPLY.
            </div>
            @endif

            <!-- Header Section -->
            <div style="display: flex; justify-content: space-between; align-items: center; ' . ($layoutStyle === 'Modern Bold' ? "background: $headerBg; padding: 30px; margin: -40px -40px 30px -40px;" : "border-bottom: 2px solid $color; padding-bottom: 20px; margin-bottom: 30px;") . '">
                <div>
                    @if($logo_url)
                        <img src="{{ $logo_url }}" alt="Logo" style="max-height: 50px; margin-bottom: 10px; border-radius: 4px;">
                    @endif
                    <h1 style="color: ' . $headerText . '; margin: 0; font-size: 32px; font-weight: 800; letter-spacing: -0.025em;">{{ $header_text }}</h1>
                    <p style="margin: 5px 0 0 0; color: ' . ($layoutStyle === 'Modern Bold' ? '#bfdbfe' : '#64748b') . '; font-weight: 600;">' . $typeLabel . '</p>
                </div>
                <div style="text-align: right; color: ' . $headerText . ';">
                    <h2 style="margin: 0; font-size: 20px; opacity: 0.9;">#{{ $unique_id }}</h2>
                    <p style="margin: 5px 0 0 0; font-size: 14px;"><strong>Issued:</strong> {{ $issue_date }}</p>
                    <p style="margin: 2px 0 0 0; font-size: 14px; ' . ($isPastDue ? 'color: #fca5a5;' : '') . '"><strong>Due:</strong> {{ $due_date }}</p>
                </div>
            </div>

            <!-- Details Grid -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px;">
                <div style="padding: 10px; border-left: 3px solid ' . $color . ';">
                    <h3 style="margin: 0 0 10px 0; color: ' . $color . '; font-size: 12px; text-transform: uppercase; font-weight: 700;">Service Provider</h3>
                    <p style="margin: 0; font-weight: 700; color: #1e293b; font-size: 16px;">{{ $business_name }}</p>
                    <p style="margin: 5px 0 0 0; font-size: 13px; line-height: 1.6; color: #64748b;">{{ $business_address }}</p>
                </div>
                <div style="padding: 10px; border-left: 3px solid #e2e8f0;">
                    <h3 style="margin: 0 0 10px 0; color: #64748b; font-size: 12px; text-transform: uppercase; font-weight: 700;">Bill To</h3>
                    <p style="margin: 0; font-weight: 700; color: #1e293b; font-size: 16px;">{{ $client_info[\'name\'] }}</p>
                    <p style="margin: 5px 0 0 0; font-size: 13px; line-height: 1.6; color: #64748b;">{{ $client_info[\'address\'] }}</p>
                </div>
            </div>

            ' . ($isCommercial ? '
            <!-- Customs Section (Commercial Only) -->
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 30px;">
                <h4 style="margin: 0 0 15px 0; font-size: 14px; color: #1e293b; border-bottom: 1px solid #cbd5e1; padding-bottom: 8px;">Shipping & Customs Declaration</h4>
                <div style="display: flex; gap: 20px; font-size: 12px;">
                    <div><strong>Country of Origin:</strong> {{ $client_info[\'country\'] ?? \'N/A\' }}</div>
                    <div><strong>Weight:</strong> {{ $client_info[\'weight\'] ?? \'0kg\' }}</div>
                    <div><strong>Terms:</strong> DDU / CIF</div>
                </div>
            </div>' : '') . '

            ' . ($isRecurring ? '
            <!-- Subscription Info -->
            <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 15px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
                <span style="color: #1e40af; font-weight: 700; font-size: 13px;">RECURRING SUBSCRIPTION BILLING</span>
                <span style="background: #1e40af; color: #ffffff; padding: 4px 10px; border-radius: 20px; font-size: 11px;">MONTHLY</span>
            </div>' : '') . '

            <!-- Main Items Table Placeholder -->
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
                <thead>
                    <tr style="background: #f8fafc; text-align: left;">
                        <th style="padding: 12px; border-bottom: 2px solid #e2e8f0; font-size: 13px;">Description</th>
                        <th style="padding: 12px; border-bottom: 2px solid #e2e8f0; font-size: 13px; text-align: right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 15px 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px;">Product / Service Implementation</td>
                        <td style="padding: 15px 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; text-align: right; font-weight: 600;">' . ($isCredit ? '-' : '') . '$1,000.00</td>
                    </tr>
                </tbody>
            </table>

            <!-- Summary Section -->
            <div style="display: flex; justify-content: flex-end;">
                <div style="width: 250px;">
                    <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f1f5f9;">
                        <span style="color: #64748b;">Subtotal</span>
                        <span style="font-weight: 600;">$1,000.00</span>
                    </div>
                    @if($tax_rate)
                    <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f1f5f9;">
                        <span style="color: #64748b;">Tax ({{ $tax_rate }}%)</span>
                        <span style="font-weight: 600;">${{ number_format(1000 * ($tax_rate/100), 2) }}</span>
                    </div>
                    @endif
                    <div style="display: flex; justify-content: space-between; padding: 15px 0; font-size: 18px; font-weight: 800; color: ' . $color . ';">
                        <span>' . ($isCredit ? 'Credit Total' : 'Total Amount') . '</span>
                        <span>' . ($isCredit ? '-' : '') . '$1,100.00</span>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div style="margin-top: 50px; padding-top: 20px; border-top: 1px solid #e2e8f0; text-align: center;">
                <p style="margin: 0; font-size: 13px; color: #64748b;">{{ $notes ?? "Thank you for your business!" }}</p>
                <div style="margin-top: 15px; display: flex; justify-content: center; gap: 20px; font-size: 11px; color: #94a3b8;">
                    <span>Terms & Conditions: {{ $terms ?? "N/A" }}</span>
                </div>
            </div>
        </div>';

        return $html;
    }
}

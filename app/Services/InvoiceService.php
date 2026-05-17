<?php

namespace App\Services;

use App\Models\StandardElement;
use App\Models\Template;
use Illuminate\Support\Facades\Blade;

class InvoiceService
{
    /**
     * Render an invoice HTML using standard elements and a template.
     * 
     * @param StandardElement $elements
     * @param Template $template
     * @param string|null $logoUrl
     * @return string
     */
    public function render(StandardElement $elements, Template $template, $logoUrl = null)
    {
        // Extract required and optional data
        $data = [
            'header_text' => $elements->header_text,
            'unique_id' => $elements->unique_id,
            'issue_date' => $elements->issue_date,
            'due_date' => $elements->due_date,
            'business_name' => $elements->business_name,
            'business_address' => $elements->business_address,
            'client_info' => $elements->client_info,
            'logo_url' => $logoUrl,
            // Settings for appearance
            'primary_color' => $elements->settings['primary_color'] ?? '#2563eb',
            'font_family' => $elements->settings['font_family'] ?? 'Inter, sans-serif',
            // Optional fields
            'notes' => $elements->notes,
            'terms' => $elements->terms_and_conditions,
            'tax_rate' => $elements->tax_rate,
            'discount' => $elements->discount_percentage,
            'custom_1' => $elements->custom_field_1,
            'custom_2' => $elements->custom_field_2,
        ];

        // Use Blade::render to parse the stored HTML template with the data
        return Blade::render($template->html_template, $data);
    }

    /**
     * Calculate bulk total.
     */
    public function calculateBulkTotal(array $invoices)
    {
        // This is a placeholder logic for bulk totals
        return count($invoices) * 100; // Example: 100 GHS per invoice
    }
}

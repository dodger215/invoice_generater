<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class StandardElement extends Model
{
    use HasUuids;

    protected $table = 'standard_elements';

    protected $fillable = [
        'header_text',
        'unique_id',
        'issue_date',
        'due_date',
        'business_name',
        'business_address',
        'client_info',
        'po_number',
        'project_name',
        'attention_to',
        'notes',
        'terms_and_conditions',
        'late_fee_percentage',
        'tax_rate',
        'discount_percentage',
        'shipping_address',
        'billing_contact_email',
        'billing_contact_phone',
        'custom_field_1',
        'custom_field_2',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'client_info' => 'array',
            'settings' => 'array',
            'late_fee_percentage' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'discount_percentage' => 'decimal:2',
        ];
    }
}

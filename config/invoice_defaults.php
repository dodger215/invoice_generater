<?php

return [
    'standard_elements' => [
        'header_text' => 'INVOICE',
        'unique_id' => 'INV-2026-001',
        'issue_date' => date('Y-m-d'),
        'due_date' => date('Y-m-d', strtotime('+30 days')),
        'business_name' => 'Qwabs TechHub Ltd.',
        'business_address' => 'Accra, Ghana',
        'client_info' => [
            'name' => 'Qwabs TechHub Ltd.',
            'address' => 'Koforidua, Ghana',
            'email' => 'client@qwabstechhub.com',
            'phone' => '+233 54 123 4567',
            'country' => 'Ghana',
            'weight' => '12.5kg'
        ],
    ],
    'settings' => [
        'primary_color' => '#1e40af', // Sleek Navy Blue
        'font_family' => 'Inter, sans-serif',
    ]
];

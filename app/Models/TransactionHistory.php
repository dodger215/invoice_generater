<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TransactionHistory extends Model
{
    use HasUuids;

    protected $table = 'transaction_history';

    protected $fillable = [
        'invoice_id',
        'action',
        'previous_status',
        'new_status',
        'amount',
        'transaction_reference',
        'payment_method',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function invoice()
    {
        return $this->belongsTo(UserInvoice::class, 'invoice_id');
    }
}

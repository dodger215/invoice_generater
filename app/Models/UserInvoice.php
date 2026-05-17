<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class UserInvoice extends Model
{
    use HasUuids;

    protected $table = 'user_invoice';

    protected $fillable = [
        'user_id',
        'template_id',
        'element_id',
        'logo_url',
        'status',
        'timestamp',
    ];

    protected function casts(): array
    {
        return [
            'timestamp' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    public function standardElement()
    {
        return $this->belongsTo(StandardElement::class, 'element_id');
    }

    public function transactions()
    {
        return $this->hasMany(TransactionHistory::class, 'invoice_id');
    }
}

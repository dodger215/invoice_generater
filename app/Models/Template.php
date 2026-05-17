<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Template extends Model
{
    use HasUuids;

    protected $table = 'template';

    protected $fillable = [
        'type',
        'html_template',
        'description',
    ];
}

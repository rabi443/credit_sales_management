<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyCashRecord extends Model
{
    protected $fillable = [
        'record_date',
        'opening_balance',
        'closing_balance',
        'sales',
        'saving',
        'purchase_use',
    ];

    protected function casts(): array
    {
        return [
            'record_date' => 'date',
            'opening_balance' => 'decimal:2',
            'closing_balance' => 'decimal:2',
            'sales' => 'decimal:2',
            'saving' => 'decimal:2',
            'purchase_use' => 'decimal:2',
        ];
    }
}

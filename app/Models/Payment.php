<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'amount', 'method', 'status', 'transaction_id', 'metadata', 'proof_file', 'proof_description'
    ];

    protected $casts = [
        'metadata' => 'array',
        'amount' => 'float',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentGatewaySetting extends Model
{
    protected $fillable = ['payhere_enabled', 'payhere_sandbox', 'payhere_merchant_id', 'payhere_merchant_secret'];

    protected $hidden = ['payhere_merchant_secret'];

    protected $casts = [
        'payhere_enabled' => 'boolean',
        'payhere_sandbox' => 'boolean',
        'payhere_merchant_secret' => 'encrypted',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? static::create([]);
    }
}

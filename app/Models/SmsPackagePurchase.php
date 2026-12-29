<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SmsPackagePurchase extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function client(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(SmsApiClient::class, 'sms_api_client_id');
    }

    protected function casts(): array
    {
        return ['buyer' => 'array', 'purchased_at' => 'datetime', 'confirmed_at' => 'datetime', 'amount' => 'decimal:2'];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ChristmasOffer extends Model
{
    protected $fillable = [
        'customer_id', 'token', 'website_url', 'package', 'price', 'message', 'valid_until', 'status',
        'email_sent_at', 'sms_sent_at', 'first_viewed_at', 'last_viewed_at', 'view_count', 'responded_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'valid_until' => 'date',
        'email_sent_at' => 'datetime',
        'sms_sent_at' => 'datetime',
        'first_viewed_at' => 'datetime',
        'last_viewed_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $offer): void {
            $offer->token ??= Str::random(40);
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** The public page the customer opens. */
    public function publicUrl(): string
    {
        return route('christmas.demo', $this->token);
    }

    /** @return array{name:string,level:int,price:int|float,tagline:string,features:array<int,string>} */
    public function packageConfig(): array
    {
        return config('christmas.packages.'.$this->package) ?? config('christmas.packages.festive');
    }

    public function sendableGuard(): ?string
    {
        if (! $this->package || (float) $this->price <= 0) {
            return 'Choose a package and set a price before sending.';
        }

        return null;
    }
}

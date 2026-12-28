<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
class SmsApiClient extends Model
{
    protected $fillable = ['name', 'api_token', 'purchase_token', 'sender_id', 'enabled'];
    protected $hidden = ['token_hash', 'purchase_token_hash', 'encrypted_api_token', 'encrypted_purchase_token'];
    protected $casts = ['enabled' => 'boolean'];
    public function setApiTokenAttribute(?string $token): void
    {
        if (filled($token)) {
            $this->attributes['token_hash'] = hash('sha256', $token);
            $this->attributes['encrypted_api_token'] = Crypt::encryptString($token);
        }
    }

    public function getApiTokenAttribute(): ?string
    {
        $encrypted = $this->attributes['encrypted_api_token'] ?? null;

        return $encrypted === null ? null : Crypt::decryptString($encrypted);
    }

    public function setPurchaseTokenAttribute(?string $token): void
    {
        if (filled($token)) {
            $this->attributes['purchase_token_hash'] = hash('sha256', $token);
            $this->attributes['encrypted_purchase_token'] = Crypt::encryptString($token);
        }
    }

    public function getPurchaseTokenAttribute(): ?string
    {
        $encrypted = $this->attributes['encrypted_purchase_token'] ?? null;

        return $encrypted === null ? null : Crypt::decryptString($encrypted);
    }
}

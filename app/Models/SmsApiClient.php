<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SmsApiClient extends Model
{
    protected $fillable = ['name', 'api_token', 'sender_id', 'enabled'];
    protected $hidden = ['token_hash'];
    protected $casts = ['enabled' => 'boolean'];
    public function setApiTokenAttribute(?string $token): void
    {
        if (filled($token)) {
            $this->attributes['token_hash'] = hash('sha256', $token);
        }
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class AiSetting extends Model
{
    protected $fillable = [
        'provider',
        'provider_label',
        'model',
        'encrypted_api_key',
        'masked_key',
        'is_active',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function active(): ?self
    {
        return static::where('is_active', true)->latest('id')->first();
    }

    public function decryptKey(): ?string
    {
        try {
            return Crypt::decryptString($this->encrypted_api_key);
        } catch (\Throwable) {
            return null;
        }
    }

    public static function maskKey(string $key): string
    {
        $len = strlen($key);
        if ($len <= 10) {
            return str_repeat('•', max(6, $len));
        }

        return substr($key, 0, 6) . '••••••••' . substr($key, -4);
    }
}

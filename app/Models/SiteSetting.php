<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['group', 'key', 'value', 'type', 'is_public'];

    protected function casts(): array
    {
        return ['is_public' => 'boolean'];
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $setting = Cache::rememberForever("site_setting:v2:{$key}", function () use ($key) {
            $setting = static::query()->where('key', $key)->first();
            return $setting ? ['type' => $setting->type, 'value' => $setting->value] : null;
        });

        if (! $setting || $setting['value'] === null) {
            return $default;
        }

        return match ($setting['type']) {
            'boolean' => filter_var($setting['value'], FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $setting['value'],
            'json' => json_decode($setting['value'], true),
            default => $setting['value'],
        };
    }

    public static function otpEnabled(string $flow): bool
    {
        return (bool) (static::getValue($flow.'_otp_enabled') ?? static::getValue('account_otp_enabled', true));
    }

    public static function putValue(
        string $key,
        mixed $value,
        string $group = 'general',
        string $type = 'text',
        bool $isPublic = false
    ): void {
        $stored = match ($type) {
            'boolean' => $value ? '1' : '0',
            'json' => json_encode($value),
            default => $value,
        };

        static::query()->updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => $stored,
                'type' => $type,
                'is_public' => $isPublic,
            ]
        );

        Cache::forget("site_setting:{$key}");
        Cache::forget("site_setting:v2:{$key}");
    }
}

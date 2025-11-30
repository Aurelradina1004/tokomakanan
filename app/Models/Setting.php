<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value'];

    protected $casts = [
        'value' => 'array',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        if (! Schema::hasTable('settings')) {
            return $default;
        }

        /** @var Setting|null $setting */
        $setting = static::query()->where('key', $key)->first();

        return $setting?->value ?? $default;
    }

    public static function set(string $key, mixed $value): Setting
    {
        if (! Schema::hasTable('settings')) {
            return new static(['key' => $key, 'value' => $value]);
        }

        return static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}

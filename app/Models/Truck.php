<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Truck extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'brand',
        'plate_number',
        'platform_type_id',
        'loading_type',
        'capacity',
        'volume',
        'city',
        'country',
        'max_length',
        'max_width',
        'max_height',
        'max_size', // хранится Д×Ш×В
        'comment',
        'is_active',
        'is_archived',
        'available_from'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function normalizeCountry(?string $code): ?string
    {
        if (!$code) return null;

        $code = strtoupper($code);
        $map = config('countries.map');

        return $map[$code] ?? $code;
    }

    /** Автоматически формируем max_size перед сохранением */
    protected static function booted()
    {
        static::saving(function ($truck) {
        // размеры
            if ($truck->max_length && $truck->max_width && $truck->max_height) {
                $truck->max_size = "{$truck->max_length}×{$truck->max_width}×{$truck->max_height}";
            }

        // 🔥 Автоматическое определение страны
            $truck->country = self::normalizeCountry(self::detectCountry($truck->city));
        });
    }

/**
 * Определение страны по городу через HERE API
 */
public static function detectCountry(string $city): ?string
{
    $apiKey = env('here_map');

    $url = sprintf(
        'https://geocode.search.hereapi.com/v1/geocode?q=%s&apiKey=%s',
        urlencode($city),
        $apiKey
    );

    $response = @file_get_contents($url);
    $data = json_decode($response, true);

    if (!empty($data['items'][0]['address']['countryCode'])) {
        // ISO2 код (RU, UA, KZ, BY…)
        return $data['items'][0]['address']['countryCode'];
    }

    return null;
}


public function user()
{
    return $this->belongsTo(User::class);
}

public function platformType()
{
    return $this->belongsTo(PlatformType::class);
}
}

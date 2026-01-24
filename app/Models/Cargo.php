<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\CargoStatusEnum;


class Cargo extends Model
{
    use HasFactory;

    protected $casts = [
        'cargo_status' => CargoStatusEnum::class,
        'booked_at'    => 'datetime',
        'date_load'   => 'date',
        'date_unload' => 'date',
    ];

    protected $fillable = [
        'user_id',
        'load_city',
        'load_country',
        'unload_city',
        'unload_country',
        'distance',
        'weight',
        'platform_type_id',
        'loading_type_id',
        'cargo_type',
        'max_length',
        'max_width',
        'max_height',
        'size', // хранится Д×Ш×В
        'price',
        'price_unit_id',
        'payment_type',
        'comment',
        'is_active',
        'date_load',
        'date_unload',
        'is_archived',
        'available_from',
        'cargo_status',
        'booked_by_user_id',
        'booked_truck_id',
        'booked_at',
    ];

    /* =========================
 * HELPERS
 * ========================= */

    public function isBooked(): bool
    {
        return $this->cargo_status === CargoStatusEnum::BOOKED;
    }

    public function isAvailableForCarrier(): bool
    {
        return in_array(
            $this->cargo_status->value,
            CargoStatusEnum::availableForCarriers(),
            true
        );
    }

/* =========================
 * SCOPES
 * ========================= */

public function scopeAvailableForCarriers($query)
{
    return $query->whereIn(
        'cargo_status',
        CargoStatusEnum::availableForCarriers()
    );
}

public function scopeInTransportation($query)
{
    return $query->whereIn(
        'cargo_status',
        CargoStatusEnum::inTransportation()
    );
}

public static function normalizeCountry(?string $code): ?string
{
    if (!$code) return null;

    $code = strtoupper($code);
    $map = config('countries.map');

    return $map[$code] ?? $code;
}

public function user() {
    return $this->belongsTo(User::class);
}

public function platformType() {
    return $this->belongsTo(PlatformType::class);
}

public function loadingType() {
    return $this->belongsTo(LoadingType::class);
}

public function priceUnit() {
    return $this->belongsTo(PriceUnit::class);
}

protected static function detectCountry(string $city): ?string
{
    $apiKey = env('here_map');
    if (!$apiKey || !$city) return null;

    $url = sprintf(
        'https://geocode.search.hereapi.com/v1/geocode?q=%s&apiKey=%s',
        urlencode($city),
        $apiKey
    );

    $json = @file_get_contents($url);

    if (!$json) return null;

    $data = json_decode($json, true);



    return $data['items'][0]['address']['countryCode'] ?? null;
}

public function getLoadCountryFlagUrlAttribute(): ?string
{
    if (!$this->load_country) {
        return null;
    }

    $code = strtolower($this->load_country);

    return  asset("flags/{$code}.svg");
}

public function getUnloadCountryFlagUrlAttribute(): ?string
{
    if (!$this->unload_country) {
        return null;
    }

    $code = strtolower($this->unload_country);

    return  asset("flags/{$code}.svg");
}

public static function flag(?string $countryCode): string
{
    if (!$countryCode) return '';

    $countryCode = strtoupper($countryCode);

    // Преобразуем ISO код в emoji флаг
    return implode('', array_map(
        fn($char) => mb_chr(ord($char) + 127397, 'UTF-8'),
        str_split($countryCode)
    ));
}


            // 🔽 Автозаполнение user_id и расчёт расстояния
protected static function booted(): void
{
    static::creating(function ($cargo) {
        if (auth()->check() && empty($cargo->user_id)) {
            $cargo->user_id = auth()->id();
        }



        self::calculateDistance($cargo);
        $cargo->load_country = self::detectCountry($cargo->load_city);
        $cargo->load_country  = self::normalizeCountry($cargo->load_country );
        $cargo->unload_country = self::detectCountry($cargo->unload_city);
        $cargo->unload_country  = self::normalizeCountry($cargo->unload_country);

        if ($cargo->max_length && $cargo->max_width && $cargo->max_height) {
            $cargo->size = "{$cargo->max_length}×{$cargo->max_width}×{$cargo->max_height}";
        }
    });

    static::saving(function ($cargo) {
        self::calculateDistance($cargo);
            // Только если города изменились или distance пустое
        if (
            $cargo->isDirty(['load_city', 'unload_city']) ||
            empty($cargo->distance)
        ) {
            self::calculateDistance($cargo);
        }

            // Определяем страну погрузки
        if ($cargo->isDirty('load_city') || empty($cargo->load_country)) {
          $cargo->load_country = self::detectCountry($cargo->load_city);
          $cargo->load_country  = self::normalizeCountry($cargo->load_country );

          if ($cargo->max_length && $cargo->max_width && $cargo->max_height) {
            $cargo->size = "{$cargo->max_length}×{$cargo->max_width}×{$cargo->max_height}";
        }
        
    }

    // Определяем страну выгрузки
    if ($cargo->isDirty('unload_city') || empty($cargo->unload_country)) {
        $cargo->unload_country = self::detectCountry($cargo->unload_city);
        $cargo->unload_country  = self::normalizeCountry($cargo->unload_country);
    }
});
}

public static function countryFlag($code)
{
    if (!$code) return '❓';
    return mb_convert_encoding('&#' . (127397 + ord($code[0])) . ';', 'UTF-8', 'HTML-ENTITIES')
    . mb_convert_encoding('&#' . (127397 + ord($code[1])) . ';', 'UTF-8', 'HTML-ENTITIES');
}

protected static function calculateDistance(self $cargo): void
{


          /*  if (empty($cargo->load_city) || empty($cargo->unload_city)) {
                return;
            }*/

            /*  try {*/
            $apiKey = env('here_map'); // ключ из .env: HERE_API_KEY=...; // HERE_API_KEY из .env

             // 🔹 1. Геокодируем адреса
            $originCoords = self::geocodeCity($cargo->load_city, $apiKey);
            $destCoords   = self::geocodeCity($cargo->unload_city, $apiKey);

            if (! $originCoords || ! $destCoords) {
                \Log::warning("Не удалось получить координаты для маршрута {$cargo->load_city} → {$cargo->unload_city}");
                return;
            }

            $origin = urlencode($cargo->load_city);
            $dest = urlencode($cargo->unload_city);
            $url = sprintf(
                'https://router.hereapi.com/v8/routes?transportMode=car&origin=%s,%s&destination=%s,%s&return=summary&apikey=%s',
                $originCoords['lat'], $originCoords['lng'],
                $destCoords['lat'], $destCoords['lng'],
                $apiKey
            );

            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            $response_json = curl_exec($curl);
            curl_close($curl);

            $data = json_decode($response_json, true);

            if (!empty($data['routes'][0]['sections'][0]['summary']['length'])) {
                $meters = $data['routes'][0]['sections'][0]['summary']['length'];
                $cargo->distance = round($meters / 1000, 1); // км
            }
        /*} catch (\Exception $e) {
            \Log::error('Ошибка расчёта расстояния: ' . $e->getMessage());
        }*/
    }

    /**
 * Геокодирование города (HERE API)
 */
    protected static function geocodeCity(string $city, string $apiKey): ?array
    {
        $url = sprintf(
            'https://geocode.search.hereapi.com/v1/geocode?q=%s&apiKey=%s',
            urlencode($city),
            $apiKey
        );

        $response = @file_get_contents($url);
        $data = json_decode($response, true);

        if (!empty($data['items'][0]['position'])) {
            return [
                'lat' => $data['items'][0]['position']['lat'],
                'lng' => $data['items'][0]['position']['lng'],
            ];
        }

        return null;
    }

}
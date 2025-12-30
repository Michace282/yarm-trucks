<?php

namespace App\Enums;

enum CargoStatusEnum: string
{
    case ACTIVE          = 'active';          // доступен
    case BOOKED          = 'booked';          // предложена машина
    case WAITING_LOAD    = 'waiting_load';    // ждёт погрузки
    case LOADING         = 'loading';
    case IN_TRANSIT      = 'in_transit';
    case UNLOADING       = 'unloading';
    case DELIVERED       = 'delivered';
    case STOPPED         = 'stopped';
    case OVERLOAD        = 'overload';
    case RE_HOOKING      = 're_hooking';
    case RE_HOOKED       = 're_hooked';
    case CUSTOMS         = 'customs';
    case CUSTOMS_CLEARED = 'customs_cleared';

    /* =========================
     * ГРУППЫ СТАТУСОВ
     * ========================= */

    /** Активные (видны перевозчикам) */
    public static function availableForCarriers(): array
    {
        return [
            self::ACTIVE->value,
        ];
    }

    /** После принятия — скрыть от всех перевозчиков */
    public static function inTransportation(): array
    {
        return [
            self::WAITING_LOAD->value,
            self::LOADING->value,
            self::IN_TRANSIT->value,
            self::UNLOADING->value,
            self::DELIVERED->value,
            self::STOPPED->value,
            self::OVERLOAD->value,
            self::RE_HOOKING->value,
            self::RE_HOOKED->value,
            self::CUSTOMS->value,
            self::CUSTOMS_CLEARED->value,
        ];
    }

    /* =========================
     * UI
     * ========================= */

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE          => 'Активный',
            self::BOOKED          => 'Забукетирован',
            self::WAITING_LOAD    => 'Ждёт погрузки',
            self::LOADING         => 'Погрузка',
            self::IN_TRANSIT      => 'В пути',
            self::UNLOADING       => 'Разгрузка',
            self::DELIVERED       => 'Доставлен',
            self::STOPPED         => 'Остановлен',
            self::OVERLOAD        => 'Перегрузка',
            self::RE_HOOKING      => 'На перецепке',
            self::RE_HOOKED       => 'Перецеплен',
            self::CUSTOMS         => 'Таможня',
            self::CUSTOMS_CLEARED => 'Растаможен',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ACTIVE          => 'success',
            self::BOOKED          => 'warning',
            self::WAITING_LOAD    => 'primary',
            self::LOADING         => 'info',
            self::IN_TRANSIT      => 'info',
            self::UNLOADING       => 'info',
            self::DELIVERED       => 'success',
            self::STOPPED         => 'danger',
            default               => 'secondary',
        };
    }
}

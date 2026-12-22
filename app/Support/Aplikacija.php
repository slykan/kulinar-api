<?php

namespace App\Support;

/**
 * Prepoznaje Kulinar aplikaciju po User-Agentu: Android (KulinarNative/x Android) i iPhone (KulinarNative/x iOS).
 * U iPhone aplikaciji nema spominjanja Androida ni Google Playa, nema AdSensea, a widget stiže tek u kasnijoj verziji.
 */
class Aplikacija
{
    public static function da(): bool
    {
        return str_contains((string) request()->userAgent(), 'KulinarNative');
    }

    public static function android(): bool
    {
        return self::da() && str_contains((string) request()->userAgent(), 'Android');
    }

    public static function ios(): bool
    {
        return self::da() && ! self::android();
    }
}

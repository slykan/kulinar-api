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

    /**
     * AdSense: na webu i u Android aplikaciji od 2.0.12 (Google Mobile Ads SDK, MobileAds.registerWebView).
     * Starije Android verzije i iPhone aplikacija bez oglasa.
     */
    public static function oglasi(): bool
    {
        if (! self::da()) {
            return true;
        }
        if (! self::android()) {
            return false;
        }
        preg_match('~KulinarNative/(\d+(?:\.\d+)*)~', (string) request()->userAgent(), $m);

        return isset($m[1]) && version_compare($m[1], '2.0.12', '>=');
    }
}

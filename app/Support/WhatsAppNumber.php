<?php

namespace App\Support;

class WhatsAppNumber
{
    public static function digits(string $value): string
    {
        return preg_replace('/\D+/', '', $value) ?? '';
    }

    /**
     * Normalize any common ID input (08…, 8…, 62…, +62…) to digits for wa.me.
     */
    public static function toE164Digits(string $value): string
    {
        $digits = self::digits($value);

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '62')) {
            return $digits;
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    public static function toDisplay(string $value): string
    {
        $digits = self::toE164Digits($value);

        return $digits === '' ? '' : '+'.$digits;
    }

    /**
     * Local part for inputs that already show a fixed +62 prefix.
     */
    public static function toLocalInput(string $value): string
    {
        $digits = self::toE164Digits($value);

        if (str_starts_with($digits, '62')) {
            return substr($digits, 2);
        }

        return $digits;
    }

    public static function isValid(string $value): bool
    {
        return (bool) preg_match('/^628[0-9]{7,12}$/', self::toE164Digits($value));
    }
}

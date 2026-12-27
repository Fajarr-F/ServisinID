<?php

namespace App\Support;

class WhatsApp
{
    public static function normalize(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone) ?? '';
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '+62')) {
            $phone = substr($phone, 1);
        }
        return $phone;
    }

    public static function url(string $phone, string $message): string
    {
        return 'https://wa.me/' . self::normalize($phone) . '?text=' . urlencode($message);
    }
}

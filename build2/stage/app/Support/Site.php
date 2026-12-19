<?php

namespace App\Support;

use App\Models\Setting;

class Site
{
    public static function get(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }

    public static function whatsapp(?string $message = null): string
    {
        $number = preg_replace('/\D+/', '', (string) self::get('whatsapp', ''));
        $url = 'https://wa.me/'.$number;

        return $message ? $url.'?text='.rawurlencode($message) : $url;
    }

    public static function tel(): string
    {
        $number = preg_replace('/\D+/', '', (string) self::get('phone', ''));

        return 'tel:+2'.$number;
    }

    public static function stats(): array
    {
        $out = [];
        for ($i = 1; $i <= 3; $i++) {
            $value = self::get("stat_{$i}_value");
            if ($value !== null && $value !== '') {
                $out[] = ['value' => $value, 'label' => self::get("stat_{$i}_label", '')];
            }
        }

        return $out;
    }

    public static function features(): array
    {
        $out = [];
        for ($i = 1; $i <= 3; $i++) {
            $title = self::get("feature_{$i}_title");
            if ($title) {
                $out[] = [
                    'title' => $title,
                    'body' => self::get("feature_{$i}_body", ''),
                    'icon' => ['map', 'scroll', 'chip'][$i - 1] ?? 'star',
                ];
            }
        }

        return $out;
    }
}

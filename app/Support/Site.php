<?php

namespace App\Support;

use App\Models\Setting;

class Site
{
    /**
     * Cache-busting version for a public asset. Works both when the web root is
     * public/ and when the host serves public/ contents from the root itself.
     */
    public static function assetVersion(string $path): string
    {
        foreach ([public_path($path), base_path($path)] as $candidate) {
            if (is_file($candidate)) {
                return (string) filemtime($candidate);
            }
        }

        return '1';
    }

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

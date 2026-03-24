<?php

namespace App\Support;

class SettingsStore
{
    public static function defaults(): array
    {
        return [
            'app_name' => 'SMD PAYLATER',
            'currency_symbol' => '₦',
            'tagline' => '',
            'footer_text' => '© Company ' . now()->year,
            'primary_color' => '#065F46',
            'timezone' => config('app.timezone', 'UTC'),
            'locale' => config('app.locale', 'en'),
            'support_email' => config('mail.from.address', ''),
            'support_phone' => '',
            'logo_path' => null,
        ];
    }

    public static function all(): array
    {
        $defaults = self::defaults();
        $path = self::path();

        if (!file_exists($path)) {
            return $defaults;
        }

        $raw = file_get_contents($path);
        if ($raw === false || trim($raw) === '') {
            return $defaults;
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        return array_merge($defaults, $decoded);
    }

    public static function get(string $key, $default = null)
    {
        $all = self::all();
        return $all[$key] ?? $default;
    }

    public static function update(array $payload): array
    {
        $current = self::all();
        $merged = array_merge($current, $payload);

        $dir = dirname(self::path());
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        file_put_contents(self::path(), json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return $merged;
    }

    private static function path(): string
    {
        return storage_path('app/data/settings.json');
    }
}

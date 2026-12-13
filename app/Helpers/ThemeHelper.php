<?php

namespace App\Helpers;

class ThemeHelper
{
    /**
     * Canonical emerald green appearance defaults for the user portal.
     *
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'primary_color' => '#016646',
            'primary_color_dark' => '#005f41',
            'primary_color_light' => '#18955b',
            'secondary_color' => '#006c4a',
            'secondary_color_dark' => '#015339',
            'secondary_color_light' => '#3ca97f',
            'text_color' => '#141f1b',
            'bg_color' => '#f2f6f5',
            'sidebar_bg_color' => '#ffffff',
            'sidebar_text_color' => '#141f1b',
            'card_bg_color' => '#ffffff',
            'use_gradient' => true,
            'gradient_direction' => 'to right',
            'custom_css' => null,
            'disable_animations' => false,
        ];
    }

    /**
     * Resolve effective theme variables and Tailwind color scales.
     * Falls back to the emerald green theme when unset or still on legacy #0ea5e9.
     *
     * @param  object|null  $appearanceSettings
     * @return array<string, mixed>
     */
    public static function resolve($appearanceSettings = null): array
    {
        $defaults = self::defaults();
        $isLegacyDefault = ! $appearanceSettings
            || empty($appearanceSettings->primary_color)
            || strtolower(trim($appearanceSettings->primary_color)) === '#0ea5e9';

        if ($isLegacyDefault) {
            return array_merge($defaults, [
                'primary_lightest' => '#dff2ec',
                'primary_scale' => self::emeraldScale(),
                'secondary_scale' => self::emeraldScale(),
            ]);
        }

        $primary = self::normalizeHex($appearanceSettings->primary_color, $defaults['primary_color']);
        $primaryDark = self::normalizeHex($appearanceSettings->primary_color_dark ?? '', $defaults['primary_color_dark']);
        $primaryLight = self::normalizeHex($appearanceSettings->primary_color_light ?? '', $defaults['primary_color_light']);
        $secondary = self::normalizeHex($appearanceSettings->secondary_color ?? '', $defaults['secondary_color']);
        $secondaryDark = self::normalizeHex($appearanceSettings->secondary_color_dark ?? '', $defaults['secondary_color_dark']);
        $secondaryLight = self::normalizeHex($appearanceSettings->secondary_color_light ?? '', $defaults['secondary_color_light']);

        return [
            'primary_color' => $primary,
            'primary_color_dark' => $primaryDark,
            'primary_color_light' => $primaryLight,
            'primary_lightest' => self::mixHex($primary, '#ffffff', 0.85),
            'secondary_color' => $secondary,
            'secondary_color_dark' => $secondaryDark,
            'secondary_color_light' => $secondaryLight,
            'text_color' => self::normalizeHex($appearanceSettings->text_color ?? '', $defaults['text_color']),
            'bg_color' => self::normalizeHex($appearanceSettings->bg_color ?? '', $defaults['bg_color']),
            'sidebar_bg_color' => self::normalizeHex($appearanceSettings->sidebar_bg_color ?? '', $defaults['sidebar_bg_color']),
            'sidebar_text_color' => self::normalizeHex($appearanceSettings->sidebar_text_color ?? '', $defaults['sidebar_text_color']),
            'card_bg_color' => self::normalizeHex($appearanceSettings->card_bg_color ?? '', $defaults['card_bg_color']),
            'primary_scale' => self::buildScale($primary, $primaryDark),
            'secondary_scale' => self::buildScale($secondary, $secondaryDark),
        ];
    }

    /**
     * Exact emerald Tailwind scale matching the dashboard reference palette.
     *
     * @return array<int, string>
     */
    public static function emeraldScale(): array
    {
        return [
            50 => '#eef7f4',
            100 => '#dff2ec',
            200 => '#bfe5d9',
            300 => '#86cbb6',
            400 => '#3ca97f',
            500 => '#006c4a',
            600 => '#016646',
            700 => '#005f41',
            800 => '#014f36',
            900 => '#013d2a',
        ];
    }

    /**
     * Build a legible 50-900 hex scale around a custom primary/dark color.
     *
     * @return array<int, string>
     */
    private static function buildScale(string $base, string $dark): array
    {
        if (strtolower($base) === '#016646') {
            return self::emeraldScale();
        }

        return [
            50 => self::mixHex($base, '#ffffff', 0.92),
            100 => self::mixHex($base, '#ffffff', 0.84),
            200 => self::mixHex($base, '#ffffff', 0.68),
            300 => self::mixHex($base, '#ffffff', 0.45),
            400 => self::mixHex($base, '#ffffff', 0.22),
            500 => $base,
            600 => $base,
            700 => $dark,
            800 => self::mixHex($dark, '#000000', 0.18),
            900 => self::mixHex($dark, '#000000', 0.34),
        ];
    }

    private static function normalizeHex(string $hex, string $fallback): string
    {
        $hex = trim($hex);
        if (preg_match('/^#[0-9a-fA-F]{6}$/', $hex)) {
            return strtolower($hex);
        }

        return $fallback;
    }

    private static function mixHex(string $hexA, string $hexB, float $weightB): string
    {
        $a = sscanf(ltrim($hexA, '#'), '%02x%02x%02x') ?: [1, 102, 70];
        $b = sscanf(ltrim($hexB, '#'), '%02x%02x%02x') ?: [255, 255, 255];

        $r = (int) round($a[0] * (1 - $weightB) + $b[0] * $weightB);
        $g = (int) round($a[1] * (1 - $weightB) + $b[1] * $weightB);
        $bl = (int) round($a[2] * (1 - $weightB) + $b[2] * $weightB);

        return sprintf('#%02x%02x%02x', $r, $g, $bl);
    }
}

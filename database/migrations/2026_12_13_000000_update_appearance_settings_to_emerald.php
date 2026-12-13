<?php

use App\Helpers\ThemeHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Update factory-default #0ea5e9 appearance settings to the emerald green portal palette.
     */
    public function up(): void
    {
        if (! Schema::hasTable('appearance_settings')) {
            return;
        }

        $defaults = ThemeHelper::defaults();

        DB::table('appearance_settings')
            ->where(function ($query) {
                $query->whereNull('primary_color')
                    ->orWhere('primary_color', '')
                    ->orWhere('primary_color', '#0ea5e9');
            })
            ->update([
                'primary_color' => $defaults['primary_color'],
                'primary_color_dark' => $defaults['primary_color_dark'],
                'primary_color_light' => $defaults['primary_color_light'],
                'secondary_color' => $defaults['secondary_color'],
                'secondary_color_dark' => $defaults['secondary_color_dark'],
                'secondary_color_light' => $defaults['secondary_color_light'],
                'text_color' => $defaults['text_color'],
                'bg_color' => $defaults['bg_color'],
                'sidebar_bg_color' => $defaults['sidebar_bg_color'],
                'sidebar_text_color' => $defaults['sidebar_text_color'],
                'card_bg_color' => $defaults['card_bg_color'],
                'notes' => 'Emerald green theme defaults',
            ]);
    }

    /**
     * Reverse the migration back to the previous default palette.
     */
    public function down(): void
    {
        if (! Schema::hasTable('appearance_settings')) {
            return;
        }

        DB::table('appearance_settings')
            ->where('primary_color', '#016646')
            ->update([
                'primary_color' => '#0ea5e9',
                'primary_color_dark' => '#0369a1',
                'primary_color_light' => '#38bdf8',
                'secondary_color' => '#14b8a6',
                'secondary_color_dark' => '#0f766e',
                'secondary_color_light' => '#5eead4',
                'text_color' => '#111827',
                'bg_color' => '#f9fafb',
                'sidebar_bg_color' => '#1e293b',
                'sidebar_text_color' => '#ffffff',
                'card_bg_color' => '#ffffff',
            ]);
    }
};

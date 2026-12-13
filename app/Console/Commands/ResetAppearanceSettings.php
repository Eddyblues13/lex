<?php

namespace App\Console\Commands;

use App\Helpers\ThemeHelper;
use Illuminate\Console\Command;
use App\Models\AppearanceSettings;

class ResetAppearanceSettings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'appearance:reset';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset appearance settings to default values';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $appearance = AppearanceSettings::first();
        
        if (!$appearance) {
            $this->error('Appearance settings not found. Make sure to run migrations first.');
            return 1;
        }
        
        $appearance->update(array_merge(ThemeHelper::defaults(), [
            'notes' => 'Default appearance settings reset via command',
        ]));
        
        $this->info('Appearance settings have been reset to default values.');
        return 0;
    }
} 
<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::setValue('igv_enabled', 'true');
        Setting::setValue('igv_rate', '18');
    }
}

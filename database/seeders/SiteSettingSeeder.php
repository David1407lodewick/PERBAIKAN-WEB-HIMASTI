<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach (array_keys(SiteSetting::CONTACT_FIELDS) as $key) {
            SiteSetting::firstOrCreate(
                ['key' => $key],
                ['value' => null]
            );
        }
        SiteSetting::clearCache();
    }
}

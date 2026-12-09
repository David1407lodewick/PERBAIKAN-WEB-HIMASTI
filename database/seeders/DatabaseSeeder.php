<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Anggota::count() === 0) {
            $this->call(HimastiReengineeringSeeder::class);
        }

        $this->call([
            SiteSettingSeeder::class,
            KasKelasSeeder::class,
        ]);
    }
}

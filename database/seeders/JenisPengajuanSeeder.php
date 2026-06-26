<?php

namespace Database\Seeders;

use App\Models\JenisPengajuan;
use Illuminate\Database\Seeder;

class JenisPengajuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        JenisPengajuan::factory()
            ->count(5)
            ->create();
    }
}

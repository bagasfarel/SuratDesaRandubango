<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Adding an admin user
        $user = \App\Models\User::factory()
            ->count(1)
            ->create([
                'nik' => '1234567890123456',
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'password' => \Hash::make('admin'),
                'role' => 'admin',
                'status' => 'registered',
            ]);
        $user = \App\Models\User::factory()
            ->count(1)
            ->create([
                'nik' => '0987654321123456',
                'name' => 'tes warga 1',
                'password' => \Hash::make('12345678'),
                'role' => 'warga',
                'status' => 'registered',
            ]);
        $user = \App\Models\User::factory()
            ->count(1)
            ->create([
                'nik' => '1111111111111111',
                'name' => 'tes admin',
                'password' => \Hash::make('12345678'),
                'role' => 'admin',
                'status' => 'registered',
            ]);
        $user = \App\Models\User::factory()
            ->count(1)
            ->create([
                'nik' => '2222222222222222',
                'name' => 'tes kepdes',
                'password' => \Hash::make('12345678'),
                'role' => 'kepdes',
                'status' => 'registered',
            ]);
        $this->call(PermissionsSeeder::class);

        // $this->call(IdentitasSeeder::class);
        // $this->call(JenisPengajuanSeeder::class);
        // $this->call(PengajuanSeeder::class);
        // $this->call(SuratSeeder::class);
        // $this->call(UserSeeder::class);
    }
}

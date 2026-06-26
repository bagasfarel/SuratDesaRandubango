<?php

namespace Database\Factories;

use App\Models\Pengajuan;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class PengajuanFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Pengajuan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'data' => $this->faker->text(255),
            'keperluan' => $this->faker->text(255),
            'status' => 'menunggu',
            'keterangan' => $this->faker->text(255),
            'user_id' => \App\Models\User::factory(),
            'jenis_pengajuan_id' => \App\Models\JenisPengajuan::factory(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Surat;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class SuratFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Surat::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'keperluan' => $this->faker->text(255),
            'nama_usaha' => $this->faker->text(255),
            'tanggungan' => [],
            'rincian' => $this->faker->text(255),
            'keterangan' => $this->faker->text(255),
            'nama_pejabat' => $this->faker->text(255),
            'jabatan' => $this->faker->text(255),
            'status' => 'menunggu',
            'user_id' => \App\Models\User::factory(),
            'pengajuan_id' => \App\Models\Pengajuan::factory(),
        ];
    }
}

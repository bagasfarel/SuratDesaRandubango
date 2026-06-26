<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use App\Models\JenisPengajuan;
use Illuminate\Database\Eloquent\Factories\Factory;

class JenisPengajuanFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = JenisPengajuan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode' => $this->faker->unique->text(10),
            'nama_pengajuan' => $this->faker->text(100),
            'persyaratan' => $this->faker->text(255),
        ];
    }
}

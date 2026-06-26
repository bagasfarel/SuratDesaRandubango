<?php

namespace Database\Factories;

use App\Models\Identitas;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class IdentitasFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Identitas::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nik' => $this->faker->unique->text(16),
            'nama' => $this->faker->text(100),
            'gender' => \Arr::random(['male', 'female', 'other']),
            'tempat_lahir' => $this->faker->text(50),
            'tanggal_lahir' => $this->faker->date(),
            'alamat' => $this->faker->text(255),
            'agama' => $this->faker->text(255),
            'status' => 'belum kawin',
            'pekerjaan' => $this->faker->text(255),
            'kewarganegaraan' => 'WNI',
            'user_id' => \App\Models\User::factory(),
        ];
    }
}

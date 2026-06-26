<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Identitas;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IdentitasControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(
            User::factory()->create(['email' => 'admin@admin.com'])
        );

        $this->seed(\Database\Seeders\PermissionsSeeder::class);

        $this->withoutExceptionHandling();
    }

    /**
     * @test
     */
    public function it_displays_index_view_with_all_identitas(): void
    {
        $allIdentitas = Identitas::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('all-identitas.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.all_identitas.index')
            ->assertViewHas('allIdentitas');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_identitas(): void
    {
        $response = $this->get(route('all-identitas.create'));

        $response->assertOk()->assertViewIs('app.all_identitas.create');
    }

    /**
     * @test
     */
    public function it_stores_the_identitas(): void
    {
        $data = Identitas::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('all-identitas.store'), $data);

        $this->assertDatabaseHas('identitas', $data);

        $identitas = Identitas::latest('id')->first();

        $response->assertRedirect(route('all-identitas.edit', $identitas));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_identitas(): void
    {
        $identitas = Identitas::factory()->create();

        $response = $this->get(route('all-identitas.show', $identitas));

        $response
            ->assertOk()
            ->assertViewIs('app.all_identitas.show')
            ->assertViewHas('identitas');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_identitas(): void
    {
        $identitas = Identitas::factory()->create();

        $response = $this->get(route('all-identitas.edit', $identitas));

        $response
            ->assertOk()
            ->assertViewIs('app.all_identitas.edit')
            ->assertViewHas('identitas');
    }

    /**
     * @test
     */
    public function it_updates_the_identitas(): void
    {
        $identitas = Identitas::factory()->create();

        $user = User::factory()->create();

        $data = [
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
            'user_id' => $user->id,
        ];

        $response = $this->put(
            route('all-identitas.update', $identitas),
            $data
        );

        $data['id'] = $identitas->id;

        $this->assertDatabaseHas('identitas', $data);

        $response->assertRedirect(route('all-identitas.edit', $identitas));
    }

    /**
     * @test
     */
    public function it_deletes_the_identitas(): void
    {
        $identitas = Identitas::factory()->create();

        $response = $this->delete(route('all-identitas.destroy', $identitas));

        $response->assertRedirect(route('all-identitas.index'));

        $this->assertModelMissing($identitas);
    }
}

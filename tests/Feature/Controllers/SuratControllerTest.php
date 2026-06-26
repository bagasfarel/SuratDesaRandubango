<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Surat;

use App\Models\Pengajuan;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SuratControllerTest extends TestCase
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
    public function it_displays_index_view_with_surats(): void
    {
        $surats = Surat::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('surats.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.surats.index')
            ->assertViewHas('surats');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_surat(): void
    {
        $response = $this->get(route('surats.create'));

        $response->assertOk()->assertViewIs('app.surats.create');
    }

    /**
     * @test
     */
    public function it_stores_the_surat(): void
    {
        $data = Surat::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('surats.store'), $data);

        unset($data['tanggungan']);

        $this->assertDatabaseHas('surats', $data);

        $surat = Surat::latest('id')->first();

        $response->assertRedirect(route('surats.edit', $surat));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_surat(): void
    {
        $surat = Surat::factory()->create();

        $response = $this->get(route('surats.show', $surat));

        $response
            ->assertOk()
            ->assertViewIs('app.surats.show')
            ->assertViewHas('surat');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_surat(): void
    {
        $surat = Surat::factory()->create();

        $response = $this->get(route('surats.edit', $surat));

        $response
            ->assertOk()
            ->assertViewIs('app.surats.edit')
            ->assertViewHas('surat');
    }

    /**
     * @test
     */
    public function it_updates_the_surat(): void
    {
        $surat = Surat::factory()->create();

        $user = User::factory()->create();
        $pengajuan = Pengajuan::factory()->create();

        $data = [
            'keperluan' => $this->faker->text(255),
            'nama_usaha' => $this->faker->text(255),
            'tanggungan' => [],
            'rincian' => $this->faker->text(255),
            'keterangan' => $this->faker->text(255),
            'nama_pejabat' => $this->faker->text(255),
            'jabatan' => $this->faker->text(255),
            'status' => 'menunggu',
            'user_id' => $user->id,
            'pengajuan_id' => $pengajuan->id,
        ];

        $response = $this->put(route('surats.update', $surat), $data);

        unset($data['tanggungan']);

        $data['id'] = $surat->id;

        $this->assertDatabaseHas('surats', $data);

        $response->assertRedirect(route('surats.edit', $surat));
    }

    /**
     * @test
     */
    public function it_deletes_the_surat(): void
    {
        $surat = Surat::factory()->create();

        $response = $this->delete(route('surats.destroy', $surat));

        $response->assertRedirect(route('surats.index'));

        $this->assertModelMissing($surat);
    }
}

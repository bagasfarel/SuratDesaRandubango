<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\JenisPengajuan;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class JenisPengajuanControllerTest extends TestCase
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
    public function it_displays_index_view_with_jenis_pengajuans(): void
    {
        $jenisPengajuans = JenisPengajuan::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('jenis-pengajuans.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.jenis_pengajuans.index')
            ->assertViewHas('jenisPengajuans');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_jenis_pengajuan(): void
    {
        $response = $this->get(route('jenis-pengajuans.create'));

        $response->assertOk()->assertViewIs('app.jenis_pengajuans.create');
    }

    /**
     * @test
     */
    public function it_stores_the_jenis_pengajuan(): void
    {
        $data = JenisPengajuan::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('jenis-pengajuans.store'), $data);

        $this->assertDatabaseHas('jenis_pengajuans', $data);

        $jenisPengajuan = JenisPengajuan::latest('id')->first();

        $response->assertRedirect(
            route('jenis-pengajuans.edit', $jenisPengajuan)
        );
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_jenis_pengajuan(): void
    {
        $jenisPengajuan = JenisPengajuan::factory()->create();

        $response = $this->get(route('jenis-pengajuans.show', $jenisPengajuan));

        $response
            ->assertOk()
            ->assertViewIs('app.jenis_pengajuans.show')
            ->assertViewHas('jenisPengajuan');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_jenis_pengajuan(): void
    {
        $jenisPengajuan = JenisPengajuan::factory()->create();

        $response = $this->get(route('jenis-pengajuans.edit', $jenisPengajuan));

        $response
            ->assertOk()
            ->assertViewIs('app.jenis_pengajuans.edit')
            ->assertViewHas('jenisPengajuan');
    }

    /**
     * @test
     */
    public function it_updates_the_jenis_pengajuan(): void
    {
        $jenisPengajuan = JenisPengajuan::factory()->create();

        $data = [
            'kode' => $this->faker->unique->text(10),
            'nama_pengajuan' => $this->faker->text(100),
            'persyaratan' => $this->faker->text(255),
        ];

        $response = $this->put(
            route('jenis-pengajuans.update', $jenisPengajuan),
            $data
        );

        $data['id'] = $jenisPengajuan->id;

        $this->assertDatabaseHas('jenis_pengajuans', $data);

        $response->assertRedirect(
            route('jenis-pengajuans.edit', $jenisPengajuan)
        );
    }

    /**
     * @test
     */
    public function it_deletes_the_jenis_pengajuan(): void
    {
        $jenisPengajuan = JenisPengajuan::factory()->create();

        $response = $this->delete(
            route('jenis-pengajuans.destroy', $jenisPengajuan)
        );

        $response->assertRedirect(route('jenis-pengajuans.index'));

        $this->assertModelMissing($jenisPengajuan);
    }
}

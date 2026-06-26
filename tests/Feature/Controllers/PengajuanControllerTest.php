<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Pengajuan;

use App\Models\JenisPengajuan;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PengajuanControllerTest extends TestCase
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
    public function it_displays_index_view_with_pengajuans(): void
    {
        $pengajuans = Pengajuan::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('pengajuans.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.pengajuans.index')
            ->assertViewHas('pengajuans');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_pengajuan(): void
    {
        $response = $this->get(route('pengajuans.create'));

        $response->assertOk()->assertViewIs('app.pengajuans.create');
    }

    /**
     * @test
     */
    public function it_stores_the_pengajuan(): void
    {
        $data = Pengajuan::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('pengajuans.store'), $data);

        unset($data['user_id']);
        unset($data['status']);
        unset($data['keterangan']);

        $this->assertDatabaseHas('pengajuans', $data);

        $pengajuan = Pengajuan::latest('id')->first();

        $response->assertRedirect(route('pengajuans.edit', $pengajuan));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_pengajuan(): void
    {
        $pengajuan = Pengajuan::factory()->create();

        $response = $this->get(route('pengajuans.show', $pengajuan));

        $response
            ->assertOk()
            ->assertViewIs('app.pengajuans.show')
            ->assertViewHas('pengajuan');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_pengajuan(): void
    {
        $pengajuan = Pengajuan::factory()->create();

        $response = $this->get(route('pengajuans.edit', $pengajuan));

        $response
            ->assertOk()
            ->assertViewIs('app.pengajuans.edit')
            ->assertViewHas('pengajuan');
    }

    /**
     * @test
     */
    public function it_updates_the_pengajuan(): void
    {
        $pengajuan = Pengajuan::factory()->create();

        $user = User::factory()->create();
        $jenisPengajuan = JenisPengajuan::factory()->create();

        $data = [
            'data' => $this->faker->text(255),
            'keperluan' => $this->faker->text(255),
            'status' => 'menunggu',
            'keterangan' => $this->faker->text(255),
            'user_id' => $user->id,
            'jenis_pengajuan_id' => $jenisPengajuan->id,
        ];

        $response = $this->put(route('pengajuans.update', $pengajuan), $data);

        unset($data['user_id']);
        unset($data['status']);
        unset($data['keterangan']);

        $data['id'] = $pengajuan->id;

        $this->assertDatabaseHas('pengajuans', $data);

        $response->assertRedirect(route('pengajuans.edit', $pengajuan));
    }

    /**
     * @test
     */
    public function it_deletes_the_pengajuan(): void
    {
        $pengajuan = Pengajuan::factory()->create();

        $response = $this->delete(route('pengajuans.destroy', $pengajuan));

        $response->assertRedirect(route('pengajuans.index'));

        $this->assertModelMissing($pengajuan);
    }
}

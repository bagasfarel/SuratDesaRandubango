<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Surat;

use App\Models\Pengajuan;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SuratTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\PermissionsSeeder::class);

        $this->withoutExceptionHandling();
    }

    /**
     * @test
     */
    public function it_gets_surats_list(): void
    {
        $surats = Surat::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.surats.index'));

        $response->assertOk()->assertSee($surats[0]->keperluan);
    }

    /**
     * @test
     */
    public function it_stores_the_surat(): void
    {
        $data = Surat::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.surats.store'), $data);

        unset($data['tanggungan']);

        $this->assertDatabaseHas('surats', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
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

        $response = $this->putJson(route('api.surats.update', $surat), $data);

        unset($data['tanggungan']);

        $data['id'] = $surat->id;

        $this->assertDatabaseHas('surats', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_surat(): void
    {
        $surat = Surat::factory()->create();

        $response = $this->deleteJson(route('api.surats.destroy', $surat));

        $this->assertModelMissing($surat);

        $response->assertNoContent();
    }
}

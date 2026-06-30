<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TanamanKebunTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_tanaman_with_valid_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tanaman.store'), [
            'nama_tanaman' => 'Mawar Merah',
            'jenis' => 'Bunga',
            'umur' => 6,
            'lokasi_penanaman' => 'Taman Depan',
            'jenis_perawatan' => 'Penyiraman rutin',
            'deskripsi' => 'Tanaman hias yang indah',
        ]);

        $response->assertRedirect(route('tanaman.index'));
        $this->assertDatabaseHas('tanaman_kebun', [
            'nama_tanaman' => 'Mawar Merah',
            'jenis' => 'Bunga',
        ]);
    }

    public function test_store_requires_required_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('tanaman.create'))->post(route('tanaman.store'), [
            'jenis' => 'Bunga',
            'umur' => 6,
            'lokasi_penanaman' => 'Taman Depan',
            'jenis_perawatan' => 'Penyiraman rutin',
        ]);

        $response->assertSessionHasErrors(['nama_tanaman']);
        $this->assertDatabaseCount('tanaman_kebun', 0);
    }
}

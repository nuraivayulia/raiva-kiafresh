<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TestimoniTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_testimoni(): void
    {
        $pelanggan = Pelanggan::create([
            'nama' => 'Nadia',
            'no_hp' => '081234567890',
            'alamat' => 'Bandung',
        ]);

        $this->get(route('admin.testimoni.index'))->assertOk();
        $this->get(route('admin.testimoni.create'))->assertOk();
        $this->post(route('admin.testimoni.store'), [
            'pelanggan_id' => $pelanggan->id,
            'ulasan' => 'Pelayanan sangat baik',
            'rating' => 5,
        ])->assertRedirect(route('admin.testimoni.index'));

        $this->assertDatabaseHas('testimonis', [
            'pelanggan_id' => $pelanggan->id,
            'ulasan' => 'Pelayanan sangat baik',
            'rating' => 5,
        ]);
        $this->get(route('admin.testimoni.index'))
            ->assertOk()
            ->assertSee('Nadia')
            ->assertSee('Pelayanan sangat baik');

        $testimoniId = (int) DB::table('testimonis')->value('id');

        $this->get(route('admin.testimoni.edit', $testimoniId))->assertOk();
        $this->put(route('admin.testimoni.update', $testimoniId), [
            'pelanggan_id' => $pelanggan->id,
            'ulasan' => 'Sudah diperbarui',
            'rating' => 4,
        ])->assertRedirect(route('admin.testimoni.index'));

        $this->assertDatabaseHas('testimonis', [
            'id' => $testimoniId,
            'ulasan' => 'Sudah diperbarui',
            'rating' => 4,
        ]);

        $this->delete(route('admin.testimoni.destroy', $testimoniId))
            ->assertRedirect(route('admin.testimoni.index'));
        $this->assertDatabaseMissing('testimonis', ['id' => $testimoniId]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PesananTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_pesanan(): void
    {
        $pelanggan = Pelanggan::create([
            'nama' => 'Nadia',
            'no_hp' => '081234567890',
            'alamat' => 'Bandung',
        ]);
        $layanan = Layanan::create([
            'nama_layanan' => 'Cuci Kering',
            'harga_per_kg' => 7000,
            'estimasi_hari' => 2,
        ]);

        $this->get(route('admin.pesanan.index'))->assertOk();
        $this->get(route('admin.pesanan.create'))->assertOk();
        $this->post(route('admin.pesanan.store'), [
            'pelanggan_id' => $pelanggan->id,
            'layanan_id' => $layanan->id,
            'status_pesanan' => 'Menunggu',
        ])->assertRedirect(route('admin.pesanan.index'));

        $this->assertDatabaseHas('pesanans', [
            'pelanggan_id' => $pelanggan->id,
            'layanan_id' => $layanan->id,
            'status_pesanan' => 'Menunggu',
        ]);

        $pesananId = (int) DB::table('pesanans')->value('id');

        $this->get(route('admin.pesanan.edit', $pesananId))->assertOk();
        $this->put(route('admin.pesanan.update', $pesananId), [
            'pelanggan_id' => $pelanggan->id,
            'layanan_id' => $layanan->id,
            'status_pesanan' => 'Selesai',
        ])->assertRedirect(route('admin.pesanan.index'));

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesananId,
            'status_pesanan' => 'Selesai',
        ]);

        $this->delete(route('admin.pesanan.destroy', $pesananId))
            ->assertRedirect(route('admin.pesanan.index'));
        $this->assertDatabaseMissing('pesanans', ['id' => $pesananId]);
    }

    public function test_guest_home_displays_testimonials_and_recent_orders(): void
    {
        $pelanggan = Pelanggan::create([
            'nama' => 'Nadia',
            'no_hp' => '081234567890',
            'alamat' => 'Bandung',
        ]);
        $layanan = Layanan::create([
            'nama_layanan' => 'Cuci Kering',
            'harga_per_kg' => 7000,
            'estimasi_hari' => 2,
        ]);

        DB::table('testimonis')->insert([
            'pelanggan_id' => $pelanggan->id,
            'ulasan' => 'Hasilnya bersih dan cepat',
            'rating' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Pesanan::create([
            'pelanggan_id' => $pelanggan->id,
            'layanan_id' => $layanan->id,
            'status_pesanan' => 'Proses',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Kia Fresh Laundry Logo')
            ->assertSee('Hasilnya bersih dan cepat')
            ->assertSee('Cuci Kering')
            ->assertSee('Proses');

        $this->get(route('guest.home'))
            ->assertOk()
            ->assertSee('Hasilnya bersih dan cepat')
            ->assertSee('Cuci Kering');
    }
}

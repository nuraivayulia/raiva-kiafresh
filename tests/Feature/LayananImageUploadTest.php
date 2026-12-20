<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LayananImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_multiple_layanan_images_and_guest_can_view_them(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)->post(route('admin.layanan.store'), [
            'nama_layanan' => 'Cuci Premium',
            'harga_per_kg' => 10000,
            'estimasi_hari' => 2,
            'images' => [
                UploadedFile::fake()->image('depan.jpg'),
                UploadedFile::fake()->image('belakang.png'),
            ],
        ])->assertRedirect(route('admin.layanan.index'));

        $layanan = Layanan::with('images')->where('nama_layanan', 'Cuci Premium')->firstOrFail();

        $this->assertCount(2, $layanan->images);
        foreach ($layanan->images as $image) {
            Storage::disk('public')->assertExists($image->image_path);
        }

        $this->actingAs($admin)
            ->get(route('admin.layanan.edit', $layanan))
            ->assertOk()
            ->assertSee(asset('storage/'.$layanan->images[0]->image_path));

        $this->put(route('admin.layanan.update', $layanan), [
            'nama_layanan' => $layanan->nama_layanan,
            'harga_per_kg' => $layanan->harga_per_kg,
            'estimasi_hari' => $layanan->estimasi_hari,
            'images' => [UploadedFile::fake()->image('detail.jpg')],
        ])->assertRedirect(route('admin.layanan.index'));

        $layanan->load('images');
        $this->assertCount(3, $layanan->images);
        foreach ($layanan->images as $image) {
            Storage::disk('public')->assertExists($image->image_path);
        }

        $guestPage = $this->get(route('home'))
            ->assertOk()
            ->assertSee('Cuci Premium');

        foreach ($layanan->images as $image) {
            $guestPage->assertSee(asset('storage/'.$image->image_path));
        }
    }

    public function test_admin_can_delete_one_layanan_image_and_its_stored_file(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'Admin']);
        $layanan = Layanan::create([
            'nama_layanan' => 'Cuci Reguler',
            'harga_per_kg' => 7000,
            'estimasi_hari' => 3,
        ]);
        $imagePath = 'products/selected.jpg';
        $retainedImagePath = 'products/retained.jpg';
        Storage::disk('public')->put($imagePath, 'selected image');
        Storage::disk('public')->put($retainedImagePath, 'retained image');
        $image = $layanan->images()->create(['image_path' => $imagePath]);
        $retainedImage = $layanan->images()->create(['image_path' => $retainedImagePath]);

        $this->actingAs($admin)
            ->from(route('admin.layanan.edit', $layanan))
            ->delete(route('admin.layanan.images.destroy', [$layanan, $image]))
            ->assertRedirect(route('admin.layanan.edit', $layanan));

        $this->assertDatabaseMissing('layanan_images', ['id' => $image->id]);
        $this->assertDatabaseHas('layanan_images', ['id' => $retainedImage->id]);
        Storage::disk('public')->assertMissing($imagePath);
        Storage::disk('public')->assertExists($retainedImagePath);
    }

    public function test_admin_cannot_delete_an_image_belonging_to_another_layanan(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'Admin']);
        $layanan = Layanan::create([
            'nama_layanan' => 'Cuci Reguler',
            'harga_per_kg' => 7000,
            'estimasi_hari' => 3,
        ]);
        $otherLayanan = Layanan::create([
            'nama_layanan' => 'Cuci Express',
            'harga_per_kg' => 12000,
            'estimasi_hari' => 1,
        ]);
        $imagePath = 'products/other-service.jpg';
        Storage::disk('public')->put($imagePath, 'image');
        $image = $otherLayanan->images()->create(['image_path' => $imagePath]);

        $this->actingAs($admin)
            ->delete(route('admin.layanan.images.destroy', [$layanan, $image]))
            ->assertNotFound();

        $this->assertDatabaseHas('layanan_images', ['id' => $image->id]);
        Storage::disk('public')->assertExists($imagePath);
    }

    public function test_admin_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)->post(route('admin.layanan.store'), [
            'nama_layanan' => 'Cuci Kiloan',
            'harga_per_kg' => 7000,
            'estimasi_hari' => 2,
            'images' => [UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain')],
        ])->assertSessionHasErrors([
            'images.0' => 'Setiap file harus berupa gambar.',
        ]);

        $this->assertDatabaseMissing('layanan', ['nama_layanan' => 'Cuci Kiloan']);
        Storage::disk('public')->assertDirectoryEmpty('products');
    }

    public function test_admin_upload_rejects_images_larger_than_two_megabytes(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)->post(route('admin.layanan.store'), [
            'nama_layanan' => 'Cuci Kiloan',
            'harga_per_kg' => 7000,
            'estimasi_hari' => 2,
            'images' => [UploadedFile::fake()->image('oversized.jpg')->size(2049)],
        ])->assertSessionHasErrors([
            'images.0' => 'Ukuran setiap gambar maksimal 2 MB.',
        ]);

        $this->assertDatabaseMissing('layanan', ['nama_layanan' => 'Cuci Kiloan']);
        Storage::disk('public')->assertDirectoryEmpty('products');
    }
}

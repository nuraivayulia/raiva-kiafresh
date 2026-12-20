<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_replace_profile_photo_and_old_file_is_removed(): void
    {
        Storage::fake('public');
        $previousPhoto = 'profile-photos/previous.jpg';
        Storage::disk('public')->put($previousPhoto, 'previous photo');
        $user = User::factory()->create([
            'profile_photo' => $previousPhoto,
            'role' => 'Admin',
        ]);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee(asset('storage/'.$previousPhoto));

        $this->put(route('profile.update'), [
            'profile_photo' => UploadedFile::fake()->image('new-photo.jpg'),
        ])->assertRedirect(route('profile.edit'));

        $newPhoto = $user->fresh()->profile_photo;

        $this->assertNotSame($previousPhoto, $newPhoto);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'profile_photo' => $newPhoto,
        ]);
        Storage::disk('public')->assertExists($newPhoto);
        Storage::disk('public')->assertMissing($previousPhoto);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(asset('storage/'.$newPhoto));
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(asset('storage/'.$newPhoto));
    }

    public function test_profile_photo_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'profile_photo' => UploadedFile::fake()->create('avatar.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors([
            'profile_photo' => 'Foto profil harus berupa gambar.',
        ]);

        $this->assertNull($user->fresh()->profile_photo);
        Storage::disk('public')->assertDirectoryEmpty('profile-photos');
    }

    public function test_profile_photo_upload_rejects_images_larger_than_two_megabytes(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'profile_photo' => UploadedFile::fake()->image('oversized.jpg')->size(2049),
        ])->assertSessionHasErrors([
            'profile_photo' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $this->assertNull($user->fresh()->profile_photo);
        Storage::disk('public')->assertDirectoryEmpty('profile-photos');
    }

    public function test_profile_page_redirects_unauthenticated_users_to_login(): void
    {
        $this->get(route('profile.edit'))
            ->assertRedirect(route('auth'));

        $this->put(route('profile.update'))
            ->assertRedirect(route('auth'));
    }

    public function test_profile_and_navigation_use_a_default_avatar_when_no_photo_exists(): void
    {
        $user = User::factory()->create();
        $defaultAvatar = asset('assets admin/images/avatar/avatar-1.jpg');

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee($defaultAvatar);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($defaultAvatar);
    }
}

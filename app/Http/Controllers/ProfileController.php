<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'profile_photo' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'extensions:jpeg,jpg,png,webp', 'max:2048'],
        ], [
            'profile_photo.image' => 'Foto profil harus berupa gambar.',
            'profile_photo.mimes' => 'Foto profil harus berformat JPEG, PNG, JPG, atau WEBP.',
            'profile_photo.extensions' => 'Ekstensi foto profil harus JPEG, PNG, JPG, atau WEBP.',
            'profile_photo.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $previousPhoto = $user->profile_photo;
        $newPhoto = $request->file('profile_photo')->store('profile-photos', 'public');

        if ($newPhoto === false) {
            throw new \RuntimeException('Foto profil gagal disimpan.');
        }

        $user->update(['profile_photo' => $newPhoto]);

        if ($previousPhoto !== null) {
            Storage::disk('public')->delete($previousPhoto);
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Foto profil berhasil diperbarui.');
    }
}

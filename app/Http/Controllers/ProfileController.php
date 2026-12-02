<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage; // <-- WAJIB: Import Storage
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update the user's profile media (Avatar or Cover).
     */
    public function updateMedia(Request $request): RedirectResponse
    {
        // 1. Validasi Input
        $request->validate([
            'media_type' => ['required', 'in:avatar,cover'],
            'file' => ['required', 'image', 'max:2048'], // Max 2MB, harus gambar
        ]);

        $user = $request->user();
        $mediaType = $request->media_type;
        $columnName = $mediaType . '_path';

        // 2. Simpan File Baru
        // Folder penyimpanan akan menjadi: storage/app/public/avatars atau storage/app/public/covers
        $path = $request->file('file')->store($mediaType . 's', 'public');

        // 3. Hapus File Lama (Opsional, untuk menghemat ruang)
        if ($user->$columnName && Storage::disk('public')->exists($user->$columnName)) {
            Storage::disk('public')->delete($user->$columnName);
        }

        // 4. Update Path Baru di Database
        $user->forceFill([$columnName => $path])->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }


    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Hapus path media dari storage sebelum menghapus user
        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }
        if ($user->cover_path) {
            Storage::disk('public')->delete($user->cover_path);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
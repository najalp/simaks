<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function updateMedia(Request $request)
    {
        $request->validate([
            'media_type' => 'required|in:avatar,cover',
            'file'       => 'required|image|max:2048',
        ]);

        $user = Auth::user();

        $field = $request->media_type === 'avatar' ? 'avatar_path' : 'cover_path';

        if ($user->$field && Storage::disk('public')->exists($user->$field)) {
            Storage::disk('public')->delete($user->$field);
        }

        $path = $request->file('file')->store('profile', 'public');

        $user->update([$field => $path]);

        return redirect()->back()->with('status', 'profile-updated');
    }
}

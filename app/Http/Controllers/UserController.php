<?php

namespace App\Http\Controllers;

use App\Models\ProfilePicture;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Inertia\Inertia;

class UserController extends Controller
{
    public function profile(User $user)
    {
        $profile = User::where('id', $user->id)->firstOrFail();

        $pictures = ProfilePicture::where('user_id', $user->id)->get()->map(function (ProfilePicture $picture) {
            $picture->path = Storage::disk('public')->url($picture->path);
            return $picture;
        });

        return Inertia::render('Profile', [
            'profile' => $profile,
            'pictures' => $pictures,
        ]);
    }

    public function uploadPicture(User $user)
    {
        $validated = request()->validate([
            'file' => ['required', File::types(['png', 'jpeg', 'jpg'])],
        ], [
            'file.required' => 'Selecteer een bestand om te uploaden.',
            'file.types' => 'Het bestand moet van het type png, jpeg of jpg zijn.',
        ]);

        $file = $validated['file'];
        $path = $file->store('profile_pictures', 'public');

        ProfilePicture::create([
            'user_id' => $user->id,
            'path' => $path,
            'uploaded_at' => now(),
        ]);

        return back()->with('success', 'foto is opgeslagen.');
    }
}

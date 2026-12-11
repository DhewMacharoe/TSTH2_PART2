<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Services\FilebaseStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $permintaan): View
    {
        return view('profil.edit', [
            'user' => $permintaan->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $permintaan): RedirectResponse
    {
        $user      = $permintaan->user();
        $validated = $permintaan->validated();

        $user->fill([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $oldPhoto = $user->profile_photo;

        if ($permintaan->hasFile('profile_photo')) {
            if (FilebaseStorage::isConfigured()) {
                if ($oldPhoto && FilebaseStorage::isFilebaseReference($oldPhoto)) {
                    FilebaseStorage::delete($oldPhoto);
                }
                $user->profile_photo = FilebaseStorage::upload($permintaan->file('profile_photo'), 'logbook/profile-photos');
            } else {
                $user->profile_photo = $permintaan->file('profile_photo')->store('profile-photos', 'public');
                if ($oldPhoto && !FilebaseStorage::isFilebaseReference($oldPhoto) && Storage::disk('public')->exists($oldPhoto)) {
                    Storage::disk('public')->delete($oldPhoto);
                }
            }
        } elseif ($permintaan->boolean('remove_profile_photo') && !empty($oldPhoto)) {
            if (FilebaseStorage::isFilebaseReference($oldPhoto)) {
                FilebaseStorage::delete($oldPhoto);
            } elseif (Storage::disk('public')->exists($oldPhoto)) {
                Storage::disk('public')->delete($oldPhoto);
            }
            $user->profile_photo = null;
        }

        $user->save();

        return Redirect::route('profil.edit')->with('status', 'profil-updated');
    }

    public function destroy(Request $permintaan): RedirectResponse
    {
        $permintaan->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $permintaan->user();

        Auth::logout();

        $user->delete();

        $permintaan->session()->invalidate();
        $permintaan->session()->regenerateToken();

        return Redirect::to('/');
    }
}

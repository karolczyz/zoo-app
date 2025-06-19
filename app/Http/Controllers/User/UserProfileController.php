<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\ProfileUpdateRequest;
use App\Http\Requests\User\PasswordUpdateRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\User\AvatarUpdateRequest;

class UserProfileController extends Controller
{
    public function edit()
    {
        return view('panels.user.profile.edit');
    }

    public function update(ProfileUpdateRequest $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $validatedData = $request->validated();

        $updated = $user->update($validatedData);

        if ($updated) {
            return redirect()
                ->route('user.profile.edit')
                ->with('success', 'Profil został zaktualizowany pomyślnie.');
        } else {
            return redirect()
                ->route('user.profile.edit')
                ->withErrors(['error','Nie udało się zaktualizować profilu.']);
        }
    }

    public function updatePassword(PasswordUpdateRequest $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $validated = $request->validated();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Podane hasło jest nieprawidłowe.']);
        }

        $updated = $user->update([
            'password' => Hash::make($validated['password'])
        ]);

        if ($updated) {
            return redirect()
                ->route('user.profile.edit')
                ->with('success', 'Hasło zostało zmienione pomyślnie.');
        } else {
            return redirect()
                ->route('user.profile.edit')
                ->withErrors(['error','Nie udało się zmienić hasła.']);
        }
    }

    public function updateAvatar(AvatarUpdateRequest $request)
    {

        $user = Auth::user();

        if ($user->avatar) {
            Storage::delete('public/' . $user->avatar);
        }

        $avatarPath = $request->file('avatar')->store('avatars', 'public');
        $user->avatar = str_replace('public/', '', $avatarPath);
        $user->save();

        return redirect()
            ->route('user.profile.edit')
            ->with('success', 'Zdjęcie profilowe zostało zaktualizowane pomyślnie.');
    }

    public function deleteAvatar()
    {
        $user = Auth::user();

        if ($user->avatar) {
            Storage::delete('public/' . $user->avatar);
            $user->avatar = null;
            $user->save();
        }

        return redirect()
            ->route('user.profile.edit')
            ->with('success', 'Zdjęcie profilowe zostało usunięte.');
    }
}

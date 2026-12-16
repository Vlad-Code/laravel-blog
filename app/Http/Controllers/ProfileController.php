<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Requests\UserDataRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        return view('profile.index', compact('user'));
    }

    public function updatePersonalData(UserDataRequest $request)
    {

        $validated = $request->validated();
        $user = auth()->user();

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');

            $validated['avatar'] = $path;
        }

        $user->update($validated);

        return back()->with('status', 'Ваши данные успешно изменены');
    }

    public function deleteAvatar()
    {

        $user = auth()->user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->update(['avatar' => null]);

        return back()->with('status', 'Аватар успешно удален');
    }

    public function updatePassword(PasswordUpdateRequest $request)
    {
        auth()->user()->update(['password' => $request->password]);
        return back()->with('password_status', 'Новый пароль установлен!');
    }
}

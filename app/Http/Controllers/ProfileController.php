<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserDataRequest;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        return view('profile.index', compact('user'));
    }

    public function updatePersonalData(UserDataRequest $request)
    {
        auth()->user()->update($request->validated());

        return back()->with('status', 'Ваши данные успешно изменены');
    }
}

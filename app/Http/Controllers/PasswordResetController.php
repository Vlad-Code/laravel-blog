<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordResetController extends Controller
{
    public function sendResetLinkEmail(Request $request)
    {
          $status = Password::sendResetLink($request->only('email'));


        if ($status === Password::RESET_LINK_SENT) {
              return back()->with('status', __($status));
          }

          return back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
    }
}

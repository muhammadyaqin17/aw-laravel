<?php

namespace App\Actions\Auth;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowResetPasswordAction
{
    use AsAction;

    public function asController(Request $request): View
    {
        // Kita perlu passing $request agar view bisa mengambil 'token' dan 'email' dari URL
        return view('auth.reset-password', ['request' => $request]);
    }
}

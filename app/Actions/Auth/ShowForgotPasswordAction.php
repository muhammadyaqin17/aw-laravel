<?php

namespace App\Actions\Auth;

use Illuminate\View\View;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowForgotPasswordAction
{
    use AsAction;

    /**
     * Display the password reset link request view.
     */
    public function asController(): View
    {
        return view('auth.forgot-password');
    }
}

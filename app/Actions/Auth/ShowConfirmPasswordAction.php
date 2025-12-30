<?php

namespace App\Actions\Auth;

use Lorisleiva\Actions\Concerns\AsAction;

class ShowConfirmPasswordAction
{
    use AsAction;

    public function asController()
    {
        return view('auth.confirm-password');
    }
}

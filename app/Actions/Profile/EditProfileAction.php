<?php

namespace App\Actions\Profile;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Lorisleiva\Actions\Concerns\AsAction;

class EditProfileAction
{
    use AsAction;

    /**
     * Display the user's profile form.
     */
    public function asController(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }
}

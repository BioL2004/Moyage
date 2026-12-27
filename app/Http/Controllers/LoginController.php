<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Illuminate\Support\Facades\Cookie;

class LoginController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate(
            [
                'user'     => ['required', 'string'],
                'password' => ['required', 'string'],
                'remember' => ['nullable'],
            ],
            [
                'user.required'     => 'Bitte gib deinen Benutzernamen ein.',
                'password.required' => 'Bitte gib dein Passwort ein.',
            ]
        );

        $credentials = [
            'name'     => trim($data['user']),
            'password' => $data['password'],
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('user'))
                ->with('login_error', 'Benutzername oder Passwort falsch.');
        }

        $request->session()->regenerate();

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user) {
            $settings = [
                'darkmode' => (bool) $user->profile?->darkmode ?? false,
                'font'     => $user->profile?->font ?? 'Outfit',
                'is_business' => (bool) $user->profile?->is_business ?? false,
            ];

            Cookie::queue('moyage_settings', json_encode($settings), 525600);
        }

        if ($user && ! $user->hasVerifiedEmail()) {
            return redirect()->route('moyage')
                ->with('verify_warning', 'Bitte verifiziere erst deine E-Mail-Adresse.');
        }

        return redirect()->route('moyage');
    }
}

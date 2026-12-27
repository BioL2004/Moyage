<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\RedirectResponse;

class RegistrationController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate(
            [
                'user' => ['required', 'string', 'max:255', Rule::unique('users', 'name')],
                'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
                'password' => ['required', 'string', 'min:8', 'same:whd_password'],
                'whd_password' => ['required', 'string'],
            ],
            [
                'user.required' => 'Bitte einen Usernamen angeben.',
                'user.unique' => 'Der Username existiert bereits.',
                'email.email' => 'Bitte eine gültige E-Mail angeben.',
                'email.unique' => 'Diese E-Mail ist bereits vergeben.',
                'password.required' => 'Bitte ein Passwort angeben.',
                'password.same' => 'Die Passwörter stimmen nicht überein.',
            ]
        );

        $user = User::create([
            'name' => trim($data['user']),
            'email' => strtolower(trim($data['email'])),
            'password' => $data['password'],
        ]);

        // 3. Sofort einloggen
        Auth::login($user);

        // 4. Verifizierungs-Email senden (Laravel Standard)
        $user->sendEmailVerificationNotification();

        // 5. Weiterleitung zur Homepage (fest definierte Route!)
        return redirect()->route('moyage')->with('status', 'Account erstellt! Bitte bestätige deine E-Mail-Adresse.');
    }
}

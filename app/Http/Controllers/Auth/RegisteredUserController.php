<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'username' => ['required', 'string', 'lowercase', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        // dd($request->role_id);
        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id, // Par défaut, attribuer le rôle "Client" (id = 2)
        ]);

        event(new Registered($user));

        Auth::login($user);
            // 🚫 bloqué ?
        if ($user->is_blocked) {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Votre compte est bloqué'
            ]);
        }
        if ($user->role->nom_role === 'Client') {
            return redirect()->intended('/client/dashboard');
        }

        if ($user->role->nom_role === 'Particulier') {
            return redirect()->intended('/particulier/dashboard');
        }

        // fallback obligatoire
        return redirect()->intended('/welcome');
    }
}

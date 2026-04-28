<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // 🚫 bloqué ?
        if ($user->is_blocked) {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Votre compte est bloqué'
            ]);
        }

        // 🎯 Redirection selon rôle
        // dd($user->role->nom_role);
        switch ($user->role->nom_role) {

            case 'Admin':
                return redirect()->intended('/admin/dashboard');

            case 'Client':
                return redirect()->intended('/client/dashboard');

            case 'Particulier':
                return redirect()->intended('/particulier/dashboard');

        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'sona' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ], [
            'sona.required' => 'Le Sona est obligatoire.',
            'sona.max' => 'Le Sona ne doit pas dépasser 50 caractères.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        // Les comptes désactivés ne peuvent pas se connecter
        if (Auth::attempt([...$credentials, 'is_active' => true], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        // Mot de passe correct mais compte désactivé : message précis
        $user = User::where('sona', $credentials['sona'])->first();

        $message = ($user && ! $user->is_active && Hash::check($credentials['password'], $user->password))
            ? 'Ce compte est désactivé. Contactez un administrateur.'
            : 'Sona ou mot de passe incorrect.';

        return back()
            ->withErrors(['login' => $message])
            ->onlyInput('sona');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
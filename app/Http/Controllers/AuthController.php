<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            $role = Auth::user()->role;
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($role === 'tuteur') {
                return redirect()->route('tutor.dashboard');
            } else {
                return redirect()->route('dashboard');
            }
        }

        return back()
            ->withErrors(['email' => 'Email ou mot de passe incorrect.'])
            ->withInput($request->only('email'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email'       => 'required|email|unique:utilisateurs,email|regex:/@esb\.tn$/i',
            'password'    => 'required|string|min:8|confirmed',
            'role'        => ['required', Rule::in(['tutoré', 'tuteur'])],
        ], [
            'nom_complet.required' => 'Le nom complet est obligatoire.',
            'email.required'       => 'L\'adresse email est obligatoire.',
            'email.unique'         => 'Cet email est déjà utilisé.',
            'email.regex'          => 'Seuls les emails @esb.tn sont autorisés.',
            'password.required'    => 'Le mot de passe est obligatoire.',
            'password.min'         => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed'   => 'Les mots de passe ne correspondent pas.',
            'role.required'        => 'Le rôle est obligatoire.',
        ]);

        $user = Utilisateur::create([
            'nom_complet' => $request->nom_complet,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'role'        => $request->role,
        ]);

        Auth::login($user);

        if ($user->role === 'tuteur') {
            return redirect()->route('tutor.dashboard');
        } else {
            return redirect()->route('dashboard');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

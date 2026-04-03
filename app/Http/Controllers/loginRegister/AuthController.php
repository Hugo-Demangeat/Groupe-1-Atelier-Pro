<?php

namespace App\Http\Controllers\loginRegister;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Afficher le formulaire de Login
    public function afficherLogin()
    {
        return view('authentification.login');
    }

    // Vérification des identifiants
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request)) {
            $user = Auth::user();

            // Vérifie si le compte est actif
            if (!$user->actif) {
                Auth::logout();
                return back()->with('error', 'Votre compte n\'est pas encore activé par un administrateur.');
            }

            $request->session()->regenerate();
            return redirect()->intended(route('accueil'))->with('success', 'Connexion réussie !');
        }

        return back()->with('error', 'Identifiants incorrects.')->onlyInput('email');
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Vous avez été déconnecté.');
    }

    // Formulaire d’inscription
    public function afficherRegister()
    {
        return view('authentification.register');
    }

    // Création du compte
    public function register(Request $request)
    {
        $infoCompte = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'unique:users,email'],
            'password'              => ['required', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name'      => $infoCompte['name'],
            'email'     => $infoCompte['email'],
            'password'  => Hash::make($infoCompte['password']),
            'actif' => false,
            'permission' => "etudiant",
            'admin' => false,
        ]);

        return redirect()->route('login')
                         ->with('success', 'Compte créé avec succès. En attente d’activation par un administrateur.');
    }
}
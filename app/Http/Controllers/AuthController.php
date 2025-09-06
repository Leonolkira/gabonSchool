<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password;
use App\Rules\StrongPassword;

class AuthController extends Controller
{
    /**
     * Affiche le formulaire d'inscription
     */
    public function showSignUp(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.register');
    }

    /**
     * Traite l'inscription d'un nouvel utilisateur
     */
    public function signUp(Request $request): RedirectResponse
    {

        $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => [
                    'required',
                    'confirmed',
                    Password::min(8)
                        ->letters()      // Au moins une lettre
                        ->mixedCase()    // Au moins une majuscule et une minuscule
                        ->numbers()      // Au moins un chiffre
                        // ->symbols()      // (optionnel) au moins un caractère spécial
                        ->uncompromised()
                ],
            ],
            [
                'name.required' => 'Le nom est obligatoire.',
                'email.required' => 'L\'email est obligatoire.',
                'email.unique' => 'Cet email est déjà utilisé.',
                'password.required' => 'Le mot de passe est obligatoire.',
                'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
                'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
                'password.letters' => 'Le mot de passe doit contenir au moins une lettre.',
                'password.mixed' => 'Le mot de passe doit contenir au moins une majuscule et une minuscule.',
                'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
                'password.symbols' => 'Le mot de passe doit contenir au moins un caractère spécial.',
                'password.uncompromised' => 'Ce mot de passe est trop courant ou compromis, veuillez en choisir un autre.',
            ]
        );

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Bien hashé
            'role' => 'student', // Rôle par défaut
            'is_active' => true,
        ]);

        return redirect()->route('login')
            ->with('success', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');

    }

    /**
     * Affiche le formulaire de connexion
     */
    public function showFormLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Traite la connexion de l'utilisateur
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        // Authentification gérée par LoginRequest
        $request->authenticate();

        // Régénérer la session pour la sécurité
        $request->session()->regenerate();

        // NOUVEAU : Gérer last_login et vérification is_active
        $this->handleUserLoginChecks();

        // Redirection selon le rôle
        return $this->redirectByRole(Auth::user())
            ->with('success', 'Connexion réussie !');
    }

    private function handleUserLoginChecks(): void
    {
        $user = Auth::user();

        // Vérifier si l'utilisateur est actif
        if (!$user->is_active) {
            \Log::warning("Tentative de connexion d'un utilisateur inactif", ['user_id' => $user->id]);
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Votre compte a été désactivé. Contactez l\'administrateur.',
            ]);
        }

        // Mettre à jour last_login de manière optimisée
        $user->recordLogin();
    }

    /**
     * Redirige l'utilisateur selon son rôle
     * 
     * @param User $user
     * @return RedirectResponse
     */
    /**
     * Redirection selon le type d'utilisateur
     */
    protected function redirectByRole($user): RedirectResponse
    {
        // Vérifier d'abord si user_type existe dans votre table users
        switch ($user->role ?? 'default') {
            case 'student':
                return redirect()->route('student.dashboard');

            case 'teacher':
                return redirect()->route('teacher.dashboard');

            case 'school_admin':
                // Rediriger vers le dashboard de l'école spécifique
                return redirect()->route('schooladmin.dashboard', ['school' => $user->school_id]);

            case 'parent':
                return redirect()->route('parent.dashboard');

            case 'super_admin':
                return redirect()->route('admin.dashboard');

            default:
                // Si pas de user_type, utiliser votre logique existante
                // Ou redirection par défaut
                return redirect()->intended('dashboard');
        }
    }


    /**
     * Déconnecte l'utilisateur
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Invalider la session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Vous avez été déconnecté avec succès.');
    }



}
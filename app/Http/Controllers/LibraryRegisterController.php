<?php

namespace App\Http\Controllers;

use App\Models\Library;
use App\Models\User;
use App\Models\Salle;
use App\Models\Etagere;
use App\Models\Tiroir;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LibraryRegisterController extends Controller
{
    /**
     * Affiche le formulaire d'inscription d'une bibliothèque.
     */
    public function create()
    {
        return view('libraries.register');
    }

    /**
     * Traite l'inscription d'une nouvelle bibliothèque et crée
     * automatiquement le gestionnaire principal associé.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:libraries,email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Enregistrer la bibliothèque
        $library = Library::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Créer le gestionnaire principal correspondant
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'], // sera hashé via casts('password' => 'hashed')
            'role' => 'gestionnaire_principal',
            'bibliotheque_id' => $library->id,
        ]);

        // Valider l'email pour permettre un accès direct (si souhaité)
        $user->email_verified_at = now();
        $user->save();

        // Provisionner des données de base pour éviter des listes vides
        // 1) Quelques catégories
        $defaultCategories = ['Général', 'Science', 'Littérature', 'Histoire'];
        foreach ($defaultCategories as $catName) {
            Category::firstOrCreate([
                'name' => $catName,
                'bibliotheque_id' => $library->id,
            ]);
        }

        // 2) Une salle par défaut, avec une étagère et un tiroir
        $salle = Salle::create([
            'name' => 'Salle principale',
            'bibliotheque_id' => $library->id,
        ]);
        $etagere = Etagere::create([
            'name' => 'Étagère 1',
            'salle_id' => $salle->id,
        ]);
        Tiroir::create([
            'name' => 'Tiroir 1',
            'etagere_id' => $etagere->id,
        ]);

        // Connexion automatique
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}



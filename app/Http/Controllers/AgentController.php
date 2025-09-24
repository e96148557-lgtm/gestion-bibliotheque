<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Library;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AgentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $agents = User::with('library')
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->orderByDesc('created_at')
            ->paginate(10);
        return view('agents.index', compact('agents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Limiter à la bibliothèque courante
        $libraries = Library::where('id', auth()->user()->bibliotheque_id)->get();
        return view('agents.create', compact('libraries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => 'required|in:gestionnaire_principal,charge_enregistrement,charge_emprunts,agent',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'bibliotheque_id' => auth()->user()->bibliotheque_id,
        ]);

        return redirect()->route('agents.index')->with('success', 'Agent créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $agent)
    {
        if ($agent->bibliotheque_id !== auth()->user()->bibliotheque_id) {
            abort(403);
        }
        $agent->load('library');
        return view('agents.show', compact('agent'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $agent)
    {
        if ($agent->bibliotheque_id !== auth()->user()->bibliotheque_id) {
            abort(403);
        }
        $libraries = Library::where('id', auth()->user()->bibliotheque_id)->get();
        return view('agents.edit', compact('agent', 'libraries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $agent)
    {
        if ($agent->bibliotheque_id !== auth()->user()->bibliotheque_id) {
            abort(403);
        }
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $agent->id,
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => 'required|in:gestionnaire_principal,charge_enregistrement,charge_emprunts,agent',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'bibliotheque_id' => auth()->user()->bibliotheque_id,
        ];

        // Mettre à jour le mot de passe seulement s'il est fourni
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $agent->update($data);

        return redirect()->route('agents.show', $agent)->with('success', 'Agent mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $agent)
    {
        if ($agent->bibliotheque_id !== auth()->user()->bibliotheque_id) {
            abort(403);
        }
        // Empêcher la suppression de son propre compte
        if ($agent->id === auth()->id()) {
            return redirect()->route('agents.index')->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $agent->delete();

        return redirect()->route('agents.index')->with('success', 'Agent supprimé avec succès.');
    }
}





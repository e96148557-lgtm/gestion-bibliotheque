<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $salles = Salle::with('library')
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->orderByDesc('created_at')
            ->paginate(10);
        return view('salles.index', compact('salles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('salles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Salle::create([
            'name' => $request->name,
            'bibliotheque_id' => auth()->user()->bibliotheque_id,
        ]);

        return redirect()->route('salles.index')->with('success', 'Salle créée avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $salle = Salle::with(['library', 'etageres'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        return view('salles.show', compact('salle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $salle = Salle::where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        return view('salles.edit', compact('salle'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $salle = Salle::where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $salle->update([
            'name' => $request->name,
        ]);

        return redirect()->route('salles.index')->with('success', 'Salle mise à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $salle = Salle::where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        $salle->delete();

        return redirect()->route('salles.index')->with('success', 'Salle supprimée avec succès');
    }
}

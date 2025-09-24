<?php

namespace App\Http\Controllers;

use App\Models\Etagere;
use Illuminate\Http\Request;

class EtagereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etageres = Etagere::with(['salle', 'salle.library'])
            ->whereHas('salle', function($q) {
                $q->where('bibliotheque_id', auth()->user()->bibliotheque_id);
            })
            ->orderByDesc('created_at')
            ->paginate(10);
        return view('etageres.index', compact('etageres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $salles = \App\Models\Salle::where('bibliotheque_id', auth()->user()->bibliotheque_id)->get();
        return view('etageres.create', compact('salles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'salle_id' => 'required|exists:salles,id',
        ]);

        // Vérifier que la salle appartient à la bibliothèque courante
        $request->merge(['bibliotheque_id' => auth()->user()->bibliotheque_id]);
        Etagere::create($request->all());

        return redirect()->route('etageres.index')->with('success', 'Étagère créée avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $etagere = Etagere::with(['salle', 'tiroirs'])
            ->whereHas('salle', function($q) {
                $q->where('bibliotheque_id', auth()->user()->bibliotheque_id);
            })
            ->findOrFail($id);
        return view('etageres.show', compact('etagere'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $etagere = Etagere::whereHas('salle', function($q) {
                $q->where('bibliotheque_id', auth()->user()->bibliotheque_id);
            })
            ->findOrFail($id);
        return view('etageres.edit', compact('etagere'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $etagere = Etagere::whereHas('salle', function($q) {
                $q->where('bibliotheque_id', auth()->user()->bibliotheque_id);
            })
            ->findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'salle_id' => 'required|exists:salles,id',
        ]);

        $etagere->update([
            'name' => $request->name,
            'salle_id' => $request->salle_id,
        ]);

        return redirect()->route('etageres.index')->with('success', 'Étagère mise à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $etagere = Etagere::whereHas('salle', function($q) {
                $q->where('bibliotheque_id', auth()->user()->bibliotheque_id);
            })
            ->findOrFail($id);
        $etagere->delete();

        return redirect()->route('etageres.index')->with('success', 'Étagère supprimée avec succès');
    }
}

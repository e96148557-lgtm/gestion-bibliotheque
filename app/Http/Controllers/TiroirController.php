<?php

namespace App\Http\Controllers;

use App\Models\Tiroir;
use Illuminate\Http\Request;

class TiroirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tiroirs = Tiroir::with(['etagere', 'etagere.salle'])
            ->whereHas('etagere.salle', function($q) {
                $q->where('bibliotheque_id', auth()->user()->bibliotheque_id);
            })
            ->orderByDesc('created_at')
            ->paginate(10);
        return view('tiroirs.index', compact('tiroirs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $salles = \App\Models\Salle::where('bibliotheque_id', auth()->user()->bibliotheque_id)->get();
        $etageres = \App\Models\Etagere::whereIn('salle_id', $salles->pluck('id'))->get();
        return view('tiroirs.create', compact('etageres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'etagere_id' => 'required|exists:etageres,id',
        ]);

        Tiroir::create($request->all());

        return redirect()->route('tiroirs.index')->with('success', 'Tiroir créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tiroir = Tiroir::with(['etagere', 'etagere.salle'])
            ->whereHas('etagere.salle', function($q) {
                $q->where('bibliotheque_id', auth()->user()->bibliotheque_id);
            })
            ->findOrFail($id);
        return view('tiroirs.show', compact('tiroir'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tiroir = Tiroir::whereHas('etagere.salle', function($q) {
                $q->where('bibliotheque_id', auth()->user()->bibliotheque_id);
            })
            ->findOrFail($id);
        return view('tiroirs.edit', compact('tiroir'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tiroir = Tiroir::whereHas('etagere.salle', function($q) {
                $q->where('bibliotheque_id', auth()->user()->bibliotheque_id);
            })
            ->findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'etagere_id' => 'required|exists:etageres,id',
        ]);

        $tiroir->update([
            'name' => $request->name,
            'etagere_id' => $request->etagere_id,
        ]);

        return redirect()->route('tiroirs.index')->with('success', 'Tiroir mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tiroir = Tiroir::whereHas('etagere.salle', function($q) {
                $q->where('bibliotheque_id', auth()->user()->bibliotheque_id);
            })
            ->findOrFail($id);
        $tiroir->delete();

        return redirect()->route('tiroirs.index')->with('success', 'Tiroir supprimé avec succès');
    }
}

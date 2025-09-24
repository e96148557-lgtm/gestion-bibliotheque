<?php

namespace App\Http\Controllers;

use App\Models\Bookloan;
use Illuminate\Http\Request;

class BookloanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookloans = Bookloan::with(['loan', 'book', 'category'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->orderByDesc('created_at')
            ->paginate(10);
        return view('bookloans.index', compact('bookloans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bookloans.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'categorie_id' => 'required|exists:categories,id',
            'livre_id' => 'required|exists:books,id',
            'return_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
        ]);

        Bookloan::create([
            'loan_id' => $request->loan_id,
            'categorie_id' => $request->categorie_id,
            'livre_id' => $request->livre_id,
            'return_date' => $request->return_date,
            'quantity' => $request->quantity,
            'bibliotheque_id' => auth()->user()->bibliotheque_id,
        ]);

        return redirect()->route('bookloans.index')->with('success', 'Détail d\'emprunt créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $bookloan = Bookloan::with(['loan', 'book', 'category'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        return view('bookloans.show', compact('bookloan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $bookloan = Bookloan::findOrFail($id);
        return view('bookloans.edit', compact('bookloan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $bookloan = Bookloan::where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        
        $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'categorie_id' => 'required|exists:categories,id',
            'livre_id' => 'required|exists:books,id',
            'return_date' => 'required|date',
            'official_return_date' => 'nullable|date',
            'penality' => 'nullable|numeric|min:0',
            'official_penality' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:1',
        ]);

        $bookloan->update([
            'loan_id' => $request->loan_id,
            'categorie_id' => $request->categorie_id,
            'livre_id' => $request->livre_id,
            'return_date' => $request->return_date,
            'official_return_date' => $request->official_return_date,
            'penality' => $request->penality,
            'official_penality' => $request->official_penality,
            'quantity' => $request->quantity,
        ]);

        return redirect()->route('bookloans.index')->with('success', 'Détail d\'emprunt mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $bookloan = Bookloan::where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        $bookloan->delete();

        return redirect()->route('bookloans.index')->with('success', 'Détail d\'emprunt supprimé avec succès');
    }

    /**
     * Marquer un livre comme retourné
     */
    public function returnBook(Request $request, string $id)
    {
        $bookloan = Bookloan::where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        $request->validate([
            'official_return_date' => 'required|date',
            'official_penality' => 'nullable|numeric|min:0',
        ]);

        $bookloan->update([
            'official_return_date' => $request->official_return_date,
            'official_penality' => $request->official_penality ?? 0,
        ]);

        // Création de la pénalité si le livre est rendu en retard
        if ($bookloan->return_date && $request->official_return_date > $bookloan->return_date) {
            $daysLate = (new \Carbon\Carbon($request->official_return_date))->diffInDays(new \Carbon\Carbon($bookloan->return_date));
            $amount = $request->official_penality ?? ($daysLate * 100); // 100 = montant/jour de retard (à adapter)
            \App\Models\Penalty::create([
                'subscriber_id' => $bookloan->loan->subscriber_id,
                'loan_id' => $bookloan->loan_id,
                'book_id' => $bookloan->livre_id,
                'amount' => $amount,
                'expected_return_date' => $bookloan->return_date,
                'actual_return_date' => $request->official_return_date,
                'status' => 'non payée',
            ]);
        }

        return redirect()->back()->with('success', 'Livre marqué comme retourné avec succès');
    }
}

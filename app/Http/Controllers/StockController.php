<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Book;
use App\Models\Salle;
use App\Models\Etagere;
use App\Models\Tiroir;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stocks = Stock::with(['book', 'salle', 'etagere', 'tiroir', 'library'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->orderByDesc('created_at')
            ->paginate(10);
        return view('stocks.index', compact('stocks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $libraryId = auth()->user()->bibliotheque_id;
        $books = Book::where('bibliotheque_id', $libraryId)->get();
        $salles = Salle::where('bibliotheque_id', $libraryId)->get();
        $etageres = Etagere::whereIn('salle_id', $salles->pluck('id'))->get();
        $tiroirs = Tiroir::whereIn('etagere_id', $etageres->pluck('id'))->get();
        return view('stocks.create', compact('books', 'salles', 'etageres', 'tiroirs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'livre_id' => 'required|exists:books,id',
            'salle_id' => 'required|exists:salles,id',
            'etagere_id' => 'required|exists:etageres,id',
            'tiroir_id' => 'required|exists:tiroirs,id',
            'quantite' => 'required|integer|min:0',
        ]);

        $libraryId = auth()->user()->bibliotheque_id;
        // Vérifier l'appartenance à la même bibliothèque
        if (!Book::where('id', $request->livre_id)->where('bibliotheque_id', $libraryId)->exists()) abort(403);
        if (!Salle::where('id', $request->salle_id)->where('bibliotheque_id', $libraryId)->exists()) abort(403);
        if (!Etagere::where('id', $request->etagere_id)->whereHas('salle', function($q) use ($libraryId){ $q->where('bibliotheque_id', $libraryId); })->exists()) abort(403);
        if (!Tiroir::where('id', $request->tiroir_id)->whereHas('etagere.salle', function($q) use ($libraryId){ $q->where('bibliotheque_id', $libraryId); })->exists()) abort(403);

        $data = $request->all();
        $data['bibliotheque_id'] = auth()->user()->bibliotheque_id;
        Stock::create($data);

        return redirect()->route('stocks.index')->with('success', 'Stock ajouté avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $stock = Stock::with(['book', 'salle', 'etagere', 'tiroir', 'library'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        return view('stocks.show', compact('stock'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $libraryId = auth()->user()->bibliotheque_id;
        $stock = Stock::where('bibliotheque_id', $libraryId)->findOrFail($id);
        $books = Book::where('bibliotheque_id', $libraryId)->get();
        $salles = Salle::where('bibliotheque_id', $libraryId)->get();
        $etageres = Etagere::whereIn('salle_id', $salles->pluck('id'))->get();
        $tiroirs = Tiroir::whereIn('etagere_id', $etageres->pluck('id'))->get();
        return view('stocks.edit', compact('stock', 'books', 'salles', 'etageres', 'tiroirs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $stock = Stock::where('bibliotheque_id', auth()->user()->bibliotheque_id)->findOrFail($id);
        
        $request->validate([
            'livre_id' => 'required|exists:books,id',
            'salle_id' => 'required|exists:salles,id',
            'etagere_id' => 'required|exists:etageres,id',
            'tiroir_id' => 'required|exists:tiroirs,id',
            'quantite' => 'required|integer|min:0',
        ]);

        $data = $request->all();
        $data['bibliotheque_id'] = auth()->user()->bibliotheque_id;
        $stock->update($data);

        return redirect()->route('stocks.index')->with('success', 'Stock mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $stock = Stock::where('bibliotheque_id', auth()->user()->bibliotheque_id)->findOrFail($id);
        $stock->delete();

        return redirect()->route('stocks.index')->with('success', 'Stock supprimé avec succès');
    }

    /**
     * Exporter la liste des stocks en PDF.
     */
    public function exportPdf()
    {
        $stocks = Stock::with(['book', 'salle', 'etagere', 'tiroir', 'library'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->orderBy('book_id')
            ->get();

        $pdf = Pdf::loadView('stocks.pdf', [
            'stocks' => $stocks,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Stocks.pdf');
    }
}

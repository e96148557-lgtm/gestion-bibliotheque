<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Subscriber;
use App\Models\Book;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Loan::with(['subscriber', 'library'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id);
        if (request()->filled('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('reference', 'like', "%$search%")
                  ->orWhereHas('subscriber', function($sub) use ($search) {
                      $sub->where('name', 'like', "%$search%")
                          ->orWhere('email', 'like', "%$search%");
                  });
            });
        }
        $loans = $query->orderByDesc('created_at')->paginate(10)->appends(request()->only('search'));
        return view('loans.index', compact('loans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $libraryId = auth()->user()->bibliotheque_id;
        $subscribers = Subscriber::where('status', 'actif')
            ->where('bibliotheque_id', $libraryId)
            ->get();
        $books = Book::where('bibliotheque_id', $libraryId)->get();
        return view('loans.create', compact('subscribers', 'books'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)

    {
        // Vérifier si l'abonné a des livres non rendus
        $unreturnedCount = \App\Models\Bookloan::whereHas('loan', function($q) use ($request) {
            $q->where('subscriber_id', $request->subscriber_id);
        })
        ->whereNull('official_return_date')
        ->sum('quantity');
        // Empêcher d'emprunter deux fois le même livre
        $bookIds = collect($request->books)->pluck('book_id');
        if ($bookIds->count() !== $bookIds->unique()->count()) {
            return back()->withErrors(['books' => "Vous ne pouvez pas emprunter deux fois le même livre."])->withInput();
        }
        $requestedCount = $bookIds->count();
        if ($requestedCount < 1 || $requestedCount > 2) {
            return back()->withErrors(['books' => "Vous devez emprunter un ou deux livres différents."])->withInput();
        }
        if ($unreturnedCount + $requestedCount > 2) {
            return back()->withErrors(['subscriber_id' => "Un abonné ne peut pas avoir plus de 2 livres empruntés en même temps (livres non rendus inclus)."])->withInput();
        }



        $request->validate([
            'subscriber_id' => 'required|exists:subscribers,id',
            'loan_date' => 'required|date',
            'books' => 'required|array|min:1|max:2',
            'books.*.book_id' => 'required|exists:books,id',
            'books.*.quantity' => 'required|integer|min:1',
            'books.*.return_date' => 'required|date|after:loan_date',
        ], [
            'subscriber_id.required' => 'Veuillez sélectionner un abonné.',
            'subscriber_id.exists' => "L'abonné sélectionné n'existe pas.",
            'loan_date.required' => ",Veuillez renseigner la date d'emprunt.",
            'loan_date.date' => 'La date d\'emprunt doit être une date valide.',
            'books.required' => 'Veuillez ajouter au moins un livre à emprunter.',
            'books.array' => 'Le format des livres est invalide.',
            'books.min' => 'Veuillez sélectionner au moins un livre.',
            'books.max' => 'Un abonné ne peut pas emprunter plus de deux livres à la fois.',
            'books.*.book_id.required' => 'Veuillez sélectionner un livre.',
            'books.*.book_id.exists' => 'Le livre sélectionné est introuvable.',
            'books.*.quantity.required' => 'Veuillez indiquer la quantité pour chaque livre.',
            'books.*.quantity.integer' => 'La quantité doit être un nombre entier.',
            'books.*.quantity.min' => 'La quantité doit être au moins 1.',
            'books.*.return_date.required' => 'Veuillez indiquer la date de retour prévue.',
            'books.*.return_date.date' => 'La date de retour doit être une date valide.',
            'books.*.return_date.after' => 'La date de retour doit être postérieure à la date d\'emprunt.',
        ]);

        // Vérifier si l'abonné a des livres non rendus
        $hasUnreturned = \App\Models\Bookloan::whereHas('loan', function($q) use ($request) {
            $q->where('subscriber_id', $request->subscriber_id);
        })
        ->whereNull('official_return_date')
        ->exists();
        if ($hasUnreturned) {
            return back()->withErrors(['subscriber_id' => "Cet abonné a déjà des livres non rendus et ne peut pas emprunter de nouveaux livres."])->withInput();
        }

        // Générer une référence unique
        $reference = 'LOAN-' . strtoupper(Str::random(8));

        $bibliothequeId = auth()->user()->bibliotheque_id;

        $loan = Loan::create([
            'reference' => $reference,
            'subscriber_id' => $request->subscriber_id,
            'loan_date' => $request->loan_date,
            'bibliotheque_id' => $bibliothequeId,
        ]);

        // Créer les détails des emprunts et MAJ du stock
        foreach ($request->books as $bookData) {
            $loan->bookloans()->create([
                'categorie_id' => Book::find($bookData['book_id'])->categories->first()->id ?? 1,
                'livre_id' => $bookData['book_id'],
                'return_date' => $bookData['return_date'],
                'quantity' => $bookData['quantity'],
                'bibliotheque_id' => $bibliothequeId,
            ]);
            // Décrémenter le stock
            $stock = \App\Models\Stock::where('livre_id', $bookData['book_id'])
                ->where('bibliotheque_id', $bibliothequeId)
                ->first();
            if ($stock) {
                $stock->decrement('quantite', $bookData['quantity']);
            }
        }

        return redirect()->route('loans.index')->with('success', 'Emprunt créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $loan = Loan::with(['subscriber', 'library', 'bookloans.book', 'bookloans.category'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        return view('loans.show', compact('loan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $libraryId = auth()->user()->bibliotheque_id;
        $loan = Loan::where('bibliotheque_id', $libraryId)->findOrFail($id);
        $subscribers = Subscriber::where('status', 'actif')
            ->where('bibliotheque_id', $libraryId)
            ->get();
        return view('loans.edit', compact('loan', 'subscribers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $loan = Loan::where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        
        $request->validate([
            'subscriber_id' => 'required|exists:subscribers,id',
            'loan_date' => 'required|date',
        ]);

        $loan->update([
            'subscriber_id' => $request->subscriber_id,
            'loan_date' => $request->loan_date,
        ]);

        return redirect()->route('loans.index')->with('success', 'Emprunt mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $loan = Loan::findOrFail($id);
        $loan->delete();

        return redirect()->route('loans.index')->with('success', 'Emprunt supprimé avec succès');
    }

    /**
     * Exporter la liste des emprunts en PDF.
     */
    public function exportListPdf()
    {
        $loans = Loan::with(['subscriber', 'library', 'bookloans'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->orderByDesc('created_at')
            ->get();

        $pdf = Pdf::loadView('loans.pdf-list', [
            'loans' => $loans,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Emprunts.pdf');
    }

    /**
     * Télécharger un PDF récapitulatif de l'emprunt.
     */
    public function downloadPdf(string $id)
    {
        $loan = Loan::with(['subscriber', 'library', 'bookloans.book', 'bookloans.category'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);

        $pdf = Pdf::loadView('loans.pdf', [
            'loan' => $loan,
        ])->setPaper('a4');

        $filename = 'Emprunt_' . ($loan->reference ?? $loan->id) . '.pdf';
        return $pdf->download($filename);
    }
}

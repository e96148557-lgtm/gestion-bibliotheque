<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Subscriber;
use App\Models\Loan;
use App\Models\Stock;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $libraryId = auth()->user()->bibliotheque_id;

        // Statistiques pour le tableau de bord (filtrées par bibliothèque)
        $stats = [
            'total_books' => Book::where('bibliotheque_id', $libraryId)->count(),
            'total_subscribers' => Subscriber::where('bibliotheque_id', $libraryId)->count(),
            'active_loans' => Loan::where('bibliotheque_id', $libraryId)
                ->where('loan_date', '<=', now())
                ->count(),
            'total_stock' => Stock::where('bibliotheque_id', $libraryId)->sum('quantite'),
        ];

        // Livres récents (de la bibliothèque courante)
        $recent_books = Book::where('bibliotheque_id', $libraryId)
            ->latest()
            ->take(5)
            ->get();
        
        // Emprunts récents (de la bibliothèque courante)
        $recent_loans = Loan::with('subscriber')
            ->where('bibliotheque_id', $libraryId)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recent_books', 'recent_loans'));
    }
}

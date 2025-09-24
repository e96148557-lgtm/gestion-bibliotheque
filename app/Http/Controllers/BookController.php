<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Book::with(['library', 'categories'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id);

        if ($search = request('search')) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('author', 'like', "%$search%") ;
            });
        }

        $books = $query->orderByDesc('created_at')->paginate(10);
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $categories = Category::where('bibliotheque_id', auth()->user()->bibliotheque_id)->get();
    $salles = \App\Models\Salle::where('bibliotheque_id', auth()->user()->bibliotheque_id)->get();
    $etageres = \App\Models\Etagere::whereIn('salle_id', $salles->pluck('id'))->get();
    $tiroirs = \App\Models\Tiroir::whereIn('etagere_id', $etageres->pluck('id'))->get();
    return view('books.create', compact('categories', 'salles', 'etageres', 'tiroirs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'house' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'pdf' => 'nullable|file|mimes:pdf|max:20480',
            // Ajoute ici la validation pour salle, étagère, tiroir si besoin
        ]);

        $data = $request->except(['categories', 'category_id', 'pdf']);
        $data['bibliotheque_id'] = auth()->user()->bibliotheque_id;

        if ($request->hasFile('pdf')) {
            $data['pdf_path'] = $request->file('pdf')->store('books', 'public');
        }

        $book = Book::create($data);

        // Attacher la catégorie sélectionnée
        if ($request->has('category_id')) {
            $categoryOk = Category::where('id', $request->category_id)
                ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
                ->exists();
            if (!$categoryOk) {
                abort(403);
            }
            $book->categories()->attach($request->category_id);
        }

        return redirect()->route('books.index')->with('success', 'Livre ajouté avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::with(['library', 'categories', 'stocks'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    $book = Book::where('bibliotheque_id', auth()->user()->bibliotheque_id)->findOrFail($id);
    $categories = Category::where('bibliotheque_id', auth()->user()->bibliotheque_id)->get();
    $salles = \App\Models\Salle::where('bibliotheque_id', auth()->user()->bibliotheque_id)->get();
    $etageres = \App\Models\Etagere::whereIn('salle_id', $salles->pluck('id'))->get();
    $tiroirs = \App\Models\Tiroir::whereIn('etagere_id', $etageres->pluck('id'))->get();
    return view('books.edit', compact('book', 'categories', 'salles', 'etageres', 'tiroirs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $book = Book::where('bibliotheque_id', auth()->user()->bibliotheque_id)->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'house' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'pdf' => 'nullable|file|mimes:pdf|max:20480',
            // Ajoute ici la validation pour salle, étagère, tiroir si besoin
        ]);

        $data = $request->except(['categories', 'category_id', 'pdf']);
        $data['bibliotheque_id'] = auth()->user()->bibliotheque_id;

        if ($request->hasFile('pdf')) {
            if (!empty($book->pdf_path)) {
                Storage::disk('public')->delete($book->pdf_path);
            }
            $data['pdf_path'] = $request->file('pdf')->store('books', 'public');
        }

        $book->update($data);

        // Mettre à jour la catégorie sélectionnée
        if ($request->has('category_id')) {
            // Sécuriser: s'assurer que la catégorie appartient à la même bibliothèque
            $categoryOk = Category::where('id', $request->category_id)
                ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
                ->exists();
            if (!$categoryOk) {
                abort(403);
            }
            $book->categories()->sync([$request->category_id]);
        }

        return redirect()->route('books.index')->with('success', 'Livre modifié avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::where('bibliotheque_id', auth()->user()->bibliotheque_id)->findOrFail($id);
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Livre supprimé avec succès');
    }

    /**
     * Exporter le détail d'un livre en PDF.
     */
    public function downloadPdf(string $id)
    {
        $book = Book::with(['library', 'categories', 'stocks'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);

        $pdf = Pdf::loadView('books.pdf', [
            'book' => $book,
        ])->setPaper('a4');

        $filename = 'Livre_' . str_replace(' ', '_', $book->title) . '.pdf';
        return $pdf->download($filename);
    }
}

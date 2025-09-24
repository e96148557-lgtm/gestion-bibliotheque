<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Subscriber::with('library')
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id);
        if (request()->filled('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }
        $subscribers = $query->orderByDesc('created_at')->paginate(10)->appends(request()->only('search'));
        return view('subscribers.index', compact('subscribers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('subscribers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:subscribers,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        $data['bibliotheque_id'] = auth()->user()->bibliotheque_id;
        $data['status'] = 'actif';

        Subscriber::create($data);

        return redirect()->route('subscribers.index')->with('success', "Abonné ajouté avec succès");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $subscriber = Subscriber::with(['library', 'loans'])
            ->where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        return view('subscribers.show', compact('subscriber'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $subscriber = Subscriber::where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        return view('subscribers.edit', compact('subscriber'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $subscriber = Subscriber::where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:subscribers,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        $subscriber->update($data);

        return redirect()->route('subscribers.index')->with('success', "Abonné modifié avec succès");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $subscriber = Subscriber::where('bibliotheque_id', auth()->user()->bibliotheque_id)
            ->findOrFail($id);
        $subscriber->delete();

        return redirect()->route('subscribers.index')->with('success', 'Abonné supprimé avec succès');
    }
}

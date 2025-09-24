<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Détails du livre') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('books.edit', $book) }}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    Modifier
                </a>
                <a href="{{ route('books.pdf', $book->id) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Exporter en PDF
                </a>
                <a href="{{ route('books.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/95 shadow-xl rounded-2xl overflow-hidden border border-indigo-100">
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <!-- Informations principales -->
                        <div>
                            <h3 class="text-2xl font-bold text-indigo-700 mb-6 flex items-center gap-2">
                                <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M12 4v16m0 0H3m9 0a9 9 0 100-18 9 9 0 000 18z"/></svg>
                                Informations du livre
                            </h3>
                            <div class="space-y-5">
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-semibold text-gray-500 uppercase">Titre</span>
                                    <span class="text-lg font-bold text-indigo-900">{{ $book->title }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-semibold text-gray-500 uppercase">Auteur</span>
                                    <span class="text-base text-gray-800">{{ $book->author }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-semibold text-gray-500 uppercase">Genre</span>
                                    <span class="inline-block px-2 py-1 rounded bg-blue-100 text-blue-700 text-xs font-semibold">{{ $book->gender }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-semibold text-gray-500 uppercase">Maison d'édition</span>
                                    <span class="text-base text-gray-800">{{ $book->house }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-semibold text-gray-500 uppercase">Bibliothèque</span>
                                    <span class="text-base text-gray-800">{{ $book->library->name ?? 'Non assigné' }}</span>
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-gray-500 uppercase">Catégories</span>
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @if($book->categories->count() > 0)
                                            @foreach($book->categories as $category)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700 border border-indigo-200">
                                                    {{ $category->name }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="text-sm text-gray-400">Aucune catégorie assignée</span>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-gray-500 uppercase">Description</span>
                                    <p class="mt-2 text-gray-800 bg-indigo-50 rounded p-3 shadow-inner">{{ $book->description }}</p>
                                </div>
                                @if($book->pdf_path)
                                <div>
                                    <span class="text-xs font-semibold text-gray-500 uppercase">PDF</span>
                                    <div class="mt-2">
                                        <a href="{{ Storage::disk('public')->url($book->pdf_path) }}" target="_blank" class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 underline">
                                            Télécharger le PDF
                                        </a>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Stock et emprunts -->
                        <div>
                            <h3 class="text-2xl font-bold text-indigo-700 mb-6 flex items-center gap-2">
                                <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M12 4v16m0 0H3m9 0a9 9 0 100-18 9 9 0 000 18z"/></svg>
                                Stock & Emprunts
                            </h3>
                            <!-- Stock -->
                            <div class="mb-8">
                                <h4 class="text-md font-semibold text-indigo-600 mb-2">Stock disponible</h4>
                                @if($book->stocks->count() > 0)
                                    <div class="space-y-3">
                                        @foreach($book->stocks as $stock)
                                            <div class="p-3 bg-blue-50 rounded-lg border border-blue-100 flex justify-between items-center">
                                                <div>
                                                    <span class="text-sm font-medium text-gray-900">Salle :</span> <span class="text-gray-700">{{ $stock->salle->name ?? 'N/A' }}</span><br>
                                                    <span class="text-xs text-gray-500">Étagère : {{ $stock->etagere->name ?? 'N/A' }} | Tiroir : {{ $stock->tiroir->name ?? 'N/A' }}</span>
                                                </div>
                                                <span class="text-lg font-bold text-blue-700">{{ $stock->quantite }} exemplaire(s)</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400">Aucun stock enregistré</span>
                                @endif
                            </div>

                            <!-- Emprunts récents -->
                            <div>
                                <h4 class="text-md font-semibold text-indigo-600 mb-2">Emprunts récents</h4>
                                @if($book->bookloans->count() > 0)
                                    <div class="space-y-3">
                                        @foreach($book->bookloans->take(5) as $bookloan)
                                            <div class="p-3 bg-yellow-50 rounded-lg border border-yellow-100 flex justify-between items-center">
                                                <div>
                                                    <span class="text-sm font-medium text-gray-900">Réf. emprunt :</span> <span class="text-gray-700">{{ $bookloan->loan->reference }}</span><br>
                                                    <span class="text-xs text-gray-500">Retour prévu : {{ $bookloan->return_date }}</span>
                                                </div>
                                                <span class="text-xs px-2 py-1 rounded-full {{ $bookloan->official_return_date ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                    {{ $bookloan->official_return_date ? 'Retourné' : 'En cours' }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400">Aucun emprunt enregistré</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

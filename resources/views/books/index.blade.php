<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-2">
            <div>
                <h2 class="font-bold text-2xl text-indigo-800 tracking-tight drop-shadow-sm">
                    <svg class="inline w-7 h-7 text-indigo-500 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0H3m9 0a9 9 0 100-18 9 9 0 000 18z"/></svg>
                    {{ __('Gestion des Livres') }}
                </h2>
                @auth
                    <div class="text-xs text-gray-500 mt-1">
                        <span class="inline-block px-2 py-1 rounded bg-indigo-100 text-indigo-700 font-semibold">
                            Rôle : {{ \App\Helpers\PermissionHelper::getRoleLabel(auth()->user()->role ?? 'aucun') }}
                        </span>
                    </div>
                @endauth
            </div>
            @if(\App\Helpers\PermissionHelper::can('manage_books'))
                <div class="flex flex-col items-stretch gap-2">
                    <a href="{{ route('books.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-600 hover:to-blue-600 text-white font-bold py-2 px-5 rounded-lg shadow transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Ajouter un livre
                    </a>
                    <div class="flex flex-wrap gap-2 text-sm">
                        <a href="{{ route('categories.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Catégorie
                        </a>
                        <a href="{{ route('salles.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Salle
                        </a>
                        <a href="{{ route('etageres.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Étagère
                        </a>
                        <a href="{{ route('tiroirs.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Tiroir
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/90 shadow-xl rounded-2xl overflow-hidden border border-indigo-100">
                <div class="p-8">
                    <!-- Barre de recherche -->
                    <form method="GET" action="{{ route('books.index') }}" class="mb-8 flex flex-col md:flex-row gap-4 md:items-center" id="searchForm">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un livre par titre ou auteur..."
                            class="w-full md:w-1/3 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            id="searchInput" autocomplete="off">
                        <div class="flex gap-2">
                            <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded-md shadow">Rechercher</button>
                            @if(request('search'))
                                <a href="{{ route('books.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-md shadow inline-flex items-center">Réinitialiser</a>
                            @endif
                        </div>
                    </form>

                    @if(session('success'))
                        <div class="flex items-center gap-2 bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg mb-6 shadow-sm">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if($books->count() > 0)
                        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
                            <table class="min-w-full divide-y divide-indigo-100">
                                <thead class="bg-gradient-to-r from-indigo-100 to-blue-100">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Titre</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Auteur</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Genre</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Éditeur</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Catégories</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-indigo-50">
                                    @foreach($books as $book)
                                        <tr class="hover:bg-indigo-50 transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-base font-semibold text-indigo-900">{{ $book->title }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-800">{{ $book->author }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-block px-2 py-1 rounded bg-blue-100 text-blue-700 text-xs font-semibold">{{ $book->gender }}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-700">{{ $book->house }}</div>
                                                @if($book->pdf_path)
                                                    <div class="mt-1">
                                                        <a href="{{ Storage::disk('public')->url($book->pdf_path) }}" target="_blank" class="text-xs text-indigo-600 hover:text-indigo-800 underline">PDF</a>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach($book->categories as $category)
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700 border border-indigo-200">
                                                            {{ $category->name }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('books.show', $book) }}" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-900 font-semibold transition">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                        Voir
                                                    </a>
                                                    @if(\App\Helpers\PermissionHelper::can('manage_books'))
                                                        <a href="{{ route('books.edit', $book) }}" class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-900 font-semibold transition">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13h3l8-8a2.828 2.828 0 00-4-4l-8 8v3z"/></svg>
                                                            Modifier
                                                        </a>
                                                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="inline-flex items-center gap-1 text-red-600 hover:text-red-900 font-semibold transition">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                                Supprimer
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6 flex justify-center">
                            {{ $books->appends(request()->only('search'))->links() }}
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-16">
                            <svg class="w-16 h-16 text-indigo-200 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M12 4v16m0 0H3m9 0a9 9 0 100-18 9 9 0 000 18z"/></svg>
                            <p class="text-gray-500 text-lg mb-4">Aucun livre trouvé</p>
                            @if(\App\Helpers\PermissionHelper::can('manage_books'))
                                <a href="{{ route('books.create') }}" class="mt-2 inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-600 hover:to-blue-600 text-white font-bold py-2 px-5 rounded-lg shadow transition-all duration-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    Ajouter le premier livre
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

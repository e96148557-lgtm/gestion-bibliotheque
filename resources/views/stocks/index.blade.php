<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-2xl text-indigo-800 tracking-tight drop-shadow-sm">
                    <svg class="inline w-7 h-7 text-indigo-500 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0H3m9 0a9 9 0 100-18 9 9 0 000 18z"/></svg>
                    {{ __('Gestion des Stocks') }}
                </h2>
                @auth
                    <div class="text-xs text-gray-500 mt-1">
                        <span class="inline-block px-2 py-1 rounded bg-indigo-100 text-indigo-700 font-semibold">
                            Rôle : {{ \App\Helpers\PermissionHelper::getRoleLabel(auth()->user()->role ?? 'aucun') }}
                        </span>
                    </div>
                @endauth
            </div>
            <div class="flex gap-2">
                <a href="{{ route('stocks.pdf') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Exporter PDF
                </a>
                <a href="{{ route('stocks.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Ajouter au stock
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Alertes -->
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 animate-fade-in-down">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 animate-fade-in-down">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Barre outils -->
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                        <div class="flex items-center gap-2">
                            <span class="text-lg font-bold text-blue-700">Total exemplaires : </span>
                            <span class="text-lg font-semibold">{{ $stocks->sum('quantite') }}</span>
                        </div>
                        <form method="GET" action="" class="flex flex-wrap gap-2 items-center">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un livre, auteur..." class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" />
                            <select name="salle" class="border border-gray-300 rounded px-2 py-2">
                                <option value="">Toutes les salles</option>
                                @foreach($stocks->pluck('salle.name')->unique()->filter() as $salle)
                                    <option value="{{ $salle }}" @if(request('salle') == $salle) selected @endif>{{ $salle }}</option>
                                @endforeach
                            </select>
                            <select name="etat" class="border border-gray-300 rounded px-2 py-2">
                                <option value="">Tous les états</option>
                                <option value="dispo" @if(request('etat')=='dispo') selected @endif>Disponible</option>
                                <option value="rupture" @if(request('etat')=='rupture') selected @endif>Rupture</option>
                            </select>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Filtrer</button>
                            <a href="{{ route('stocks.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Reinitialiser</a>
                        </form>
                    </div>

                    @if($stocks->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 rounded-xl overflow-hidden shadow-lg">
                                <thead class="bg-gradient-to-r from-blue-100 to-indigo-100">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Livre</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Position</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Quantité</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Bibliothèque</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @foreach($stocks as $stock)
                                        <tr class="hover:bg-blue-50 transition-all duration-100">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-base font-semibold text-indigo-900">{{ $stock->book->title }}</div>
                                                <div class="text-xs text-gray-500">{{ $stock->book->author }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    Salle: {{ $stock->salle->name ?? 'N/A' }}
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    Étagère: {{ $stock->etagere->name ?? 'N/A' }} | 
                                                    Tiroir: {{ $stock->tiroir->name ?? 'N/A' }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php
                                                    $q = $stock->quantite;
                                                    $color = $icon = '';
                                                    if ($q === 0) {
                                                        $color = 'bg-red-100 text-red-800';
                                                        $icon = '❌';
                                                    } elseif ($q <= 3) {
                                                        $color = 'bg-orange-100 text-orange-800';
                                                        $icon = '⚠';
                                                    } else {
                                                        $color = 'bg-green-100 text-green-800';
                                                        $icon = '✅';
                                                    }
                                                @endphp
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $color }}">
                                                    <span>{{ $icon }}</span>
                                                    {{ $stock->quantite }} exemplaire(s)
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $stock->library->name ?? 'Non assigné' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex flex-wrap gap-2">
                                                    <a href="{{ route('stocks.show', $stock) }}" class="inline-flex items-center gap-1 px-3 py-1 bg-blue-100 hover:bg-blue-500 text-blue-700 hover:text-white font-semibold rounded shadow transition-all duration-150 text-xs">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                                        Voir
                                                    </a>
                                                    <a href="{{ route('stocks.edit', $stock) }}" class="inline-flex items-center gap-1 px-3 py-1 bg-indigo-100 hover:bg-indigo-600 text-indigo-700 hover:text-white font-semibold rounded shadow transition-all duration-150 text-xs">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a4 4 0 01-1.414.828l-4 1a1 1 0 01-1.263-1.263l1-4a4 4 0 01.828-1.414z" /></svg>
                                                        Modifier
                                                    </a>
                                                    <form action="{{ route('stocks.destroy', $stock) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette entrée de stock ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1 bg-red-100 hover:bg-red-600 text-red-700 hover:text-white font-semibold rounded shadow transition-all duration-150 text-xs">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                                            Supprimer
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $stocks->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 text-lg">Aucun stock enregistré</p>
                            <a href="{{ route('stocks.create') }}" class="mt-4 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Ajouter le premier stock
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
           <div>
                <h2 class="font-bold text-2xl text-indigo-800 tracking-tight drop-shadow-sm">
                    <svg class="inline w-7 h-7 text-indigo-500 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0H3m9 0a9 9 0 100-18 9 9 0 000 18z"/></svg>
                    {{ __('Gestion des Emprunts') }}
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
                <a href="{{ route('loans.export.pdf') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Exporter PDF
                </a>
                <a href="{{ route('loans.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Nouvel emprunt
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Barre de recherche -->
                    <form method="GET" action="" class="mb-8 flex flex-col md:flex-row gap-4 md:items-center" id="searchForm">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un emprunt par référence ou abonné..."
                            class="w-full md:w-1/3 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            id="searchInput" autocomplete="off">
                        <div class="flex gap-2">
                            <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded-md shadow">Rechercher</button>
                            @if(request('search'))
                                <a href="{{ route('loans.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-md shadow inline-flex items-center">Réinitialiser</a>
                            @endif
                        </div>
                    </form>
                    @if($loans->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 rounded-xl overflow-hidden shadow-lg">
                                <thead class="bg-gradient-to-r from-blue-100 to-indigo-100">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Référence</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Abonné</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Date d'emprunt</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Statut</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @foreach($loans as $loan)
                                        <tr class="hover:bg-blue-50 transition-all duration-100">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-base font-semibold text-indigo-900">{{ $loan->reference }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-bold text-gray-800">{{ $loan->subscriber->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $loan->subscriber->email }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-blue-900 font-medium">{{ $loan->loan_date }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php
                                                    $hasOverdue = $loan->bookloans->where('official_return_date', null)->where('return_date', '<', now())->count() > 0;
                                                    $allReturned = $loan->bookloans->where('official_return_date', null)->count() === 0;
                                                @endphp
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold shadow-sm
                                                    {{ $allReturned ? 'bg-green-100 text-green-800' : ($hasOverdue ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                    {{ $allReturned ? 'Retourné' : ($hasOverdue ? 'En retard' : 'En cours') }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex flex-wrap gap-2">
                                                    <a href="{{ route('loans.show', $loan) }}" class="inline-flex items-center gap-1 px-3 py-1 bg-blue-100 hover:bg-blue-500 text-blue-700 hover:text-white font-semibold rounded shadow transition-all duration-150 text-xs">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                                        Voir
                                                    </a>
                                                    <a href="{{ route('loans.edit', $loan) }}" class="inline-flex items-center gap-1 px-3 py-1 bg-indigo-100 hover:bg-indigo-600 text-indigo-700 hover:text-white font-semibold rounded shadow transition-all duration-150 text-xs">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a4 4 0 01-1.414.828l-4 1a1 1 0 01-1.263-1.263l1-4a4 4 0 01.828-1.414z" /></svg>
                                                        Modifier
                                                    </a>
                                                    <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet emprunt ?')">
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
                            {{ $loans->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 text-lg">Aucun emprunt trouvé</p>
                            <a href="{{ route('loans.create') }}" class="mt-4 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Créer le premier emprunt
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

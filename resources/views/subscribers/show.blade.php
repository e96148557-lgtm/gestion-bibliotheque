<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Détail de l\'abonné') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-6">
                        <a href="{{ route('subscribers.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">Retour à la liste</a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-indigo-700 mb-2">Informations générales</h3>
                            <p><strong>Nom :</strong> {{ $subscriber->name }}</p>
                            <p><strong>Email :</strong> {{ $subscriber->email }}</p>
                            <p><strong>Téléphone :</strong> {{ $subscriber->phone ?? 'Non renseigné' }}</p>
                            <p><strong>Statut :</strong> <span class="inline-block px-2 py-1 rounded {{ $subscriber->status == 'actif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} font-semibold">{{ ucfirst($subscriber->status) }}</span></p>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-indigo-700 mb-2">Bibliothèque</h3>
                            <p><strong>Nom :</strong> {{ $subscriber->library->name ?? 'Non assignée' }}</p>
                        </div>
                    </div>
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-indigo-700 mb-2">Emprunts</h3>
                        @if($subscriber->loans && $subscriber->loans->count() > 0)
                            <ul class="list-disc pl-5">
                                @foreach($subscriber->loans as $loan)
                                    <li>
                                        Livre : {{ $loan->book->title ?? 'N/A' }} | Date d'emprunt : {{ $loan->created_at->format('d/m/Y') }}
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p>Aucun emprunt enregistré pour cet abonné.</p>
                        @endif
                    </div>

                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-red-700 mb-2">Pénalités</h3>
                        @if($subscriber->penalties && $subscriber->penalties->count() > 0)
                            <table class="min-w-full divide-y divide-gray-200 mb-4">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-bold text-gray-600 uppercase">Livre</th>
                                        <th class="px-4 py-2 text-left text-xs font-bold text-gray-600 uppercase">Date prévue</th>
                                        <th class="px-4 py-2 text-left text-xs font-bold text-gray-600 uppercase">Date retour</th>
                                        <th class="px-4 py-2 text-left text-xs font-bold text-gray-600 uppercase">Montant</th>
                                        <th class="px-4 py-2 text-left text-xs font-bold text-gray-600 uppercase">Statut</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @foreach($subscriber->penalties as $penalty)
                                        <tr>
                                            <td class="px-4 py-2">{{ $penalty->book->title ?? 'N/A' }}</td>
                                            <td class="px-4 py-2">{{ $penalty->expected_return_date ? \Carbon\Carbon::parse($penalty->expected_return_date)->format('d/m/Y') : '-' }}</td>
                                            <td class="px-4 py-2">{{ $penalty->actual_return_date ? \Carbon\Carbon::parse($penalty->actual_return_date)->format('d/m/Y') : '-' }}</td>
                                            <td class="px-4 py-2">{{ number_format($penalty->amount, 0, ',', ' ') }} F CFA</td>
                                            <td class="px-4 py-2">
                                                <span class="inline-block px-2 py-1 rounded {{ $penalty->status == 'payée' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} font-semibold">
                                                    {{ ucfirst($penalty->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p>Aucune pénalité enregistrée pour cet abonné.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

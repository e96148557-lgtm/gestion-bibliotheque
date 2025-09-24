<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white leading-tight 
                   bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 
                   p-4 rounded-lg shadow-lg animate-gradient-x">
            📚 Détail de l'emprunt
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto px-4 animate-fade-in">
            <div class="bg-white shadow-2xl rounded-2xl p-8 border border-gray-100">

                <!-- Section Infos générales -->
                <h3 class="text-xl font-extrabold text-gray-800 mb-6 border-b pb-2">
                    📝 Informations générales
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="p-4 bg-indigo-50 rounded-xl shadow hover:shadow-md transition">
                        <span class="block text-sm font-semibold text-gray-600">Référence :</span>
                        <span class="text-lg font-bold text-indigo-700">{{ $loan->reference }}</span>
                    </div>
                    <div class="p-4 bg-pink-50 rounded-xl shadow hover:shadow-md transition">
                        <span class="block text-sm font-semibold text-gray-600">👤 Abonné :</span>
                        <span class="text-lg font-bold text-gray-900">{{ $loan->subscriber->name ?? '-' }}</span>
                    </div>
                    <div class="p-4 bg-green-50 rounded-xl shadow hover:shadow-md transition">
                        <span class="block text-sm font-semibold text-gray-600">📅 Date d'emprunt :</span>
                        <span class="text-lg font-bold text-green-700">{{ $loan->loan_date->format('d/m/Y') }}</span>
                    </div>
                    <div class="p-4 bg-yellow-50 rounded-xl shadow hover:shadow-md transition">
                        <span class="block text-sm font-semibold text-gray-600">🏛 Bibliothèque :</span>
                        <span class="text-lg font-bold text-yellow-700">{{ $loan->library->name ?? '-' }}</span>
                    </div>
                </div>

                <!-- Section Livres empruntés -->
                <h3 class="text-xl font-extrabold text-gray-800 mb-4 border-b pb-2">
                    📖 Livres empruntés
                </h3>
                <div class="overflow-x-auto rounded-lg shadow">
                    <table class="min-w-full bg-white border border-gray-200 rounded-lg overflow-hidden">
                        <thead class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Titre</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Catégorie</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Quantité</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Retour prévu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($loan->bookloans as $bookloan)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-3 font-medium text-gray-800">{{ $bookloan->book->title ?? '-' }}</td>
                                    <td class="px-6 py-3 text-gray-600">{{ $bookloan->category->name ?? '-' }}</td>
                                    <td class="px-6 py-3 text-center font-semibold text-indigo-600">{{ $bookloan->quantity }}</td>
                                    <td class="px-6 py-3 text-gray-700">
                                        {{ $bookloan->return_date ? $bookloan->return_date->format('d/m/Y') : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Bouton retour -->
                <div class="mt-8 flex flex-col md:flex-row justify-center items-center gap-4">
                    <a href="{{ route('loans.pdf', $loan->id) }}" 
                       class="inline-block bg-gradient-to-r from-green-500 to-green-700 
                              hover:from-green-600 hover:to-green-800 
                              text-white font-bold py-3 px-6 rounded-xl shadow-md transition">
                        ⬇️ Exporter en PDF
                    </a>
                    <a href="{{ route('loans.index') }}" 
                       class="inline-block bg-gradient-to-r from-blue-500 to-indigo-600 
                              hover:from-blue-600 hover:to-indigo-700 
                              text-white font-bold py-3 px-6 rounded-xl shadow-md transition">
                        ⬅ Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Animations -->
    <style>
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px);} to { opacity: 1; transform: translateY(0);} }
        @keyframes gradient-x {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        .animate-fade-in { animation: fadeIn 0.8s ease-in-out; }
        .animate-gradient-x { background-size: 200% 200%; animation: gradient-x 6s ease infinite; }
    </style>
</x-app-layout>

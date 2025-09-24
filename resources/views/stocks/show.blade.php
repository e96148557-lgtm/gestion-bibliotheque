<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white leading-tight 
                   bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 
                   p-4 rounded-xl shadow-lg animate-gradient-x relative overflow-hidden">
            <span class="relative z-10">📦 Détail du stock</span>
            <!-- Effet brillance -->
            <span class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent animate-shine"></span>
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-10 px-4 animate-fade-in">
        <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100 hover:shadow-2xl transition-all duration-500">

            <!-- Message succès -->
            @if(session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-6 shadow-md animate-pop flex items-center gap-2">
                    ✅ <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Retour -->
            <div class="mb-6">
                <a href="{{ route('stocks.index') }}" 
                   class="inline-flex items-center text-indigo-600 font-medium hover:text-indigo-800 transition gap-1">
                    ⬅ <span>Retour à la liste des stocks</span>
                </a>
            </div>

            <!-- Détails du stock -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="p-5 bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl hover:shadow-lg hover:scale-[1.02] transition transform duration-300">
                    <span class="block text-sm font-semibold text-gray-600">📕 Livre :</span>
                    <span class="text-lg font-bold text-gray-900">{{ $stock->book->titre ?? '-' }}</span>
                </div>

                <div class="p-5 bg-gradient-to-br from-pink-50 to-pink-100 rounded-xl hover:shadow-lg hover:scale-[1.02] transition transform duration-300">
                    <span class="block text-sm font-semibold text-gray-600">🏷 Catégorie :</span>
                    <span class="text-lg font-bold text-gray-900">
                        {{ $stock->book->categories->pluck('nom')->join(', ') ?? '-' }}
                    </span>
                </div>

                <div class="p-5 bg-gradient-to-br from-green-50 to-green-100 rounded-xl hover:shadow-lg hover:scale-[1.02] transition transform duration-300">
                    <span class="block text-sm font-semibold text-gray-600">🏛 Bibliothèque :</span>
                    <span class="text-lg font-bold text-gray-900">{{ $stock->library->nom ?? '-' }}</span>
                </div>

                <div class="p-5 bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl hover:shadow-lg hover:scale-[1.02] transition transform duration-300">
                    <span class="block text-sm font-semibold text-gray-600">📊 Quantité disponible :</span>
                    <span class="text-3xl font-extrabold text-yellow-700">{{ $stock->quantite }}</span>
                </div>

                <div class="p-5 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl hover:shadow-lg hover:scale-[1.01] transition transform duration-300 md:col-span-2">
                    <span class="block text-sm font-semibold text-gray-600">⏰ Dernière mise à jour :</span>
                    <span class="text-md font-medium text-gray-800">
                        {{ $stock->updated_at->format('d/m/Y H:i') }}
                    </span>
                </div>

            </div>
        </div>
    </div>

    <!-- Bouton flottant Ajouter (optionnel) -->
    <a href="{{ route('stocks.create') }}" 
       class="fixed bottom-6 right-6 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full shadow-lg p-4 text-2xl transition transform hover:scale-110 animate-pop">
        ➕
    </a>

    <!-- Animations custom -->
    <style>
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px);} to { opacity: 1; transform: translateY(0);} }
        @keyframes pop { 0% { transform: scale(0.9);} 50% { transform: scale(1.05);} 100% { transform: scale(1);} }
        @keyframes gradient-x {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        @keyframes shine {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        .animate-fade-in { animation: fadeIn 0.8s ease-in-out; }
        .animate-pop { animation: pop 0.5s ease-in-out; }
        .animate-gradient-x { background-size: 200% 200%; animation: gradient-x 6s ease infinite; }
        .animate-shine { animation: shine 2s linear infinite; }
    </style>
</x-app-layout>

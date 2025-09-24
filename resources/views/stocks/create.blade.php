
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Ajouter un stock') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white shadow rounded-lg p-8">
                @if(!isset($books) || !isset($salles) || !isset($etageres) || !isset($tiroirs))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        Erreur : Les données nécessaires n'ont pas été transmises à la vue.<br>
                        Merci d'accéder à cette page via le bouton ou le menu "Ajouter au stock".
                    </div>
                @else
                <form x-data="stockForm()" x-init="init()" action="{{ route('stocks.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="livre_id" class="block text-gray-700 font-semibold mb-2">Livre</label>
                        <select name="livre_id" id="livre_id" class="w-full border border-gray-300 rounded px-3 py-2" required>
                            <option value="">Sélectionner un livre</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}">{{ $book->title }} ({{ $book->author }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="salle_id" class="block text-gray-700 font-semibold mb-2">Salle</label>
                        <select x-model="selectedSalle" name="salle_id" id="salle_id" class="w-full border border-gray-300 rounded px-3 py-2" required>
                            <option value="">Sélectionner une salle</option>
                            @foreach($salles as $salle)
                                <option value="{{ $salle->id }}">{{ $salle->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="etagere_id" class="block text-gray-700 font-semibold mb-2">Étagère</label>
                        <select name="etagere_id" id="etagere_id" x-model="selectedEtagere" x-bind:disabled="!filteredEtageres.length" class="w-full border border-gray-300 rounded px-3 py-2" required>
                            <option value="">Sélectionner une étagère</option>
                            <template x-for="etagere in filteredEtageres" :key="etagere.id">
                                <option :value="etagere.id" x-text="etagere.name"></option>
                            </template>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="tiroir_id" class="block text-gray-700 font-semibold mb-2">Tiroir</label>
                        <select name="tiroir_id" id="tiroir_id" x-bind:disabled="!filteredTiroirs.length" class="w-full border border-gray-300 rounded px-3 py-2" required>
                            <option value="">Sélectionner un tiroir</option>
                            <template x-for="tiroir in filteredTiroirs" :key="tiroir.id">
                                <option :value="tiroir.id" x-text="tiroir.name"></option>
                            </template>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="quantite" class="block text-gray-700 font-semibold mb-2">Quantité</label>
                        <input type="number" name="quantite" id="quantite" min="0" class="w-full border border-gray-300 rounded px-3 py-2" required>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow">Enregistrer</button>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    function stockForm() {
        return {
            selectedSalle: "{{ old('salle_id') }}",
            selectedEtagere: "{{ old('etagere_id') }}",
            allEtageres: @json($etageres->map(fn($e) => ['id' => $e->id, 'name' => $e->name, 'salle_id' => $e->salle_id])),
            allTiroirs: @json($tiroirs->map(fn($t) => ['id' => $t->id, 'name' => $t->name, 'etagere_id' => $t->etagere_id])),
            get filteredEtageres() { return this.allEtageres.filter(e => String(e.salle_id) === String(this.selectedSalle)); },
            get filteredTiroirs() { return this.allTiroirs.filter(t => String(t.etagere_id) === String(this.selectedEtagere)); },
            init() {
                // noop
            }
        }
    }
</script>

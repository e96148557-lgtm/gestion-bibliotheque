<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un livre') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Titre -->
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700">Titre</label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                @error('title')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Auteur -->
                            <div>
                                <label for="author" class="block text-sm font-medium text-gray-700">Auteur</label>
                                <input type="text" name="author" id="author" value="{{ old('author') }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                @error('author')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Genre -->
                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700">Genre</label>
                                <input type="text" name="gender" id="gender" value="{{ old('gender') }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                @error('gender')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Maison d'édition -->
                            <div>
                                <label for="house" class="block text-sm font-medium text-gray-700">Maison d'édition</label>
                                <input type="text" name="house" id="house" value="{{ old('house') }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                @error('house')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>


                            <!-- Catégorie -->
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700">Catégorie</label>
                                <select name="category_id" id="category_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Sélectionner une catégorie</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Salle -->
                            <div x-data="bookForm()" x-init="init()">
                                <label for="salle_id" class="block text-sm font-medium text-gray-700">Salle</label>
                                <select x-model="selectedSalle" name="salle_id" id="salle_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Sélectionner une salle</option>
                                    @foreach($salles as $salle)
                                        <option value="{{ $salle->id }}">{{ $salle->name }}</option>
                                    @endforeach
                                </select>
                                @error('salle_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            

                            <!-- Étagère -->
                            <div>
                                <label for="etagere_id" class="block text-sm font-medium text-gray-700">Étagère</label>
                                <select name="etagere_id" id="etagere_id" x-model="selectedEtagere" x-bind:disabled="!filteredEtageres.length"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Sélectionner une étagère</option>
                                    <template x-for="etagere in filteredEtageres" :key="etagere.id">
                                        <option :value="etagere.id" x-text="etagere.name"></option>
                                    </template>
                                </select>
                                @error('etagere_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tiroir -->
                            <div>
                                <label for="tiroir_id" class="block text-sm font-medium text-gray-700">Tiroir</label>
                                <select name="tiroir_id" id="tiroir_id" x-bind:disabled="!filteredTiroirs.length"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Sélectionner un tiroir</option>
                                    <template x-for="tiroir in filteredTiroirs" :key="tiroir.id">
                                        <option :value="tiroir.id" x-text="tiroir.name"></option>
                                    </template>
                                </select>
                                @error('tiroir_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mt-6">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="4" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                       
                       

                        <!-- Boutons -->
                        <div class="mt-6 flex justify-end space-x-3">
                            <a href="{{ route('books.index') }}" 
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Annuler
                            </a>
                            <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Ajouter le livre
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    function bookForm() {
        return {
            selectedSalle: "{{ old('salle_id') }}",
            selectedEtagere: "{{ old('etagere_id') }}",
            allEtageres: @json($etageres->map(fn($e) => ['id' => $e->id, 'name' => $e->name, 'salle_id' => $e->salle_id])),
            allTiroirs: @json($tiroirs->map(fn($t) => ['id' => $t->id, 'name' => $t->name, 'etagere_id' => $t->etagere_id])),
            get filteredEtageres() { return this.allEtageres.filter(e => String(e.salle_id) === String(this.selectedSalle)); },
            get filteredTiroirs() { return this.allTiroirs.filter(t => String(t.etagere_id) === String(this.selectedEtagere)); },
            init() {
                // noop; Alpine.js auto-binds
            }
        }
    }
</script>

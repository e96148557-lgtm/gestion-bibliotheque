<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier un livre') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Titre -->
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700">Titre</label>
                                <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                @error('title')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Auteur -->
                            <div>
                                <label for="author" class="block text-sm font-medium text-gray-700">Auteur</label>
                                <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                @error('author')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Genre -->
                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700">Genre</label>
                                <input type="text" name="gender" id="gender" value="{{ old('gender', $book->gender) }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                @error('gender')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Maison d'édition -->
                            <div>
                                <label for="house" class="block text-sm font-medium text-gray-700">Maison d'édition</label>
                                <input type="text" name="house" id="house" value="{{ old('house', $book->house) }}" required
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
                                        <option value="{{ $category->id }}" {{ (old('category_id', $book->categories->first()->id ?? null) == $category->id) ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Salle -->
                            <div>
                                <label for="salle_id" class="block text-sm font-medium text-gray-700">Salle</label>
                                <select name="salle_id" id="salle_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Sélectionner une salle</option>
                                    @foreach($salles as $salle)
                                        <option value="{{ $salle->id }}" {{ (old('salle_id', $book->salle_id ?? null) == $salle->id) ? 'selected' : '' }}>
                                            {{ $salle->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('salle_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Étagère -->
                            <div>
                                <label for="etagere_id" class="block text-sm font-medium text-gray-700">Étagère</label>
                                <select name="etagere_id" id="etagere_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Sélectionner une étagère</option>
                                    @foreach($etageres as $etagere)
                                        <option value="{{ $etagere->id }}" {{ (old('etagere_id', $book->etagere_id ?? null) == $etagere->id) ? 'selected' : '' }}>
                                            {{ $etagere->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('etagere_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tiroir -->
                            <div>
                                <label for="tiroir_id" class="block text-sm font-medium text-gray-700">Tiroir</label>
                                <select name="tiroir_id" id="tiroir_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Sélectionner un tiroir</option>
                                    @foreach($tiroirs as $tiroir)
                                        <option value="{{ $tiroir->id }}" {{ (old('tiroir_id', $book->tiroir_id ?? null) == $tiroir->id) ? 'selected' : '' }}>
                                            {{ $tiroir->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tiroir_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mt-6">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="4" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $book->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- PDF -->
                        <div class="mt-6">
                            <label for="pdf" class="block text-sm font-medium text-gray-700">Fichier PDF (optionnel)</label>
                            <input type="file" name="pdf" id="pdf" accept="application/pdf"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('pdf')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @if($book->pdf_path)
                                <p class="mt-2 text-sm">
                                    PDF actuel: <a class="text-indigo-600 hover:underline" href="{{ Storage::disk('public')->url($book->pdf_path) }}" target="_blank">Télécharger</a>
                                </p>
                            @endif
                        </div>

                        <!-- Boutons -->
                        <div class="mt-6 flex justify-end space-x-3">
                            <a href="{{ route('books.index') }}" 
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Annuler
                            </a>
                            <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

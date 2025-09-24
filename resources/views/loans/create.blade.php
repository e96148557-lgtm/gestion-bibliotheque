<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Nouvel emprunt') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white shadow rounded-lg p-8">
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('loans.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="subscriber_id" class="block text-gray-700 font-semibold mb-2">Abonné</label>
                        <select name="subscriber_id" id="subscriber_id" class="w-full border border-gray-300 rounded px-3 py-2" required>
                            <option value="">Sélectionner un abonné</option>
                            @foreach($subscribers as $subscriber)
                                <option value="{{ $subscriber->id }}">{{ $subscriber->name }} ({{ $subscriber->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="loan_date" class="block text-gray-700 font-semibold mb-2">Date d'emprunt</label>
                        <input type="date" name="loan_date" id="loan_date" class="w-full border border-gray-300 rounded px-3 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Livres à emprunter</label>
                        <div id="books-list" class="space-y-3">
                            <div class="flex flex-col md:flex-row md:items-center gap-2 p-4 bg-blue-50 border border-blue-200 rounded-lg shadow-sm">
                                <select name="books[0][book_id]" class="book-select w-full md:w-1/2 border-2 border-blue-300 focus:border-blue-500 rounded px-3 py-2 text-blue-900 font-semibold bg-white transition-all duration-150" required onchange="updateBookOptions()">
                                    <option value="">Sélectionner un livre</option>
                                    @foreach($books as $book)
                                        <option value="{{ $book->id }}">{{ $book->title }}</option>
                                    @endforeach
                                </select>
                                <input type="number" name="books[0][quantity]" min="1" class="w-24 border-2 border-blue-300 focus:border-blue-500 rounded px-3 py-2 text-blue-900 font-semibold bg-white transition-all duration-150" placeholder="Qté" required>
                                <input type="date" name="books[0][return_date]" class="border-2 border-blue-300 focus:border-blue-500 rounded px-3 py-2 text-blue-900 font-semibold bg-white transition-all duration-150" required>
                            </div>
                        </div>
                        <button type="button" id="add-book-btn" class="mt-3 mb-2 bg-gradient-to-r from-indigo-500 to-blue-600 hover:from-indigo-600 hover:to-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow transition-all duration-200 flex items-center gap-2" onclick="addBookField()">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Ajouter un deuxième livre
                        </button>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow">Enregistrer l'emprunt</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let bookIndex = 1;
        function addBookField() {
            if (bookIndex >= 2) return; // Limite à 2 livres
            const booksList = document.getElementById('books-list');
            const div = document.createElement('div');
            div.className = 'flex flex-col md:flex-row md:items-center gap-2 p-4 bg-blue-50 border border-blue-200 rounded-lg shadow-sm';
            div.innerHTML = `
                <select name="books[${bookIndex}][book_id]" class="book-select w-full md:w-1/2 border-2 border-blue-300 focus:border-blue-500 rounded px-3 py-2 text-blue-900 font-semibold bg-white transition-all duration-150" required onchange="updateBookOptions()">
                    <option value="">Sélectionner un livre</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}">{{ $book->title }}</option>
                    @endforeach
                </select>
                <input type="number" name="books[${bookIndex}][quantity]" min="1" class="w-24 border-2 border-blue-300 focus:border-blue-500 rounded px-3 py-2 text-blue-900 font-semibold bg-white transition-all duration-150" placeholder="Qté" required>
                <input type="date" name="books[${bookIndex}][return_date]" class="border-2 border-blue-300 focus:border-blue-500 rounded px-3 py-2 text-blue-900 font-semibold bg-white transition-all duration-150" required>
            `;
            booksList.appendChild(div);
            bookIndex++;
            if (bookIndex >= 2) {
                document.getElementById('add-book-btn').style.display = 'none';
            }
            updateBookOptions();
        }

        function updateBookOptions() {
            // Empêche de choisir deux fois le même livre
            const selects = document.querySelectorAll('.book-select');
            const selectedValues = Array.from(selects).map(s => s.value).filter(v => v);
            selects.forEach(select => {
                Array.from(select.options).forEach(option => {
                    if (option.value && selectedValues.includes(option.value) && select.value !== option.value) {
                        option.disabled = true;
                    } else {
                        option.disabled = false;
                    }
                });
            });
        }
    </script>
</x-app-layout>

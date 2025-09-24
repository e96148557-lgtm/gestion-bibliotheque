<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">
			{{ __('Ajouter un tiroir') }}
		</h2>
	</x-slot>

	<div class="py-12">
		<div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6">
					<form method="POST" action="{{ route('tiroirs.store') }}">
						@csrf

						<div class="mb-4">
							<label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
							<input id="name" name="name" type="text" value="{{ old('name') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
							@error('name')
								<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
							@enderror
						</div>

						<div class="mb-4">
							<label for="etagere_id" class="block text-sm font-medium text-gray-700">Étagère</label>
							<select id="etagere_id" name="etagere_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
								<option value="">Sélectionner une étagère</option>
								@foreach($etageres as $etagere)
									<option value="{{ $etagere->id }}" {{ old('etagere_id') == $etagere->id ? 'selected' : '' }}>
										{{ $etagere->name }} (Salle: {{ $etagere->salle->name }})
									</option>
								@endforeach
							</select>
							@error('etagere_id')
								<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
							@enderror
						</div>

						<div class="flex justify-end space-x-3">
							<a href="{{ route('tiroirs.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">Annuler</a>
							<button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded">Enregistrer</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>


















<x-app-layout>
	<x-slot name="header">
		<div class="flex justify-between items-center">
			<h2 class="font-semibold text-xl text-gray-800 leading-tight">
				{{ __('Gestion des Salles') }}
			</h2>
			<a href="{{ route('salles.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded">Ajouter une salle</a>
		</div>
	</x-slot>

	<div class="py-12">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6">
					@if(session('success'))
						<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
					@endif

					@if($salles->count() > 0)
						<div class="overflow-x-auto">
							<table class="min-w-full divide-y divide-gray-200">
								<thead class="bg-gray-50">
									<tr>
										<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
										<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Créée le</th>
										<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
									</tr>
								</thead>
								<tbody class="bg-white divide-y divide-gray-200">
									@foreach($salles as $salle)
										<tr>
											<td class="px-6 py-4 whitespace-nowrap">{{ $salle->name }}</td>
											<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $salle->created_at->format('d/m/Y') }}</td>
											<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
												<div class="flex gap-2">
													<a href="{{ route('salles.edit', $salle) }}" class="text-indigo-600 hover:text-indigo-900">Modifier</a>
													<form action="{{ route('salles.destroy', $salle) }}" method="POST" onsubmit="return confirm('Supprimer cette salle ?')">
														@csrf
														@method('DELETE')
														<button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
													</form>
												</div>
											</td>
										</tr>
									@endforeach
								</tbody>
							</table>
						</div>
						<div class="mt-4">{{ $salles->links() }}</div>
					@else
						<div class="text-center py-8">
							<p class="text-gray-500 text-lg">Aucune salle</p>
							<a href="{{ route('salles.create') }}" class="mt-4 inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded">Ajouter la première salle</a>
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
</x-app-layout>



<x-app-layout>
	<x-slot name="header">
		<div class="flex justify-between items-center">
			<h2 class="font-semibold text-xl text-gray-800 leading-tight">
				{{ __('Gestion des Tiroirs') }}
			</h2>
			<a href="{{ route('tiroirs.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded">Ajouter un tiroir</a>
		</div>
	</x-slot>

	<div class="py-12">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6">
					@if(session('success'))
						<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
					@endif

					@if($tiroirs->count() > 0)
						<div class="overflow-x-auto">
							<table class="min-w-full divide-y divide-gray-200">
								<thead class="bg-gray-50">
									<tr>
										<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
										<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étagère</th>
										
									</tr>
								</thead>
								<tbody class="bg-white divide-y divide-gray-200">
									@foreach($tiroirs as $tiroir)
										<tr>
											<td class="px-6 py-4 whitespace-nowrap">{{ $tiroir->name }}</td>
											<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $tiroir->etagere->name ?? 'N/A' }}</td>
											
											</td>
										</tr>
									@endforeach
								</tbody>
							</table>
						</div>
						<div class="mt-4">{{ $tiroirs->links() }}</div>
					@else
						<div class="text-center py-8">
							<p class="text-gray-500 text-lg">Aucun tiroir</p>
							<a href="{{ route('tiroirs.create') }}" class="mt-4 inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded">Ajouter le premier tiroir</a>
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
</x-app-layout>



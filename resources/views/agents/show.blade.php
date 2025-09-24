<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Détails de l\'Agent') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('agents.edit', $agent) }}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    Modifier
                </a>
                <a href="{{ route('agents.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Informations principales -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Informations personnelles</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Nom complet :</span>
                                    <p class="text-sm text-gray-900">{{ $agent->name }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Email :</span>
                                    <p class="text-sm text-gray-900">{{ $agent->email }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Date de création :</span>
                                    <p class="text-sm text-gray-900">{{ $agent->created_at->format('d/m/Y à H:i') }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Dernière connexion :</span>
                                    <p class="text-sm text-gray-900">{{ $agent->updated_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Informations professionnelles</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Rôle :</span>
                                    @php
                                        $roleColors = [
                                            'gestionnaire_principal' => 'bg-purple-100 text-purple-800',
                                            'charge_enregistrement' => 'bg-blue-100 text-blue-800',
                                            'charge_emprunts' => 'bg-green-100 text-green-800',
                                            'agent' => 'bg-gray-100 text-gray-800'
                                        ];
                                        $roleLabels = [
                                            'gestionnaire_principal' => 'Gestionnaire Principal',
                                            'charge_enregistrement' => 'Chargé de l\'enregistrement des livres',
                                            'charge_emprunts' => 'Chargé des emprunts et retours',
                                            'agent' => 'Agent'
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $roleColors[$agent->role] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $roleLabels[$agent->role] ?? ucfirst($agent->role) }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Bibliothèque :</span>
                                    <p class="text-sm text-gray-900">{{ $agent->library->name ?? 'Non assigné' }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Statut :</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Actif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description du rôle -->
                    <div class="bg-blue-50 p-4 rounded-lg mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Description du rôle</h3>
                        @php
                            $roleDescriptions = [
                                'gestionnaire_principal' => 'Accès complet à toutes les fonctionnalités de la plateforme. Peut gérer les agents, les bibliothèques, et toutes les opérations.',
                                'charge_enregistrement' => 'Responsable de l\'enregistrement des livres, de la gestion des catégories et du stock. Peut ajouter, modifier et supprimer des livres.',
                                'charge_emprunts' => 'Responsable de la gestion des abonnés, des emprunts et des retours. Peut créer des emprunts et gérer les retours.',
                                'agent' => 'Accès limité aux fonctionnalités de base. Peut consulter les informations mais avec des permissions restreintes.'
                            ];
                        @endphp
                        <p class="text-sm text-gray-700">{{ $roleDescriptions[$agent->role] ?? 'Aucune description disponible pour ce rôle.' }}</p>
                    </div>

                    <!-- Permissions -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Permissions</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @php
                                $permissions = [
                                    'gestionnaire_principal' => [
                                        'Gestion des agents' => true,
                                        'Gestion des bibliothèques' => true,
                                        'Gestion des livres' => true,
                                        'Gestion des catégories' => true,
                                        'Gestion du stock' => true,
                                        'Gestion des abonnés' => true,
                                        'Gestion des emprunts' => true,
                                        'Rapports et statistiques' => true
                                    ],
                                    'charge_enregistrement' => [
                                        'Gestion des agents' => false,
                                        'Gestion des bibliothèques' => false,
                                        'Gestion des livres' => true,
                                        'Gestion des catégories' => true,
                                        'Gestion du stock' => true,
                                        'Gestion des abonnés' => false,
                                        'Gestion des emprunts' => false,
                                        'Rapports et statistiques' => true
                                    ],
                                    'charge_emprunts' => [
                                        'Gestion des agents' => false,
                                        'Gestion des bibliothèques' => false,
                                        'Gestion des livres' => false,
                                        'Gestion des catégories' => false,
                                        'Gestion du stock' => false,
                                        'Gestion des abonnés' => true,
                                        'Gestion des emprunts' => true,
                                        'Rapports et statistiques' => true
                                    ],
                                    'agent' => [
                                        'Gestion des agents' => false,
                                        'Gestion des bibliothèques' => false,
                                        'Gestion des livres' => false,
                                        'Gestion des catégories' => false,
                                        'Gestion du stock' => false,
                                        'Gestion des abonnés' => false,
                                        'Gestion des emprunts' => false,
                                        'Rapports et statistiques' => false
                                    ]
                                ];
                            @endphp
                            @foreach($permissions[$agent->role] ?? [] as $permission => $hasAccess)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-700">{{ $permission }}</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $hasAccess ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $hasAccess ? 'Autorisé' : 'Non autorisé' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

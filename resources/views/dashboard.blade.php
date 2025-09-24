<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <h2 class="font-bold text-2xl md:text-3xl text-slate-800 animate-slide-in-down">
                 {{ __('Tableau de bord') }}
            </h2>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 animate-fade-in-up">
                <a href="{{ route('loans.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-white shadow-lg transition-all duration-300 hover:bg-indigo-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    {{ __('Nouvel emprunt') }}
                </a>
                <a href="{{ route('books.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-indigo-200 bg-white px-5 py-3 text-indigo-700 shadow-md transition-all duration-300 hover:bg-indigo-50 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2">
                    {{ __('Ajouter un livre') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10 md:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 md:space-y-12">

            <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden transform transition-transform duration-500 hover:scale-[1.01]">
                <div class="p-6 md:p-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 md:gap-8">

                    <div class="flex-1 animate-fade-in">
                        <h3 class="text-3xl font-extrabold text-slate-800 mb-2 flex items-center gap-3">
                            {{ __('Bienvenue,') }} 
                            <span class="text-indigo-600 animate-pulse-slow">
                                {{ auth()->user()->name }}
                            </span>
                        </h3>
                        <p class="text-base text-slate-600 flex items-center gap-2">
                            {{ __('Rôle') }} :
                            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-medium border border-slate-300 bg-slate-200 text-slate-800 shadow-sm">
                                🛡️ {{ \App\Helpers\PermissionHelper::getRoleLabel(auth()->user()->role) }}
                            </span>
                        </p>
                    </div>

                    <div class="p-6 rounded-3xl bg-gradient-to-br from-indigo-50 via-white to-indigo-100 border border-indigo-200 shadow-inner w-full lg:w-1/2 animate-slide-in-right">
                        <h4 class="text-base font-bold text-indigo-800 mb-4 flex items-center gap-2">
                            🔐 {{ __('Permissions') }}
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            @php
                                $permissions = \App\Helpers\PermissionHelper::getPermissionsByRole(auth()->user()->role);
                                $permissionLabels = [
                                    'manage_books' => 'Gestion des livres',
                                    'manage_categories' => 'Gestion des catégories',
                                    'manage_stock' => 'Gestion du stock',
                                    'manage_subscribers' => 'Gestion des abonnés',
                                    'manage_loans' => 'Gestion des emprunts',
                                    'manage_agents' => 'Gestion des agents',
                                    'view_reports' => 'Voir les rapports',
                                ];
                            @endphp
                            @foreach($permissionLabels as $permission => $label)
                                <div class="flex items-center justify-between px-4 py-3 bg-white rounded-xl border border-slate-200 shadow-sm transition-all duration-300 hover:shadow-lg hover:border-indigo-300">
                                    <span class="text-slate-800 font-medium">{{ $label }}</span>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold tracking-wide
                                        {{ $permissions[$permission] ?? false 
                                            ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' 
                                            : 'bg-rose-100 text-rose-700 border border-rose-200' }}">
                                        {{ $permissions[$permission] ?? false ? '✔ Autorisé' : '✖ Refusé' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                @php
                    $cards = [
                        ['label'=>'Total Livres','value'=>$stats['total_books'],'icon'=>'📘','animation_delay'=>'0s'],
                        ['label'=>'Total Abonnés','value'=>$stats['total_subscribers'],'icon'=>'👥','animation_delay'=>'0.1s'],
                        ['label'=>'Emprunts Actifs','value'=>$stats['active_loans'],'icon'=>'📖','animation_delay'=>'0.2s'],
                        ['label'=>'Total Stock','value'=>$stats['total_stock'],'icon'=>'📦','animation_delay'=>'0.3s'],
                    ];
                @endphp
                @foreach($cards as $card)
                    <x-stat-card class="animate-card-pop-in" style="animation-delay: {{ $card['animation_delay'] }}" :label="$card['label']" :value="$card['value']" :icon="$card['icon']">
                        <p class="text-xs text-slate-500 mt-1">
                            {{ __('Dernière mise à jour') }} · {{ now()->format('d/m/Y') }}
                        </p>
                    </x-stat-card>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8">
                
                <div class="bg-white shadow-xl rounded-2xl p-6 md:p-8 border border-slate-200 animate-slide-in-left">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">📕 {{ __('Livres récents') }}</h3>
                        <a href="{{ route('books.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors">
                            {{ __('Voir tout') }} &rarr;
                        </a>
                    </div>
                    @if($recent_books->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left text-slate-500 border-b border-slate-200">
                                        <th class="py-3 pr-4">{{ __('Titre') }}</th>
                                        <th class="py-3 pr-4">{{ __('Auteur') }}</th>
                                        <th class="py-3 pr-0 text-right">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    @foreach($recent_books as $book)
                                    <tr class="transition-colors duration-200 hover:bg-slate-50">
                                        <td class="py-3 pr-4 font-medium text-slate-900">{{ $book->title }}</td>
                                        <td class="py-3 pr-4 text-slate-600">{{ $book->author }}</td>
                                        <td class="py-3 pr-0 text-right">
                                            <a href="{{ route('books.show', $book) }}" class="inline-flex items-center px-3 py-1.5 rounded-md text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                                                {{ __('Voir') }}
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-8 text-center text-slate-500 italic">
                            <p>Aucun livre récent 📭</p>
                        </div>
                    @endif
                </div>

                <div class="bg-white shadow-xl rounded-2xl p-6 md:p-8 border border-slate-200 animate-slide-in-right">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">📑 {{ __('Emprunts récents') }}</h3>
                        <a href="{{ route('loans.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors">
                            {{ __('Voir tout') }} &rarr;
                        </a>
                    </div>
                    @if($recent_loans->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left text-slate-500 border-b border-slate-200">
                                        <th class="py-3 pr-4">{{ __('Référence') }}</th>
                                        <th class="py-3 pr-4">{{ __('Abonné') }}</th>
                                        <th class="py-3 pr-0 text-right">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    @foreach($recent_loans as $loan)
                                    <tr class="transition-colors duration-200 hover:bg-slate-50">
                                        <td class="py-3 pr-4 font-medium text-slate-900">{{ $loan->reference }}</td>
                                        <td class="py-3 pr-4 text-slate-600">{{ $loan->subscriber->name }}</td>
                                        <td class="py-3 pr-0 text-right">
                                            <a href="{{ route('loans.show', $loan) }}" class="inline-flex items-center px-3 py-1.5 rounded-md text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                                                {{ __('Voir') }}
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-8 text-center text-slate-500 italic">
                            <p>Aucun emprunt récent 📭</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideInLeft { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes slideInRight { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes pulseSlow { 0%, 100% { opacity: 1; } 50% { opacity: .7; } }
        @keyframes cardPopIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        
        .animate-fade-in { animation: fadeIn 0.6s ease-out forwards; }
        .animate-slide-in-down { animation: slideInDown 0.8s ease-out forwards; }
        .animate-fade-in-up { animation: slideInUp 0.8s ease-out forwards; }
        .animate-slide-in-left { animation: slideInLeft 0.8s ease-out forwards; }
        .animate-slide-in-right { animation: slideInRight 0.8s ease-out forwards; }
        .animate-pulse-slow { animation: pulseSlow 3s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        .animate-card-pop-in { animation: cardPopIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const counters = document.querySelectorAll('.kpi-value[data-target]');
            const easeOutQuad = t => t * (2 - t);
            counters.forEach(el => {
                const target = parseInt(el.dataset.target || '0', 10);
                if (!target || isNaN(target)) return;
                let start = 0;
                const duration = 700;
                const startTime = performance.now();
                const step = (now) => {
                    const progress = Math.min((now - startTime) / duration, 1);
                    const value = Math.floor(easeOutQuad(progress) * target);
                    el.textContent = value.toLocaleString('fr-FR');
                    if (progress < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            });
            
            // Animation au défilement
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('opacity-0', 'translate-y-4');
                        entry.target.classList.add('animate-fade-in-up');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.reveal-on-scroll').forEach(section => {
                section.classList.add('opacity-0', 'translate-y-4');
                observer.observe(section);
            });
        });
    </script>
</x-app-layout>
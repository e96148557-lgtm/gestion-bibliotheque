<aside class="w-64 bg-white text-slate-700 min-h-screen sticky top-0 shadow-2xl border-r border-slate-200 transform transition-transform duration-300 -translate-x-full md:translate-x-0">
    <div class="flex flex-col h-screen">

        <div class="h-16 flex items-center px-4 border-b border-slate-200">
            <a href="{{ route('dashboard') }}" class="text-slate-900 font-extrabold text-xl flex items-center gap-2 hover:scale-105 transition-transform duration-300">
                📚 <span class="tracking-wide">Bibliothèque</span>
            </a>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-2">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="flex items-center gap-3 px-4 py-2 rounded-xl text-slate-700 hover:bg-slate-100 transition-all duration-200 w-full font-medium">
                <span>📊</span> {{ __('Tableau de bord') }}
            </x-nav-link>

            <h3 class="px-4 pt-4 pb-2 text-xs font-semibold uppercase text-slate-400">
                {{ __('Gestion') }}
            </h3>
            
            @if(\App\Helpers\PermissionHelper::can('manage_books'))
                <x-nav-link :href="route('books.index')" :active="request()->routeIs('books.*')"
                    class="flex items-center gap-3 px-4 py-2 rounded-xl text-slate-700 hover:bg-slate-100 transition-all duration-200 w-full font-medium">
                    <span>📖</span> {{ __('Livres') }}
                </x-nav-link>
            @endif

            @if(\App\Helpers\PermissionHelper::can('manage_subscribers'))
                <x-nav-link :href="route('subscribers.index')" :active="request()->routeIs('subscribers.*')"
                    class="flex items-center gap-3 px-4 py-2 rounded-xl text-slate-700 hover:bg-slate-100 transition-all duration-200 w-full font-medium">
                    <span>👥</span> {{ __('Abonnés') }}
                </x-nav-link>
            @endif

            @if(\App\Helpers\PermissionHelper::can('manage_loans'))
                <x-nav-link :href="route('loans.index')" :active="request()->routeIs('loans.*')"
                    class="flex items-center gap-3 px-4 py-2 rounded-xl text-slate-700 hover:bg-slate-100 transition-all duration-200 w-full font-medium">
                    <span>📑</span> {{ __('Emprunts') }}
                </x-nav-link>
            @endif

            @if(\App\Helpers\PermissionHelper::can('manage_stock'))
                <x-nav-link :href="route('stocks.index')" :active="request()->routeIs('stocks.*')"
                    class="flex items-center gap-3 px-4 py-2 rounded-xl text-slate-700 hover:bg-slate-100 transition-all duration-200 w-full font-medium">
                    <span>📦</span> {{ __('Stocks') }}
                </x-nav-link>
            @endif

            @if(\App\Helpers\PermissionHelper::can('manage_agents'))
                <x-nav-link :href="route('agents.index')" :active="request()->routeIs('agents.*')"
                    class="flex items-center gap-3 px-4 py-2 rounded-xl text-slate-700 hover:bg-slate-100 transition-all duration-200 w-full font-medium">
                    <span>🧑</span> {{ __('Agents') }}
                </x-nav-link>
            @endif
        </nav>

        <div class="mt-auto border-t border-slate-200 p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm font-semibold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 transition-all shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    {{ __('Se déconnecter') }}
                </button>
            </form>
        </div>
    </div>
</aside>
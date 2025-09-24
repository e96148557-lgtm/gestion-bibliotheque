<x-guest-layout>
   
            <div class="text-center mb-8">
                <div class="flex justify-center items-center mb-2">
                    <svg class="h-12 w-12 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.438 9.248 5 7.5 5S4.168 5.438 3 6.253v13C4.168 18.562 5.752 18 7.5 18s3.332.438 4.5 1.253m0-13C13.168 5.438 14.752 5 16.5 5S19.832 5.438 21 6.253v13C19.832 18.562 18.248 18 16.5 18s-3.332.438-4.5 1.253"></path>
                    </svg>
                </div>
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">Connexion</h1>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Accédez à votre espace bibliothèque</p>
            </div>

            <x-auth-session-status class="mb-6" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-5">
                    <x-input-label for="email" :value="__('Email')" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input 
                        id="email" 
                        class="block mt-1 w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors duration-200" 
                        type="email" 
                        name="email" 
                        :value="old('email')" 
                        required 
                        autofocus 
                        autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600 dark:text-red-400" />
                </div>

                <div class="mb-6">
                    <x-input-label for="password" :value="__('Mot de passe')" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input 
                        id="password" 
                        class="block mt-1 w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-colors duration-200" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600 dark:text-red-400" />
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label for="remember_me" class="inline-flex items-center text-sm text-gray-600 dark:text-gray-400">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 dark:border-gray-600 text-indigo-600 dark:text-indigo-500 shadow-sm focus:ring-indigo-500" name="remember">
                        <span class="ml-2 font-medium">Se souvenir de moi</span>
                    </label>

                    @if (\Illuminate\Support\Facades\Route::has('password.request'))
                        <a class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-500 font-medium transition duration-200" href="{{ route('password.request') }}">
                            Mot de passe oublié ?
                        </a>
                    @endif
                </div>

                <x-primary-button class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg transition transform hover:scale-105 duration-200">
                    {{ __('Se connecter') }}
                </x-primary-button>
            </form>

            <div class="mt-8 text-center text-sm text-gray-600 dark:text-gray-400">
                <span>Nouvelle bibliothèque ?</span>
                <a href="{{ route('libraries.register') }}" class="ml-1 text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-500 font-semibold transition duration-200">Inscrire une bibliothèque</a>
            </div>
      
</x-guest-layout>
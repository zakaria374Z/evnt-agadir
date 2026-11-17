<header x-data="{ open: false }" class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">

        <div class="flex items-center gap-8">
            {{-- Logo --}}
            <a href="{{ route('evenements.index') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-base font-bold text-amber-400 shadow-sm">A</span>
                <span class="text-lg font-bold tracking-tight text-slate-900">Agadir<span class="text-blue-700">Events</span></span>
            </a>

            {{-- Liens (grand écran) --}}
            <nav class="hidden items-center gap-1 lg:flex">
                <x-nav-item :href="route('evenements.index')"
                    :active="request()->routeIs('evenements.index', 'evenements.show', 'evenements.create', 'evenements.edit', 'evenements.etapes.*', 'etapes.edit')">
                    Mes demandes
                </x-nav-item>
                <x-nav-item :href="route('evenements.archives')" :active="request()->routeIs('evenements.archives')">
                    Archives
                </x-nav-item>

                @can('viewAny', \App\Models\Evenement::class)
                    <x-nav-item :href="route('dossiers.index')" :active="request()->routeIs('dossiers.*')">
                        Dossiers à examiner
                    </x-nav-item>
                @endcan

                @can('viewAll', \App\Models\Evenement::class)
                    <x-nav-item :href="route('supervision.index')" :active="request()->routeIs('supervision.*')">
                        Vue globale
                    </x-nav-item>
                @endcan

                @can('viewAny', \App\Models\User::class)
                    <x-nav-item :href="route('users.index')" :active="request()->routeIs('users.*')">
                        Utilisateurs
                    </x-nav-item>
                @endcan
            </nav>
        </div>

        {{-- Menu utilisateur (grand écran) --}}
        <div class="relative hidden lg:block" x-data="{ menu: false }" @click.outside="menu = false" @keydown.escape.window="menu = false">
            <button type="button" @click="menu = ! menu"
                    class="flex items-center gap-3 rounded-full py-1 pl-1 pr-3 transition-colors hover:bg-slate-100">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-sm font-bold text-amber-400">
                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                </span>
                <span class="text-left leading-tight">
                    <span class="block text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</span>
                    <span class="block text-xs text-slate-500">{{ auth()->user()->role->label() }}</span>
                </span>
                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                </svg>
            </button>

            <div x-show="menu" x-transition style="display: none;"
                 class="absolute right-0 mt-2 w-60 origin-top-right rounded-xl bg-white p-1.5 shadow-lg ring-1 ring-slate-900/5">
                <div class="px-3 py-2">
                    <p class="truncate text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                </div>
                <div class="my-1 border-t border-slate-100"></div>
                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Mon profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="block w-full rounded-lg px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">Déconnexion</button>
                </form>
            </div>
        </div>

        {{-- Bouton menu (mobile) --}}
        <button type="button" @click="open = ! open" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Menu">
            <svg x-show="! open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg x-show="open" style="display: none;" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
    </div>

    {{-- Menu mobile --}}
    <div x-show="open" x-transition style="display: none;" class="border-t border-slate-200 bg-white lg:hidden">
        <div class="space-y-1 px-4 py-3">
            <x-nav-item block :href="route('evenements.index')" :active="request()->routeIs('evenements.index')">Mes demandes</x-nav-item>
            <x-nav-item block :href="route('evenements.archives')" :active="request()->routeIs('evenements.archives')">Archives</x-nav-item>

            @can('viewAny', \App\Models\Evenement::class)
                <x-nav-item block :href="route('dossiers.index')" :active="request()->routeIs('dossiers.*')">Dossiers à examiner</x-nav-item>
            @endcan

            @can('viewAll', \App\Models\Evenement::class)
                <x-nav-item block :href="route('supervision.index')" :active="request()->routeIs('supervision.*')">Vue globale</x-nav-item>
            @endcan

            @can('viewAny', \App\Models\User::class)
                <x-nav-item block :href="route('users.index')" :active="request()->routeIs('users.*')">Utilisateurs</x-nav-item>
            @endcan
        </div>

        <div class="border-t border-slate-100 px-4 py-4">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-900 text-sm font-bold text-amber-400">
                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-slate-500">{{ auth()->user()->role->label() }} · {{ auth()->user()->email }}</p>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Mon profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="block w-full rounded-lg px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">Déconnexion</button>
                </form>
            </div>
        </div>
    </div>
</header>
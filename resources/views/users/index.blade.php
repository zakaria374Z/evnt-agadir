<x-app-layout title="Utilisateurs" :subtitle="$users->total().' compte(s)'">
    <x-slot name="actions">
        <x-btn variant="accent" :href="route('users.create')">+ Nouveau compte</x-btn>
    </x-slot>

    <x-container>
        <x-card class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Utilisateur</th>
                            <th class="px-6 py-3">Rôle et état</th>
                            <th class="px-6 py-3">Demandes</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            <tr class="transition-colors hover:bg-slate-50/70 {{ $user->isBlocked() ? 'bg-slate-50' : '' }}">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-bold
                                            {{ $user->isBlocked() ? 'bg-slate-200 text-slate-500' : 'bg-blue-50 text-blue-700' }}">
                                            {{ mb_strtoupper(mb_substr($user->name, 0, 2)) }}
                                        </span>
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <x-badge :value="$user->role" />
                                        @if ($user->isBlocked())
                                            <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">Bloqué</span>
                                        @endif
                                        @if ($user->admin_note)
                                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">Remarque</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $user->evenements_count }}</td>
                                <td class="px-6 py-4">
                                    @can('update', $user)
                                        <div class="flex items-center justify-end gap-2">
                                            <form method="POST" action="{{ route('users.role', $user) }}" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <x-select name="role" class="w-44">
                                                    @foreach (\App\Enums\UserRole::cases() as $r)
                                                        <option value="{{ $r->value }}" @selected($user->role === $r)>{{ $r->label() }}</option>
                                                    @endforeach
                                                </x-select>
                                                <x-btn variant="secondary" size="sm">Enregistrer</x-btn>
                                            </form>
                                            <x-btn variant="ghost" size="sm" :href="route('users.edit', $user)">Gérer</x-btn>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-end gap-2">
                                            <span class="text-xs text-slate-400">Votre compte</span>
                                            <x-btn variant="ghost" size="sm" :href="route('profile.edit')">Mon profil</x-btn>
                                        </div>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-12 text-center text-slate-500">Aucun utilisateur.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        {{ $users->links() }}
    </x-container>
</x-app-layout>
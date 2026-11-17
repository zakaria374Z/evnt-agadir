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
                            <th class="px-6 py-3">Rôle</th>
                            <th class="px-6 py-3">Demandes</th>
                            <th class="px-6 py-3 text-right">Modifier le rôle</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            <tr class="transition-colors hover:bg-slate-50/70">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-700">
                                            {{ mb_strtoupper(mb_substr($user->name, 0, 2)) }}
                                        </span>
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4"><x-badge :value="$user->role" /></td>
                                <td class="px-6 py-4 text-slate-600">{{ $user->evenements_count }}</td>
                                <td class="px-6 py-4">
                                    @can('update', $user)
                                        <form method="POST" action="{{ route('users.role', $user) }}"
                                              class="flex items-center justify-end gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <x-select name="role" class="w-44">
                                                @foreach (\App\Enums\UserRole::cases() as $r)
                                                    <option value="{{ $r->value }}" @selected($user->role === $r)>{{ $r->label() }}</option>
                                                @endforeach
                                            </x-select>
                                            <x-btn variant="secondary" size="sm">Enregistrer</x-btn>
                                        </form>
                                    @else
                                        <p class="text-right text-xs text-slate-400">Votre compte</p>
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
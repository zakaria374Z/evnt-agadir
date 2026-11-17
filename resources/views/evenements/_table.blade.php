<x-card class="overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-6 py-3">Événement</th>
                    @if (in_array($mode, ['review', 'all']))
                        <th class="px-6 py-3">Organisateur</th>
                    @endif
                    <th class="px-6 py-3">Dates</th>
                    <th class="px-6 py-3">Statut</th>
                    <th class="px-6 py-3">Priorité</th>
                    <th class="px-6 py-3">Étapes</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($evenements as $evenement)
                    <tr class="transition-colors hover:bg-slate-50/70">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-sm font-bold
                                    {{ $evenement->trashed() ? 'bg-slate-100 text-slate-400' : 'bg-blue-50 text-blue-700' }}">
                                    {{ mb_strtoupper(mb_substr($evenement->title, 0, 2)) }}
                                </span>
                                <div class="min-w-0">
                                    @if ($evenement->trashed())
                                        <p class="font-semibold text-slate-500">{{ $evenement->title }}</p>
                                    @else
                                        <a href="{{ route('evenements.show', $evenement) }}"
                                           class="font-semibold text-slate-900 hover:text-blue-700">{{ $evenement->title }}</a>
                                    @endif
                                    <p class="truncate text-xs text-slate-500">{{ $evenement->type->label() }} · {{ $evenement->neighborhood }}</p>
                                </div>
                            </div>
                        </td>

                        @if (in_array($mode, ['review', 'all']))
                            <td class="whitespace-nowrap px-6 py-4 text-slate-700">{{ $evenement->user->name }}</td>
                        @endif

                        <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                            {{ $evenement->start_date->format('d/m/Y') }} – {{ $evenement->end_date->format('d/m/Y') }}
                        </td>

                        <td class="whitespace-nowrap px-6 py-4">
                            <x-badge :value="$evenement->status" />
                            @if ($evenement->trashed())
                                <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600">Archivée</span>
                            @endif
                        </td>

                        <td class="whitespace-nowrap px-6 py-4"><x-badge :value="$evenement->priority" /></td>

                        <td class="whitespace-nowrap px-6 py-4">
                            <span class="inline-flex h-6 min-w-6 items-center justify-center rounded-full bg-slate-100 px-2 text-xs font-semibold text-slate-700">
                                {{ $evenement->etapes_count }}
                            </span>
                        </td>

                        <td class="whitespace-nowrap px-6 py-4">
                            <div class="flex items-center justify-end gap-1">
                                @if ($mode === 'archives')
                                    <form action="{{ route('evenements.restore', $evenement->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <x-btn variant="secondary" size="sm">Restaurer</x-btn>
                                    </form>
                                @elseif ($mode === 'own')
                                    <x-btn variant="ghost" size="sm" :href="route('evenements.show', $evenement)">Voir</x-btn>
                                    @can('update', $evenement)
                                        <x-btn variant="ghost" size="sm" :href="route('evenements.edit', $evenement)">Modifier</x-btn>
                                    @endcan
                                    @can('archive', $evenement)
                                        <form action="{{ route('evenements.archive', $evenement) }}" method="POST"
                                              onsubmit="return confirm('Archiver cette demande ?')">
                                            @csrf
                                            @method('PATCH')
                                            <x-btn variant="danger" size="sm">Archiver</x-btn>
                                        </form>
                                    @endcan
                                @elseif (! $evenement->trashed())
                                    <x-btn variant="ghost" size="sm" :href="route('evenements.show', $evenement)">Voir</x-btn>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <p class="text-base font-semibold text-slate-900">Aucune demande</p>
                            <p class="mt-1 text-sm text-slate-500">Rien à afficher pour le moment.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
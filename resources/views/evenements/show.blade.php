@php
    $me = auth()->user();
    $back = $me->id === $evenement->user_id
        ? route('evenements.index')
        : ($me->isAdmin() ? route('supervision.index') : route('dossiers.index'));
@endphp

<x-app-layout :title="$evenement->title" :back="$back" back-label="Retour à la liste">
    <x-slot name="meta">
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <x-badge :value="$evenement->status" />
            <x-badge :value="$evenement->priority" />
            <span class="text-sm text-slate-300">{{ $evenement->type->label() }} · {{ $evenement->neighborhood }}</span>
        </div>
    </x-slot>

    <x-slot name="actions">
        @can('update', $evenement)
            <x-btn variant="secondary" :href="route('evenements.edit', $evenement)">Modifier</x-btn>
        @endcan
        @can('archive', $evenement)
            <form action="{{ route('evenements.archive', $evenement) }}" method="POST"
                  onsubmit="return confirm('Archiver cette demande ?')">
                @csrf
                @method('PATCH')
                <x-btn variant="danger">Archiver</x-btn>
            </form>
        @endcan
    </x-slot>

    <x-container>
        <div class="grid gap-6 lg:grid-cols-3">

            {{-- Étapes de validation --}}
            <x-card class="lg:col-span-2">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h3 class="text-base font-semibold text-slate-900">
                        Étapes de validation
                        <span class="ml-1 text-slate-400">({{ $evenement->etapes->count() }})</span>
                    </h3>
                    @can('update', $evenement)
                        <x-btn size="sm" :href="route('evenements.etapes.create', $evenement)">+ Ajouter</x-btn>
                    @endcan
                </div>

                <ul class="divide-y divide-slate-100">
                    @forelse ($evenement->etapes as $etape)
                        <li class="px-6 py-5">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div class="flex gap-4">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-900 text-sm font-semibold text-white">
                                        {{ $loop->iteration }}
                                    </span>
                                    <div class="space-y-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="font-semibold text-slate-900">{{ $etape->type->label() }}</p>
                                            <x-badge :value="$etape->result" />
                                        </div>
                                        <p class="text-sm text-slate-500">{{ $etape->scheduled_at->format('d/m/Y à H:i') }}</p>
                                        @if ($etape->notes)
                                            <p class="whitespace-pre-line text-sm text-slate-600">{{ $etape->notes }}</p>
                                        @endif
                                        @if ($etape->avis_notes)
                                            <p class="mt-2 rounded-xl bg-slate-50 p-3 text-sm text-slate-700">
                                                <span class="font-semibold">Avis :</span> {{ $etape->avis_notes }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                @can('update', $evenement)
                                    <div class="flex items-center gap-1">
                                        <x-btn variant="ghost" size="sm" :href="route('etapes.edit', $etape)">Modifier</x-btn>
                                        <form action="{{ route('etapes.destroy', $etape) }}" method="POST"
                                              onsubmit="return confirm('Supprimer cette étape ?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-btn variant="danger" size="sm">Supprimer</x-btn>
                                        </form>
                                    </div>
                                @endcan
                            </div>

                            {{-- Avis de l'agent --}}
                            @can('review', $evenement)
                                <form method="POST" action="{{ route('etapes.avis', $etape) }}"
                                      class="mt-4 grid gap-3 rounded-xl bg-blue-50/60 p-4 ring-1 ring-blue-700/10 sm:grid-cols-3">
                                    @csrf
                                    @method('PATCH')
                                    <div>
                                        <x-input-label :for="'result-'.$etape->id" value="Avis" />
                                        <x-select :id="'result-'.$etape->id" name="result" class="mt-1">
                                            @foreach (\App\Enums\EtapeResult::avis() as $r)
                                                <option value="{{ $r->value }}" @selected($etape->result === $r)>{{ $r->label() }}</option>
                                            @endforeach
                                        </x-select>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <x-input-label :for="'avis-'.$etape->id" value="Notes de l'avis" />
                                        <x-textarea :id="'avis-'.$etape->id" name="avis_notes" rows="2" class="mt-1">{{ $etape->avis_notes }}</x-textarea>
                                    </div>
                                    <div class="text-right sm:col-span-3">
                                        <x-btn size="sm">Enregistrer l'avis</x-btn>
                                    </div>
                                </form>
                            @endcan
                        </li>
                    @empty
                        <li class="px-6 py-12 text-center text-sm text-slate-500">Aucune étape de validation.</li>
                    @endforelse
                </ul>
            </x-card>

            {{-- Colonne de droite --}}
            <div class="space-y-6">

                {{-- Décision finale (admin) --}}
                @can('decide', $evenement)
                    <x-card class="border-l-4 border-amber-400 p-6">
                        <h3 class="text-base font-semibold text-slate-900">Décision finale</h3>
                        <p class="mt-1 text-sm text-slate-500">Des avis ont été rendus. Vous pouvez autoriser ou refuser cette demande.</p>
                        <form method="POST" action="{{ route('evenements.decision', $evenement) }}"
                              class="mt-4 flex gap-2" onsubmit="return confirm('Confirmer la décision finale ?')">
                            @csrf
                            @method('PATCH')
                            <x-btn name="decision" value="autorisee">Autoriser</x-btn>
                            <x-btn variant="danger" name="decision" value="refusee">Refuser</x-btn>
                        </form>
                    </x-card>
                @elseif ($me->isAdmin() && $evenement->isAwaitingDecision())
                    <div class="rounded-2xl bg-amber-50 p-4 text-sm text-amber-800 ring-1 ring-amber-600/20">
                        La décision sera possible dès qu'un agent aura rendu un avis.
                    </div>
                @endcan

                <x-card class="p-6">
                    <h3 class="text-base font-semibold text-slate-900">Informations</h3>
                    <dl class="mt-2 divide-y divide-slate-100 text-sm">
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-500">Organisateur</dt>
                            <dd class="font-medium text-slate-900">{{ $evenement->user->name }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-500">Type</dt>
                            <dd class="font-medium text-slate-900">{{ $evenement->type->label() }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-500">Quartier</dt>
                            <dd class="font-medium text-slate-900">{{ $evenement->neighborhood }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-500">Adresse</dt>
                            <dd class="text-right text-slate-900">{{ $evenement->address ?: 'Non précisée' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-500">Participants</dt>
                            <dd class="font-medium text-slate-900">{{ number_format($evenement->expected_participants, 0, ',', ' ') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-500">Dates</dt>
                            <dd class="font-medium text-slate-900">
                                {{ $evenement->start_date->format('d/m/Y') }} – {{ $evenement->end_date->format('d/m/Y') }}
                            </dd>
                        </div>
                    </dl>
                </x-card>

                <x-card class="p-6">
                    <h3 class="text-base font-semibold text-slate-900">Description</h3>
                    <p class="mt-3 whitespace-pre-line text-sm text-slate-600">{{ $evenement->description }}</p>
                </x-card>
            </div>
        </div>
    </x-container>
</x-app-layout>
<div class="space-y-8">

    <div>
        <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">L'événement</h3>
        <div class="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-input-label for="title" value="Titre de l'événement" />
                <x-text-input id="title" name="title" type="text" class="mt-1" placeholder="Ex : Festival de musique de la Corniche"
                    :value="old('title', $evenement?->title)" />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="type" value="Type" />
                <x-select id="type" name="type" class="mt-1">
                    @foreach (\App\Enums\EvenementType::cases() as $t)
                        <option value="{{ $t->value }}" @selected(old('type', $evenement?->type->value) === $t->value)>{{ $t->label() }}</option>
                    @endforeach
                </x-select>
                <x-input-error :messages="$errors->get('type')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="neighborhood" value="Quartier" />
                <x-text-input id="neighborhood" name="neighborhood" type="text" class="mt-1" list="quartiers" placeholder="Ex : Corniche"
                    :value="old('neighborhood', $evenement?->neighborhood)" />
                <datalist id="quartiers">
                    <option value="Corniche"></option>
                    <option value="Founty"></option>
                    <option value="Anza"></option>
                    <option value="Talborjt"></option>
                </datalist>
                <x-input-error :messages="$errors->get('neighborhood')" class="mt-2" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="address" value="Adresse précise (optionnel)" />
                <x-text-input id="address" name="address" type="text" class="mt-1"
                    :value="old('address', $evenement?->address)" />
                <x-input-error :messages="$errors->get('address')" class="mt-2" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="description" value="Description" />
                <x-textarea id="description" name="description" rows="4" class="mt-1"
                    placeholder="Programme, public visé, besoins logistiques...">{{ old('description', $evenement?->description) }}</x-textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>
        </div>
    </div>

    <div class="border-t border-slate-100 pt-8">
        <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Dates, participants et suivi</h3>
        <div class="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <x-input-label for="start_date" value="Date de début" />
                <x-text-input id="start_date" name="start_date" type="date" class="mt-1"
                    :value="old('start_date', $evenement?->start_date->format('Y-m-d'))" />
                <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="end_date" value="Date de fin" />
                <x-text-input id="end_date" name="end_date" type="date" class="mt-1"
                    :value="old('end_date', $evenement?->end_date->format('Y-m-d'))" />
                <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="expected_participants" value="Participants estimés" />
                <x-text-input id="expected_participants" name="expected_participants" type="number" min="1" class="mt-1"
                    :value="old('expected_participants', $evenement?->expected_participants)" />
                <x-input-error :messages="$errors->get('expected_participants')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="priority" value="Priorité" />
                <x-select id="priority" name="priority" class="mt-1">
                    @foreach (\App\Enums\EvenementPriority::cases() as $p)
                        <option value="{{ $p->value }}" @selected(old('priority', $evenement?->priority->value ?? 'moyenne') === $p->value)>{{ $p->label() }}</option>
                    @endforeach
                </x-select>
                <x-input-error :messages="$errors->get('priority')" class="mt-2" />
            </div>

            {{-- Le statut n'est modifiable que tant que la demande est Brouillon ou Déposée --}}
            @if (! $evenement || $evenement->status->organizerCanSetStatus())
                <div class="sm:col-span-2">
                    <x-input-label for="status" value="Statut" />
                    <x-select id="status" name="status" class="mt-1">
                        @foreach (\App\Enums\EvenementStatus::organizerChoices() as $s)
                            <option value="{{ $s->value }}" @selected(old('status', $evenement?->status->value ?? 'brouillon') === $s->value)>{{ $s->label() }}</option>
                        @endforeach
                    </x-select>
                    <p class="mt-1 text-xs text-slate-500">Choisissez « Déposée » quand le dossier est prêt à être examiné par les agents.</p>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>
            @endif
        </div>
    </div>
</div>
<x-card class="p-4">
    <form method="GET" action="{{ $action }}" class="flex flex-wrap items-end gap-4">
        <div class="w-full sm:w-48">
            <x-input-label for="status" value="Statut" />
            <x-select id="status" name="status" class="mt-1">
                <option value="">Tous les statuts</option>
                @foreach ($statuses ?? \App\Enums\EvenementStatus::cases() as $s)
                    <option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>
                @endforeach
            </x-select>
        </div>

        <div class="w-full sm:w-48">
            <x-input-label for="priority" value="Priorité" />
            <x-select id="priority" name="priority" class="mt-1">
                <option value="">Toutes les priorités</option>
                @foreach (\App\Enums\EvenementPriority::cases() as $p)
                    <option value="{{ $p->value }}" @selected(request('priority') === $p->value)>{{ $p->label() }}</option>
                @endforeach
            </x-select>
        </div>

        <div class="w-full sm:w-56">
            <x-input-label for="type" value="Type" />
            <x-select id="type" name="type" class="mt-1">
                <option value="">Tous les types</option>
                @foreach (\App\Enums\EvenementType::cases() as $t)
                    <option value="{{ $t->value }}" @selected(request('type') === $t->value)>{{ $t->label() }}</option>
                @endforeach
            </x-select>
        </div>

        <div class="flex items-center gap-2">
            <x-btn>Filtrer</x-btn>
            <x-btn variant="secondary" :href="$action">Réinitialiser</x-btn>
        </div>
    </form>
</x-card>
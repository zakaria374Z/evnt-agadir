<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div>
        <x-input-label for="type" value="Type d'étape" />
        <x-select id="type" name="type" class="mt-1">
            @foreach (\App\Enums\EtapeType::cases() as $t)
                <option value="{{ $t->value }}" @selected(old('type', $etape?->type->value) === $t->value)>{{ $t->label() }}</option>
            @endforeach
        </x-select>
        <x-input-error :messages="$errors->get('type')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="scheduled_at" value="Date et heure planifiées" />
        <x-text-input id="scheduled_at" name="scheduled_at" type="datetime-local" class="mt-1"
            :value="old('scheduled_at', $etape?->scheduled_at->format('Y-m-d\TH:i'))" />
        <x-input-error :messages="$errors->get('scheduled_at')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="notes" value="Notes (optionnel)" />
        <x-textarea id="notes" name="notes" rows="4" class="mt-1"
            placeholder="Documents fournis, remarques...">{{ old('notes', $etape?->notes) }}</x-textarea>
        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
    </div>
</div>
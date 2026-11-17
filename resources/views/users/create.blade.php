<x-app-layout title="Nouveau compte" :back="route('users.index')" back-label="Retour aux utilisateurs">
    <x-container size="md">
        <x-card class="p-6 sm:p-8">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-input-label for="name" value="Nom ou structure" />
                        <x-text-input id="name" name="name" type="text" class="mt-1" :value="old('name')" autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Adresse email" />
                        <x-text-input id="email" name="email" type="email" class="mt-1" :value="old('email')" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="sm:col-span-2">
                        <x-input-label for="role" value="Rôle" />
                        <x-select id="role" name="role" class="mt-1">
                            @foreach (\App\Enums\UserRole::cases() as $r)
                                <option value="{{ $r->value }}" @selected(old('role', 'organisateur') === $r->value)>{{ $r->label() }}</option>
                            @endforeach
                        </x-select>
                        <p class="mt-1 text-xs text-slate-500">
                            Organisateur : dépose ses demandes · Agent communal : examine les dossiers et donne un avis · Administrateur : décide et gère les comptes.
                        </p>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password" value="Mot de passe" />
                        <x-text-input id="password" name="password" type="password" class="mt-1" autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1" autocomplete="new-password" />
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <x-btn variant="secondary" :href="route('users.index')">Annuler</x-btn>
                    <x-btn>Créer le compte</x-btn>
                </div>
            </form>
        </x-card>
    </x-container>
</x-app-layout>
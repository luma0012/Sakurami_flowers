<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            Meu perfil botânico
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Atualize suas informações pessoais e personalize seu perfil.
        </p>
    </header>

    <form method="POST"
          action="{{ route('profile.update') }}"
          enctype="multipart/form-data"
          class="mt-6 space-y-6">

        @csrf
        @method('PATCH')

        <!-- Nome -->
        <div>
            <x-input-label for="name" value="Nome" />

            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- E-mail -->
        <div>
            <x-input-label for="email" value="E-mail" />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />

            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <!-- Foto de perfil -->
        <div>
            <x-input-label for="profile_photo" value="Foto de perfil" />

            <input
                id="profile_photo"
                name="profile_photo"
                type="file"
                accept="image/png,image/jpeg,image/webp"
                class="mt-1 block w-full text-sm text-gray-600"
            />

            <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />

            @if ($user->profile_photo)
                <div class="mt-3">
                    <img
                        src="{{ asset('storage/' . $user->profile_photo) }}"
                        alt="Foto de perfil"
                        class="w-20 h-20 rounded-full object-cover"
                    />
                </div>
            @endif
        </div>

        <!-- Biografia -->
        <div>
            <x-input-label for="bio" value="Sobre mim" />

            <textarea
                id="bio"
                name="bio"
                rows="4"
                maxlength="500"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
            >{{ old('bio', $user->bio) }}</textarea>

            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
        </div>

        <!-- Localização -->
        <div>
            <x-input-label for="location" value="Localização" />

            <x-text-input
                id="location"
                name="location"
                type="text"
                class="mt-1 block w-full"
                :value="old('location', $user->location)"
                placeholder="Ex: Ceará, Brasil"
            />

            <x-input-error class="mt-2" :messages="$errors->get('location')" />
        </div>

        <!-- Botão salvar -->
        <div class="flex items-center gap-4">
            <x-primary-button>
                Salvar
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Perfil atualizado com sucesso.
                </p>
            @endif
        </div>

    </form>
</section>

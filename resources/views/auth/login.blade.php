<x-layouts.app title="Connexion">
    <div class="w-full max-w-sm">
        {{-- Nom de l'application : texte blanc sur le fond sombre --}}
        <div class="mb-6 text-center">
            <h1 class="drop-shadow-[0_0_12px_rgba(249,115,22,0.7)] text-4xl font-bold tracking-wide text-white [text-shadow:0_2px_12px_rgba(0,0,0,0.6)]">
                Service Desk
            </h1>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-orange-500"></span>
        </div>

        <div class="overflow-hidden rounded-lg bg-white shadow-2xl">
            {{-- Bandeau du logo  --}}
            <div class="flex items-center justify-center border-b-4 border-orange-500 bg-[#373c42] px-3 py-2">
                <x-logo class="h-30 w-auto" />
            </div>

            <div class="p-6">
                <h2 class="mb-4 text-xl font-bold text-slate-900">Connexion</h2>

                @error('login')
                    <div class="mb-4 rounded border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800">{{ $message }}</div>
                @enderror

                <form method="POST" action="{{ route('login') }}" class="space-y-4" novalidate>
                    @csrf

                    <div>
                        <label for="sona" class="mb-1 block text-sm font-medium">Sona</label>
                        <input placeholder="Sona" type="text" id="sona" name="sona" value="{{ old('sona') }}" autofocus
                               autocomplete="username" maxlength="50"
                               class="w-full rounded border px-3 py-2 @error('sona') border-red-400 @enderror">
                        @error('sona')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-sm font-medium">Mot de passe</label>
                        <input placeholder="Mot de passe" type="password" id="password" name="password" autocomplete="current-password"
                               class="w-full rounded border px-3 py-2 @error('password') border-red-400 @enderror">
                        @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <button class="w-full cursor-pointer rounded bg-[#F08100] py-2 text-white hover:bg-orange-400">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
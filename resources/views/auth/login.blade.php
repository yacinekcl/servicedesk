<x-layouts.app title="Connexion">
    <div class="w-full max-w-sm rounded-lg bg-white p-6 shadow">
        <h1 class="mb-4 text-xl font-bold">Connexion</h1>

        @error('login')
            <div class="mb-4 rounded border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800">{{ $message }}</div>
        @enderror

        <form method="POST" action="{{ route('login') }}" class="space-y-4" novalidate>
            @csrf

            <div>
                <label for="sona" class="mb-1 block text-sm font-medium">Sona</label>
                <input type="text" id="sona" name="sona" value="{{ old('sona') }}" autofocus
                       autocomplete="username" maxlength="50"
                       class="w-full rounded border px-3 py-2 @error('sona') border-red-400 @enderror">
                @error('sona')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Mot de passe</label>
                <input type="password" id="password" name="password" autocomplete="current-password"
                       class="w-full rounded border px-3 py-2 @error('password') border-red-400 @enderror">
                @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <button class="w-full cursor-pointer rounded bg-orange-600 py-2 text-white hover:bg-orange-400">Se connecter</button>
        </form>
    </div>
</x-layouts.app>
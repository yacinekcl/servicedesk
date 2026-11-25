<x-dashboard title="Utilisateurs">
    <x-slot:actions>
        <button type="button" onclick="openUserForm(null, 'create')"
                class="rounded-md bg-[#f37021] px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-orange-600">
            + Nouvel utilisateur
        </button>
    </x-slot:actions>

    @error('action')
        <div class="mb-4 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $message }}</div>
    @enderror

    {{-- Recherche, filtre par rôle et par statut --}}
    <form method="GET" action="{{ route('users.index') }}" class="mb-5 flex flex-col gap-2 rounded-lg border border-slate-200 bg-white p-3 shadow-sm sm:flex-row sm:flex-wrap sm:items-center">
        <input type="text" name="q" value="{{ $search }}"
               placeholder="Rechercher (nom, Sona, email)"
               class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:border-orange-500 focus:outline-none sm:w-72">

        <select name="role" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-orange-500 focus:outline-none sm:w-auto">
            <option value="">Tous les rôles</option>
            @foreach($roles as $r)
                <option value="{{ $r->id }}" @selected((string) $roleId === (string) $r->id)>{{ $r->name }}</option>
            @endforeach
        </select>

        <select name="status" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-orange-500 focus:outline-none sm:w-auto">
            <option value="">Tous les statuts</option>
            <option value="active" @selected($status === 'active')>Actif</option>
            <option value="inactive" @selected($status === 'inactive')>Inactif</option>
        </select>

        <button class="rounded-md bg-[#f37021] px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-orange-600">Filtrer</button>

        @if($search !== '' || $roleId || $status)
            <a href="{{ route('users.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 hover:underline">Réinitialiser</a>
        @endif
    </form>

    {{-- Vue bureau (Tableau) --}}
    <div class="hidden overflow-x-auto rounded-lg border border-slate-200 bg-white shadow-sm md:block">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-semibold">Utilisateur</th>
                    <th class="px-4 py-3 font-semibold">Sona</th>
                    <th class="px-4 py-3 font-semibold">Email</th>
                    <th class="px-4 py-3 font-semibold">Rôle</th>
                    <th class="px-4 py-3 font-semibold">Catégories</th>
                    <th class="px-4 py-3 font-semibold">Statut</th>
                    <th class="px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700">
            @forelse($users as $u)
                @php
                    $isMe = $u->id === auth()->id();
                    $payload = [
                        'id' => $u->id,
                        'last_name' => $u->last_name,
                        'first_name' => $u->first_name,
                        'sona' => $u->sona,
                        'email' => $u->email,
                        'role_id' => $u->role_id,
                        'categories' => $u->categories->pluck('id')->all(),
                    ];
                @endphp
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 align-middle font-medium text-slate-900">{{ $u->name }}</td>
                    <td class="px-4 py-3 align-middle">{{ $u->sona }}</td>
                    <td class="px-4 py-3 align-middle text-slate-600">{{ $u->email }}</td>
                    <td class="px-4 py-3 align-middle">{{ $u->role->name }}</td>
                    <td class="max-w-xs px-4 py-3 align-middle text-slate-600">
                        {{ $u->categories->isNotEmpty() ? $u->categories->pluck('name')->join(', ') : '—' }}
                    </td>
                    <td class="px-4 py-3 align-middle">
                        @if($u->is_active)
                            <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">Actif</span>
                        @else
                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">Inactif</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 align-middle">
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" onclick="openUserForm(@js($payload), 'edit')"
                                    class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-50">Modifier</button>

                            @if($u->is_active && $isMe)
                                <button type="button" disabled title="Vous ne pouvez pas désactiver votre propre compte"
                                        class="cursor-not-allowed rounded-md border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-300">Désactiver</button>
                            @else
                                <form method="POST" action="{{ route('users.toggle', $u) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-50">
                                        {{ $u->is_active ? 'Désactiver' : 'Activer' }}
                                    </button>
                                </form>
                            @endif

                            @if($isMe || $u->tickets_count > 0)
                                <button type="button" disabled
                                        title="{{ $isMe ? 'Vous ne pouvez pas supprimer votre propre compte' : 'Lié à des tickets : désactivez le compte' }}"
                                        class="cursor-not-allowed rounded-md border border-rose-200 bg-rose-50/50 px-3 py-1.5 text-xs font-medium text-rose-300">Supprimer</button>
                            @else
                                <form method="POST" action="{{ route('users.destroy', $u) }}"
                                      onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-md border border-rose-300 bg-white px-3 py-1.5 text-xs font-medium text-rose-600 transition-colors hover:bg-rose-50">Supprimer</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="py-8 text-center text-slate-400">Aucun utilisateur.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Vue mobile (Cartes) --}}
    <div class="space-y-4 md:hidden">
        @forelse($users as $u)
            @php
                $isMe = $u->id === auth()->id();
                $payload = [
                    'id' => $u->id,
                    'last_name' => $u->last_name,
                    'first_name' => $u->first_name,
                    'sona' => $u->sona,
                    'email' => $u->email,
                    'role_id' => $u->role_id,
                    'categories' => $u->categories->pluck('id')->all(),
                ];
            @endphp
            <div class="space-y-3 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $u->name }}</p>
                        <p class="text-xs text-slate-500">{{ $u->email }}</p>
                    </div>
                    @if($u->is_active)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">Actif</span>
                    @else
                        <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">Inactif</span>
                    @endif
                </div>

                <div class="space-y-1.5 text-sm text-slate-600">
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Sona :</span>
                        <span class="text-right text-slate-900">{{ $u->sona }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Rôle :</span>
                        <span class="text-right font-medium text-slate-900">{{ $u->role->name }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Catégories :</span>
                        <span class="text-right text-slate-700">
                            {{ $u->categories->isNotEmpty() ? $u->categories->pluck('name')->join(', ') : '—' }}
                        </span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button" onclick="openUserForm(@js($payload), 'edit')"
                            class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">Modifier</button>

                    @if($u->is_active && $isMe)
                        <button type="button" disabled title="Vous ne pouvez pas désactiver votre propre compte"
                                class="cursor-not-allowed rounded-md border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-300">Désactiver</button>
                    @else
                        <form method="POST" action="{{ route('users.toggle', $u) }}">
                            @csrf
                            @method('PATCH')
                            <button class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                {{ $u->is_active ? 'Désactiver' : 'Activer' }}
                            </button>
                        </form>
                    @endif

                    @if($isMe || $u->tickets_count > 0)
                        <button type="button" disabled
                                title="{{ $isMe ? 'Vous ne pouvez pas supprimer votre propre compte' : 'Lié à des tickets : désactivez le compte' }}"
                                class="cursor-not-allowed rounded-md border border-rose-200 bg-rose-50/50 px-3 py-1.5 text-xs font-medium text-rose-300">Supprimer</button>
                    @else
                        <form method="POST" action="{{ route('users.destroy', $u) }}"
                              onsubmit="return confirm('Supprimer cet utilisateur ?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-md border border-rose-300 bg-white px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">Supprimer</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-400">Aucun utilisateur.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $users->links() }}</div>

    {{-- Ajouter / modifier un utilisateur --}}
    <dialog id="user-dialog" class="m-auto w-full max-w-lg rounded-lg border border-slate-200 bg-white p-0 shadow-xl backdrop:bg-black/40">
        <form method="POST" id="user-form" action="#" class="space-y-4 p-6">
            @csrf
            <input type="hidden" name="_method" value="PUT" disabled>
            <input type="hidden" name="_mode" value="create">
            <input type="hidden" name="_edit_id" value="">

            <h2 id="user-title" class="text-lg font-bold text-slate-900">Nouvel utilisateur</h2>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Nom</label>
                    <input type="text" name="last_name" maxlength="100" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                    @error('last_name', 'user')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Prénom</label>
                    <input type="text" name="first_name" maxlength="100" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                    @error('first_name', 'user')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Sona</label>
                    <input type="text" name="sona" maxlength="50" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                    @error('sona', 'user')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" maxlength="255" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                    @error('email', 'user')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Mot de passe</label>
                <input type="password" name="password" minlength="8" autocomplete="new-password"
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                <p id="password-help" class="mt-1 text-xs text-slate-500">8 caractères minimum.</p>
                @error('password', 'user')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Rôle</label>
                <select name="role_id" required onchange="toggleCategories()" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                    <option value="">-- Choisir --</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}" data-handles="{{ $r->handles_tickets ? 1 : 0 }}">{{ $r->name }}</option>
                    @endforeach
                </select>
                @error('role_id', 'user')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div id="categories-box" class="hidden rounded-md border border-slate-200 bg-slate-50 p-3 text-sm">
                <p class="mb-2 font-medium text-slate-900">Catégories à traiter</p>
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach($categories as $c)
                        <label class="flex items-center gap-2 text-slate-700">
                            <input type="checkbox" name="categories[]" value="{{ $c->id }}" class="rounded border-slate-300 text-[#f37021] focus:ring-orange-500">
                            {{ $c->name }}
                        </label>
                    @endforeach
                </div>
                @error('categories.*', 'user')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="button" onclick="this.closest('dialog').close()"
                        class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Fermer</button>
                <button type="submit"
                        class="rounded-md bg-[#f37021] px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-orange-600">Enregistrer</button>
            </div>
        </form>
    </dialog>

    <script>
        const userDialog = document.getElementById('user-dialog');
        const userForm = document.getElementById('user-form');
        const storeUrl = @json(route('users.store'));
        const updateUrl = @json(route('users.update', '__ID__'));

        function toggleCategories() {
            const option = userForm.querySelector('[name=role_id]').selectedOptions[0];
            const handles = option && option.dataset.handles === '1';
            document.getElementById('categories-box').classList.toggle('hidden', !handles);
        }

        function openUserForm(user, mode) {
            const isEdit = mode === 'edit';
            const f = (name) => userForm.querySelector('[name="' + name + '"]');

            userForm.action = isEdit ? updateUrl.replace('__ID__', user.id) : storeUrl;
            f('_method').disabled = !isEdit;
            f('_mode').value = mode;
            f('_edit_id').value = isEdit ? user.id : '';

            document.getElementById('user-title').textContent = isEdit ? "Modifier l'utilisateur" : 'Nouvel utilisateur';
            f('password').required = !isEdit;
            document.getElementById('password-help').textContent = isEdit
                ? 'Laisser vide pour conserver le mot de passe actuel.'
                : '8 caractères minimum.';

            f('last_name').value = user?.last_name ?? '';
            f('first_name').value = user?.first_name ?? '';
            f('sona').value = user?.sona ?? '';
            f('email').value = user?.email ?? '';
            f('password').value = '';
            f('role_id').value = user?.role_id ?? '';

            const selected = (user?.categories ?? []).map(String);
            userForm.querySelectorAll('[name="categories[]"]').forEach((box) => {
                box.checked = selected.includes(box.value);
            });

            toggleCategories();
            userDialog.showModal();
        }

        @if($errors->getBag('user')->any())
            openUserForm({
                id: @json(old('_edit_id')),
                last_name: @json(old('last_name')),
                first_name: @json(old('first_name')),
                sona: @json(old('sona')),
                email: @json(old('email')),
                role_id: @json(old('role_id')),
                categories: @json(old('categories', [])),
            }, @json(old('_mode', 'create')));
        @endif
    </script>
</x-dashboard>
<x-dashboard title="Rôles">
    <x-slot:actions>
        <button type="button" onclick="document.getElementById('create-role').showModal()"
                class="rounded-md bg-[#f37021] px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-orange-600">
            + Nouveau rôle
        </button>
    </x-slot:actions>

    @error('delete')
        <div class="mb-4 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $message }}</div>
    @enderror

    {{-- Vue bureau (Tableau) --}}
    <div class="hidden overflow-x-auto rounded-lg border border-slate-200 bg-white shadow-sm md:block">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-semibold">Rôle</th>
                    <th class="px-4 py-3 font-semibold">Description</th>
                    <th class="px-4 py-3 font-semibold">Périmètre</th>
                    <th class="px-4 py-3 font-semibold">Utilisateurs</th>
                    <th class="px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700">
            @forelse($roles as $r)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 align-middle font-medium text-slate-900">{{ $r->name }}</td>
                    <td class="max-w-xs px-4 py-3 align-middle text-slate-600">{{ $r->description ?: '—' }}</td>
                    <td class="max-w-xs px-4 py-3 align-middle text-slate-600">{{ $r->scope ?: '—' }}</td>
                    <td class="px-4 py-3 align-middle">{{ $r->users_count }}</td>
                    <td class="whitespace-nowrap px-4 py-3 align-middle">
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" onclick="openEdit(@js($r->only(['id', 'name', 'description', 'scope', 'is_admin', 'handles_tickets'])))"
                                    class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-50">Modifier</button>

                            @if($r->users_count > 0)
                                <button type="button" disabled title="Attribué à des utilisateurs"
                                        class="cursor-not-allowed rounded-md border border-rose-200 bg-rose-50/50 px-3 py-1.5 text-xs font-medium text-rose-300">Supprimer</button>
                            @else
                                <form method="POST" action="{{ route('roles.destroy', $r) }}"
                                      onsubmit="return confirm('Supprimer ce rôle ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-md border border-rose-300 bg-white px-3 py-1.5 text-xs font-medium text-rose-600 transition-colors hover:bg-rose-50">Supprimer</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-8 text-center text-slate-400">Aucun rôle.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Vue mobile (Cartes) --}}
    <div class="space-y-4 md:hidden">
        @forelse($roles as $r)
            <div class="space-y-3 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <span class="font-semibold text-slate-900">{{ $r->name }}</span>
                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">{{ $r->users_count }}</span>
                </div>

                <div class="space-y-1.5 text-sm text-slate-600">
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Description :</span>
                        <span class="text-right text-slate-700">{{ $r->description ?: '—' }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Périmètre :</span>
                        <span class="text-right text-slate-700">{{ $r->scope ?: '—' }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button" onclick="openEdit(@js($r->only(['id', 'name', 'description', 'scope', 'is_admin', 'handles_tickets'])))"
                            class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">Modifier</button>

                    @if($r->users_count > 0)
                        <button type="button" disabled title="Attribué à des utilisateurs"
                                class="cursor-not-allowed rounded-md border border-rose-200 bg-rose-50/50 px-3 py-1.5 text-xs font-medium text-rose-300">Supprimer</button>
                    @else
                        <form method="POST" action="{{ route('roles.destroy', $r) }}"
                              onsubmit="return confirm('Supprimer ce rôle ?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-md border border-rose-300 bg-white px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">Supprimer</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-400">Aucun rôle.</div>
        @endforelse
    </div>

    {{-- Nouveau rôle --}}
    <dialog id="create-role" class="m-auto w-full max-w-lg rounded-lg border border-slate-200 bg-white p-0 shadow-xl backdrop:bg-black/40">
        <form method="POST" action="{{ route('roles.store') }}" class="space-y-4 p-6">
            @csrf
            <h2 class="text-lg font-bold text-slate-900">Nouveau rôle</h2>

            @php $createErr = $errors->getBag('create')->any(); @endphp

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Nom</label>
                <input type="text" name="name" maxlength="100" required
                       value="{{ $createErr ? old('name') : '' }}"
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                @error('name', 'create')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Description</label>
                <input type="text" name="description" maxlength="255"
                       value="{{ $createErr ? old('description') : '' }}"
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                @error('description', 'create')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Périmètre</label>
                <input type="text" name="scope" maxlength="255"
                       value="{{ $createErr ? old('scope') : '' }}"
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                @error('scope', 'create')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="space-y-2 rounded-md border border-slate-200 bg-slate-50 p-3 text-sm">
                <label class="flex items-start gap-2">
                    <input type="checkbox" name="is_admin" value="1" class="mt-1 rounded border-slate-300 text-[#f37021] focus:ring-orange-500" @checked($createErr && old('is_admin'))>
                    <span>
                        <span class="font-medium text-slate-900">Accès administrateur</span><br>
                        <span class="text-slate-500">Gère les utilisateurs, les rôles, les catégories et voit tous les tickets.</span>
                    </span>
                </label>
                <label class="flex items-start gap-2">
                    <input type="checkbox" name="handles_tickets" value="1" class="mt-1 rounded border-slate-300 text-[#f37021] focus:ring-orange-500" @checked($createErr && old('handles_tickets'))>
                    <span>
                        <span class="font-medium text-slate-900">Peut traiter des tickets</span><br>
                        <span class="text-slate-500">Traite les tickets des catégories qui lui sont attribuées.</span>
                    </span>
                </label>
                <p class="text-xs text-slate-500">Sans aucune case cochée, le rôle ne donne accès qu'à « Mes demandes ».</p>
            </div>

            <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="button" onclick="this.closest('dialog').close()"
                        class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Fermer</button>
                <button type="submit"
                        class="rounded-md bg-[#f37021] px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-orange-600">Enregistrer</button>
            </div>
        </form>
    </dialog>

    {{-- Modifier un rôle --}}
    <dialog id="edit-role" class="m-auto w-full max-w-lg rounded-lg border border-slate-200 bg-white p-0 shadow-xl backdrop:bg-black/40">
        <form method="POST" id="edit-role-form" action="#" class="space-y-4 p-6">
            @csrf
            @method('PUT')
            <input type="hidden" name="_edit_id">
            <h2 class="text-lg font-bold text-slate-900">Modifier le rôle</h2>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Nom</label>
                <input type="text" name="name" maxlength="100" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                @error('name', 'edit')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Description</label>
                <input type="text" name="description" maxlength="255" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                @error('description', 'edit')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Périmètre</label>
                <input type="text" name="scope" maxlength="255" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                @error('scope', 'edit')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="space-y-2 rounded-md border border-slate-200 bg-slate-50 p-3 text-sm">
                <label class="flex items-start gap-2">
                    <input type="checkbox" name="is_admin" value="1" class="mt-1 rounded border-slate-300 text-[#f37021] focus:ring-orange-500">
                    <span>
                        <span class="font-medium text-slate-900">Accès administrateur</span><br>
                        <span class="text-slate-500">Gère les utilisateurs, les rôles, les catégories et voit tous les tickets.</span>
                    </span>
                </label>
                @error('is_admin', 'edit')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                <label class="flex items-start gap-2">
                    <input type="checkbox" name="handles_tickets" value="1" class="mt-1 rounded border-slate-300 text-[#f37021] focus:ring-orange-500">
                    <span>
                        <span class="font-medium text-slate-900">Peut traiter des tickets</span><br>
                        <span class="text-slate-500">Traite les tickets des catégories qui lui sont attribuées.</span>
                    </span>
                </label>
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
        const editUrl = @json(route('roles.update', '__ID__'));
        const editDialog = document.getElementById('edit-role');
        const editForm = document.getElementById('edit-role-form');

        function openEdit(role) {
            editForm.action = editUrl.replace('__ID__', role.id);
            editForm.querySelector('[name=_edit_id]').value = role.id;
            editForm.querySelector('[name=name]').value = role.name ?? '';
            editForm.querySelector('[name=description]').value = role.description ?? '';
            editForm.querySelector('[name=scope]').value = role.scope ?? '';
            editForm.querySelector('[name=is_admin]').checked = !!role.is_admin;
            editForm.querySelector('[name=handles_tickets]').checked = !!role.handles_tickets;
            editDialog.showModal();
        }

        @if($errors->getBag('create')->any())
            document.getElementById('create-role').showModal();
        @endif

        @if($errors->getBag('edit')->any())
            openEdit({
                id: @json(old('_edit_id')),
                name: @json(old('name')),
                description: @json(old('description')),
                scope: @json(old('scope')),
                is_admin: @json((bool) old('is_admin')),
                handles_tickets: @json((bool) old('handles_tickets')),
            });
        @endif
    </script>
</x-dashboard>
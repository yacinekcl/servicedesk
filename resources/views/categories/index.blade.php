<x-dashboard title="Catégories et types d'incidents">
    <x-slot:actions>
        <button type="button" onclick="document.getElementById('create-category').showModal()"
                class="rounded-md bg-[#f37021] px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-orange-600">
            + Nouvelle catégorie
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
                    <th class="px-4 py-3 font-semibold">Catégorie</th>
                    <th class="px-4 py-3 font-semibold">Types d'incidents</th>
                    <th class="px-4 py-3 font-semibold">Tickets</th>
                    <th class="px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700">
            @forelse($categories as $c)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('categories.show', $c) }}" class="text-[#f37021] hover:underline">{{ $c->name }}</a>
                    </td>
                    <td class="px-4 py-3">{{ $c->incident_types_count }}</td>
                    <td class="px-4 py-3">{{ $c->tickets_count }}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap items-center justify-end gap-2">
                            <a href="{{ route('categories.show', $c) }}"
                               class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-50">Gérer les types d'incidents</a>

                            <button type="button" onclick="openEdit({{ $c->id }}, @js($c->name))"
                                    class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-50">Modifier</button>

                            @if($c->tickets_count > 0)
                                <button type="button" disabled title="Utilisée par des tickets"
                                        class="cursor-not-allowed rounded-md border border-rose-200 bg-rose-50/50 px-3 py-1.5 text-xs font-medium text-rose-300">Supprimer</button>
                            @else
                                <form method="POST" action="{{ route('categories.destroy', $c) }}"
                                      onsubmit="return confirm('Supprimer cette catégorie et ses types d\'incidents ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-md border border-rose-300 bg-white px-3 py-1.5 text-xs font-medium text-rose-600 transition-colors hover:bg-rose-50">Supprimer</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-8 text-center text-slate-400">Aucune catégorie.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Vue mobile (Cartes) --}}
    <div class="space-y-4 md:hidden">
        @forelse($categories as $c)
            <div class="space-y-3 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                <div class="border-b border-slate-100 pb-3">
                    <a href="{{ route('categories.show', $c) }}" class="font-semibold text-[#f37021] hover:underline">{{ $c->name }}</a>
                </div>

                <div class="space-y-1.5 text-sm text-slate-600">
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Types d'incidents :</span>
                        <span class="font-medium text-slate-900">{{ $c->incident_types_count }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Tickets :</span>
                        <span class="font-medium text-slate-900">{{ $c->tickets_count }}</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 pt-3">
                    <a href="{{ route('categories.show', $c) }}"
                       class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">Gérer les types d'incidents</a>

                    <button type="button" onclick="openEdit({{ $c->id }}, @js($c->name))"
                            class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">Modifier</button>

                    @if($c->tickets_count > 0)
                        <button type="button" disabled title="Utilisée par des tickets"
                                class="cursor-not-allowed rounded-md border border-rose-200 bg-rose-50/50 px-3 py-1.5 text-xs font-medium text-rose-300">Supprimer</button>
                    @else
                        <form method="POST" action="{{ route('categories.destroy', $c) }}"
                              onsubmit="return confirm('Supprimer cette catégorie et ses types d\'incidents ?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-md border border-rose-300 bg-white px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">Supprimer</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-400">Aucune catégorie.</div>
        @endforelse
    </div>

    {{-- Nouvelle catégorie --}}
    <dialog id="create-category" class="m-auto w-full max-w-md rounded-lg border border-slate-200 bg-white p-0 shadow-xl backdrop:bg-black/40">
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-4 p-6">
            @csrf
            <h2 class="text-lg font-bold text-slate-900">Nouvelle catégorie</h2>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Nom</label>
                <input type="text" name="name" maxlength="100" required
                       value="{{ $errors->getBag('create')->any() ? old('name') : '' }}"
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                @error('name', 'create')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="button" onclick="this.closest('dialog').close()"
                        class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Fermer</button>
                <button type="submit"
                        class="rounded-md bg-[#f37021] px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-orange-600">Enregistrer</button>
            </div>
        </form>
    </dialog>

    {{-- Modifier une catégorie --}}
    <dialog id="edit-category" class="m-auto w-full max-w-md rounded-lg border border-slate-200 bg-white p-0 shadow-xl backdrop:bg-black/40">
        <form method="POST" id="edit-category-form" action="#" class="space-y-4 p-6">
            @csrf
            @method('PUT')
            <input type="hidden" name="_edit_id">
            <h2 class="text-lg font-bold text-slate-900">Modifier la catégorie</h2>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Nom</label>
                <input type="text" name="name" maxlength="100" required
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                @error('name', 'edit')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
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
        const editUrl = @json(route('categories.update', '__ID__'));
        const editDialog = document.getElementById('edit-category');
        const editForm = document.getElementById('edit-category-form');

        function openEdit(id, name) {
            editForm.action = editUrl.replace('__ID__', id);
            editForm.querySelector('[name=_edit_id]').value = id;
            editForm.querySelector('[name=name]').value = name;
            editDialog.showModal();
        }

        @if($errors->getBag('create')->any())
            document.getElementById('create-category').showModal();
        @endif

        @if($errors->getBag('edit')->any())
            openEdit(@json(old('_edit_id')), @json(old('name')));
        @endif
    </script>
</x-dashboard>
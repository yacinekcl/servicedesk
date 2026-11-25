<x-dashboard :title="'Catégorie : '.$category->name">
    <x-slot:actions>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('categories.index') }}"
               class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">← Retour</a>
            <button type="button" onclick="document.getElementById('create-type').showModal()"
                    class="rounded-md bg-[#f37021] px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-orange-600">
                + Nouveau type
            </button>
        </div>
    </x-slot:actions>

    @error('delete')
        <div class="mb-4 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $message }}</div>
    @enderror

    {{-- Vue bureau (Tableau) --}}
    <div class="hidden overflow-x-auto rounded-lg border border-slate-200 bg-white shadow-sm md:block">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-semibold">Type d'incident</th>
                    <th class="px-4 py-3 font-semibold">Tickets</th>
                    <th class="px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700">
            @forelse($category->incidentTypes as $t)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $t->name }}</td>
                    <td class="px-4 py-3">{{ $t->tickets_count }}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap items-center justify-end gap-2">
                            <button type="button" onclick="openEdit({{ $t->id }}, @js($t->name))"
                                    class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-50">Modifier</button>

                            @if($t->tickets_count > 0)
                                <button type="button" disabled title="Utilisé par des tickets"
                                        class="cursor-not-allowed rounded-md border border-rose-200 bg-rose-50/50 px-3 py-1.5 text-xs font-medium text-rose-300">Supprimer</button>
                            @else
                                <form method="POST" action="{{ route('incident-types.destroy', $t) }}"
                                      onsubmit="return confirm('Supprimer ce type d\'incident ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-md border border-rose-300 bg-white px-3 py-1.5 text-xs font-medium text-rose-600 transition-colors hover:bg-rose-50">Supprimer</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="py-8 text-center text-slate-400">Aucun type d'incident pour cette catégorie.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Vue mobile (Cartes) --}}
    <div class="space-y-4 md:hidden">
        @forelse($category->incidentTypes as $t)
            <div class="space-y-3 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <span class="font-semibold text-slate-900">{{ $t->name }}</span>
                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">{{ $t->tickets_count }}</span>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
                    <button type="button" onclick="openEdit({{ $t->id }}, @js($t->name))"
                            class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">Modifier</button>

                    @if($t->tickets_count > 0)
                        <button type="button" disabled title="Utilisé par des tickets"
                                class="cursor-not-allowed rounded-md border border-rose-200 bg-rose-50/50 px-3 py-1.5 text-xs font-medium text-rose-300">Supprimer</button>
                    @else
                        <form method="POST" action="{{ route('incident-types.destroy', $t) }}"
                              onsubmit="return confirm('Supprimer ce type d\'incident ?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-md border border-rose-300 bg-white px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">Supprimer</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-400">Aucun type d'incident pour cette catégorie.</div>
        @endforelse
    </div>

    {{-- Nouveau type --}}
    <dialog id="create-type" class="m-auto w-full max-w-md rounded-lg border border-slate-200 bg-white p-0 shadow-xl backdrop:bg-black/40">
        <form method="POST" action="{{ route('incident-types.store', $category) }}" class="space-y-4 p-6">
            @csrf
            <h2 class="text-lg font-bold text-slate-900">Nouveau type d'incident</h2>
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

    {{-- Modifier un type --}}
    <dialog id="edit-type" class="m-auto w-full max-w-md rounded-lg border border-slate-200 bg-white p-0 shadow-xl backdrop:bg-black/40">
        <form method="POST" id="edit-type-form" action="#" class="space-y-4 p-6">
            @csrf
            @method('PUT')
            <input type="hidden" name="_edit_id">
            <h2 class="text-lg font-bold text-slate-900">Modifier le type d'incident</h2>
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
        const editUrl = @json(route('incident-types.update', '__ID__'));
        const editDialog = document.getElementById('edit-type');
        const editForm = document.getElementById('edit-type-form');

        function openEdit(id, name) {
            editForm.action = editUrl.replace('__ID__', id);
            editForm.querySelector('[name=_edit_id]').value = id;
            editForm.querySelector('[name=name]').value = name;
            editDialog.showModal();
        }

        @if($errors->getBag('create')->any())
            document.getElementById('create-type').showModal();
        @endif

        @if($errors->getBag('edit')->any())
            openEdit(@json(old('_edit_id')), @json(old('name')));
        @endif
    </script>
</x-dashboard>
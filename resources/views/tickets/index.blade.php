@php
    $me = request()->user();
@endphp

<x-dashboard title="Mes demandes">
    <x-slot:actions>
        <button type="button"
                onclick="document.getElementById('new-ticket').showModal()"
                class="rounded-md bg-[#f37021] px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-orange-600">
            + Nouveau ticket
        </button>
    </x-slot:actions>

    <!-- @if(session('success'))
        <div class="mb-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif  -->
    @error('cancel')
        <div class="mb-4 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $message }}</div>
    @enderror

    {{-- Recherche, filtre par statut et par catégorie --}}
    <form method="GET" action="{{ route('tickets.index') }}" class="mb-5 flex flex-col gap-2 rounded-lg border border-slate-200 bg-white p-3 shadow-sm sm:flex-row sm:flex-wrap sm:items-center">
        <input type="text" name="q" value="{{ $search }}"
               placeholder="Rechercher (n° ticket, type de problème)"
               class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:border-orange-500 focus:outline-none sm:w-72">

        <select name="status" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-orange-500 focus:outline-none sm:w-auto">
            <option value="">Tous les statuts</option>
            @foreach(\App\Models\Ticket::STATUS_LABELS as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="category" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-orange-500 focus:outline-none sm:w-auto">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected((string) $categoryId === (string) $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>

        <button class="rounded-md bg-[#f37021] px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-orange-600">Filtrer</button>

        @if($search !== '' || $status || $categoryId)
            <a href="{{ route('tickets.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 hover:underline">Réinitialiser</a>
        @endif
    </form>

    {{-- Vue bureau (Tableau) --}}
    <div class="hidden overflow-x-auto rounded-lg border border-slate-200 bg-white shadow-sm md:block">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-semibold">N° ticket</th>
                    <th class="px-4 py-3 font-semibold">Date</th>
                    <th class="px-4 py-3 font-semibold">Catégorie</th>
                    <th class="px-4 py-3 font-semibold">Type de problème</th>
                    <th class="px-4 py-3 font-semibold">Statut</th>
                    <th class="px-4 py-3 font-semibold text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700">
            @forelse($tickets as $t)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium whitespace-nowrap">
                        <a href="{{ route('tickets.show', $t) }}" class="text-[#f37021] hover:underline">{{ $t->ticket_number }}</a>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-slate-500">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">{{ $t->category->name }}</td>
                    <td class="px-4 py-3">{{ $t->incidentType->name }}</td>
                    <td class="px-4 py-3 whitespace-nowrap"><x-status-badge :status="$t->status" /></td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        @if($t->status === \App\Models\Ticket::STATUS_PENDING)
                            <form method="POST" action="{{ route('tickets.cancel', $t) }}"
                                  onsubmit="return confirm('Annuler le ticket {{ $t->ticket_number }} ?')">
                                @csrf
                                @method('PATCH')
                                <button class="rounded-md border border-rose-300 bg-white px-3 py-1 text-xs font-medium text-rose-600 transition-colors hover:bg-rose-50">Annuler</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-8 text-center text-slate-400">Aucune demande.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Vue mobile (Cartes) --}}
    <div class="space-y-4 md:hidden">
        @forelse($tickets as $t)
            <div class="space-y-3 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <a href="{{ route('tickets.show', $t) }}" class="font-semibold text-[#f37021] hover:underline">{{ $t->ticket_number }}</a>
                    <x-status-badge :status="$t->status" />
                </div>

                <div class="space-y-1.5 text-sm text-slate-600">
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Date :</span>
                        <span class="text-right text-slate-500">{{ $t->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Catégorie :</span>
                        <span class="text-right font-medium text-slate-900">{{ $t->category->name }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Type de problème :</span>
                        <span class="text-right text-slate-900">{{ $t->incidentType->name }}</span>
                    </div>
                </div>

                @if($t->status === \App\Models\Ticket::STATUS_PENDING)
                    <div class="flex justify-end border-t border-slate-100 pt-3">
                        <form method="POST" action="{{ route('tickets.cancel', $t) }}"
                              onsubmit="return confirm('Annuler le ticket {{ $t->ticket_number }} ?')">
                            @csrf
                            @method('PATCH')
                            <button class="rounded-md border border-rose-300 bg-white px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">Annuler</button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-400">Aucune demande.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $tickets->links() }}</div>

    {{-- Boîte de dialogue : Nouveau ticket --}}
    <dialog id="new-ticket" class="m-auto w-full max-w-lg rounded-lg border border-slate-200 bg-white p-0 shadow-xl backdrop:bg-black/40">
        <form method="POST" action="{{ route('tickets.store') }}" class="space-y-4 p-6">
            @csrf
            <h2 class="text-lg font-bold text-slate-900">Nouveau ticket</h2>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">N° de ticket</label>
                <input type="text" value="{{ $nextNumber }}" disabled
                       class="w-full rounded-md border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-600">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">N° de bureau</label>
                <input type="text" name="office_number" value="{{ old('office_number') }}" required
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                @error('office_number')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Nom</label>
                    <input type="text" value="{{ $me->last_name }}" disabled class="w-full rounded-md border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-600">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Prénom</label>
                    <input type="text" value="{{ $me->first_name }}" disabled class="w-full rounded-md border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-600">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Sona</label>
                    <input type="text" value="{{ $me->sona }}" disabled class="w-full rounded-md border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-600">
                </div>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Catégorie</label>
                <select id="category" name="category_id" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                    <option value="">-- Choisir --</option>
                    @foreach($formCategories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Type de problème</label>
                <select id="incident_type" name="incident_type_id" required disabled
                        class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none disabled:bg-slate-100 disabled:text-slate-400">
                    <option value="">-- Choisir une catégorie d'abord --</option>
                </select>
                @error('incident_type_id')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Description (facultatif)</label>
                <textarea name="message" rows="3" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">{{ old('message') }}</textarea>
                @error('message')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="button" onclick="this.closest('dialog').close()"
                        class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Fermer</button>
                <button type="submit"
                        class="rounded-md bg-[#f37021] px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-orange-600">Envoyer</button>
            </div>
        </form>
    </dialog>

    <script>
        const data = @json($formCategories->mapWithKeys(fn ($c) => [$c->id => $c->incidentTypes]));
        const oldType = @json(old('incident_type_id'));
        const category = document.getElementById('category');
        const type = document.getElementById('incident_type');

        function fillTypes() {
            const list = data[category.value] ?? [];
            type.innerHTML = '<option value="">-- Choisir --</option>';
            list.forEach(t => type.add(new Option(t.name, t.id, false, String(t.id) === String(oldType))));
            type.disabled = list.length === 0;
        }

        category.addEventListener('change', fillTypes);
        fillTypes();

        @if($errors->hasAny(['office_number', 'category_id', 'incident_type_id', 'message']))
            document.getElementById('new-ticket').showModal();
        @endif
    </script>
</x-dashboard>
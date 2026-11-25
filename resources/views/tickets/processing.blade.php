<x-dashboard title="Traitement des tickets">
    @error('action')
        <div class="mb-4 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $message }}</div>
    @enderror

    {{-- Recherche, filtre par statut et par catégorie --}}
    <form method="GET" action="{{ route('tickets.processing') }}" class="mb-5 flex flex-col gap-2 rounded-lg border border-slate-200 bg-white p-3 shadow-sm sm:flex-row sm:flex-wrap sm:items-center">
        <input type="text" name="q" value="{{ $search }}"
               placeholder="Rechercher (n° ticket, demandeur)"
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
            <a href="{{ route('tickets.processing') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 hover:underline">Réinitialiser</a>
        @endif
    </form>

    {{-- Vue bureau (Tableau) --}}
    <div class="hidden overflow-x-auto rounded-lg border border-slate-200 bg-white shadow-sm md:block">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-semibold">N° ticket</th>
                    <th class="px-4 py-3 font-semibold">Date</th>
                    <th class="px-4 py-3 font-semibold">Demandeur</th>
                    <th class="px-4 py-3 font-semibold">Bureau</th>
                    <th class="px-4 py-3 font-semibold">Catégorie</th>
                    <th class="px-4 py-3 font-semibold">Type de problème</th>
                    <th class="px-4 py-3 font-semibold">Message</th>
                    <th class="px-4 py-3 font-semibold">Statut</th>
                    <th class="px-4 py-3 font-semibold ">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700">
            @forelse($tickets as $t)
                <tr class="align-top hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('tickets.show', $t) }}" class="text-[#f37021] hover:underline">{{ $t->ticket_number }}</a>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-slate-500">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">{{ $t->user->name }}</td>
                    <td class="px-4 py-3">{{ $t->office_number }}</td>
                    <td class="px-4 py-3">{{ $t->category->name }}</td>
                    <td class="px-4 py-3">{{ $t->incidentType->name }}</td>
                    <td class="max-w-xs text-slate-600" title="{{ $t->message }}">
                    {{ $t->message ? \Illuminate\Support\Str::limit($t->message, 60) : 'Aucun message' }} </td>

                    <td class="px-4 py-3"><x-status-badge :status="$t->status" /></td>
                    <td class="py-3 text-right"><x-ticket-actions :ticket="$t" /></td>
                </tr>
            @empty
                <tr><td colspan="8" class="py-8 text-center text-slate-400">Aucun ticket.</td></tr>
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
                        <span class="font-medium text-slate-400">Demandeur :</span>
                        <span class="text-right font-medium text-slate-900">{{ $t->user->name }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Bureau :</span>
                        <span class="text-right text-slate-900">{{ $t->office_number }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Catégorie :</span>
                        <span class="text-right text-slate-900">{{ $t->category->name }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Type de problème :</span>
                        <span class="text-right text-slate-900">{{ $t->incidentType->name }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="font-medium text-slate-400">Date :</span>
                        <span class="text-right text-slate-500">{{ $t->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 pt-3">
                    <x-ticket-actions :ticket="$t" />
                </div>
            </div>
        @empty
            <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-400">Aucun ticket.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $tickets->links() }}</div>
</x-dashboard>
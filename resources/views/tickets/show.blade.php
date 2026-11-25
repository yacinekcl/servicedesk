<x-dashboard :title="'Ticket '.$ticket->ticket_number">
    <x-slot:actions>
        <a href="{{ $canManage ? route('tickets.processing') : route('tickets.index') }}"
           class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition-colors hover:bg-slate-50">
            ← Retour
        </a>
    </x-slot:actions>

    @error('action')
        <div class="mb-4 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $message }}</div>
    @enderror
    @error('cancel')
        <div class="mb-4 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $message }}</div>
    @enderror

    <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-md border border-slate-100 bg-slate-50/70 p-3">
                <dt class="text-xs font-medium text-slate-500">Demandeur</dt>
                <dd class="mt-1 font-medium text-slate-900">{{ $ticket->user->name }} ({{ $ticket->user->sona }})</dd>
            </div>
            <div class="rounded-md border border-slate-100 bg-slate-50/70 p-3">
                <dt class="text-xs font-medium text-slate-500">N° de bureau</dt>
                <dd class="mt-1 font-medium text-slate-900">{{ $ticket->office_number }}</dd>
            </div>
            <div class="rounded-md border border-slate-100 bg-slate-50/70 p-3">
                <dt class="text-xs font-medium text-slate-500">Catégorie</dt>
                <dd class="mt-1 font-medium text-slate-900">{{ $ticket->category->name }}</dd>
            </div>
            <div class="rounded-md border border-slate-100 bg-slate-50/70 p-3">
                <dt class="text-xs font-medium text-slate-500">Type de problème</dt>
                <dd class="mt-1 font-medium text-slate-900">{{ $ticket->incidentType->name }}</dd>
            </div>
            <div class="rounded-md border border-slate-100 bg-slate-50/70 p-3">
                <dt class="text-xs font-medium text-slate-500">Statut</dt>
                <dd class="mt-1"><x-status-badge :status="$ticket->status" /></dd>
            </div>
            <div class="rounded-md border border-slate-100 bg-slate-50/70 p-3">
                <dt class="text-xs font-medium text-slate-500">Créé le</dt>
                <dd class="mt-1 font-medium text-slate-900">{{ $ticket->created_at->format('d/m/Y H:i') }}</dd>
            </div>
            <div class="rounded-md border border-slate-100 bg-slate-50/70 p-3">
                <dt class="text-xs font-medium text-slate-500">Pris en charge par</dt>
                <dd class="mt-1 font-medium text-slate-900">{{ $ticket->assignee?->name ?? '—' }}</dd>
            </div>
            <div class="rounded-md border border-slate-100 bg-slate-50/70 p-3">
                <dt class="text-xs font-medium text-slate-500">Dernière mise à jour</dt>
                <dd class="mt-1 font-medium text-slate-900">{{ $ticket->updated_at->format('d/m/Y H:i') }}</dd>
            </div>
        </dl>

        <div class="mt-6 border-t border-slate-100 pt-5">
            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Description</p>
            <div class="whitespace-pre-line rounded-md border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">{{ $ticket->message ?: 'Aucune description.' }}</div>
        </div>

        @if($canManage)
            <div class="mt-6 flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 pt-4">
                <x-ticket-actions :ticket="$ticket" />
            </div>
        @elseif($isOwner && $ticket->status === \App\Models\Ticket::STATUS_PENDING)
            <div class="mt-6 flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 pt-4">
                <form method="POST" action="{{ route('tickets.cancel', $ticket) }}"
                      onsubmit="return confirm('Annuler le ticket {{ $ticket->ticket_number }} ?')">
                    @csrf
                    @method('PATCH')
                    <button class="rounded-md border border-rose-300 bg-white px-4 py-2 text-xs font-medium text-rose-600 transition-colors hover:bg-rose-50">
                        Annuler ce ticket
                    </button>
                </form>
            </div>
        @endif
    </div>
</x-dashboard>
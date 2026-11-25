@props(['ticket'])

<div class="flex flex-wrap gap-2">
    @if($ticket->status === \App\Models\Ticket::STATUS_PENDING)
        <form method="POST" action="{{ route('tickets.processing.take', $ticket) }}">
            @csrf
            @method('PATCH')
            <button class="rounded bg-sky-600 px-3 py-1 text-xs text-white hover:bg-sky-500">Prendre en charge</button>
        </form>
    @endif

    @if($ticket->status === \App\Models\Ticket::STATUS_IN_PROGRESS)
        <form method="POST" action="{{ route('tickets.processing.close', $ticket) }}"
              onsubmit="return confirm('Clôturer le ticket {{ $ticket->ticket_number }} ?')">
            @csrf
            @method('PATCH')
            <button class="rounded bg-green-600 px-3 py-1 text-xs text-white hover:bg-green-500">Clôturer</button>
        </form>
    @endif

    @if(in_array($ticket->status, [\App\Models\Ticket::STATUS_PENDING, \App\Models\Ticket::STATUS_IN_PROGRESS]))
        <form method="POST" action="{{ route('tickets.processing.cancel', $ticket) }}"
              onsubmit="return confirm('Annuler le ticket {{ $ticket->ticket_number }} ?')">
            @csrf
            @method('PATCH')
            <button class="rounded border border-red-300 px-3 py-1 text-xs text-red-600 hover:bg-red-50">Annuler ce ticket</button>
        </form>
    @endif
</div>
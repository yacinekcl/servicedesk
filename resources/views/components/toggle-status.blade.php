@props(['action', 'active', 'confirm' => null, 'disabled' => false, 'reason' => null])

@if($disabled)
    <button type="button" disabled title="{{ $reason }}"
            class="cursor-not-allowed rounded-md border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-300">
        {{ $active ? 'Désactiver' : 'Activer' }}
    </button>
@else
    <form method="POST" action="{{ $action }}"
          @if($active && $confirm) onsubmit="return confirm(@js($confirm))" @endif>
        @csrf
        @method('PATCH')
        <button class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-50">
            {{ $active ? 'Désactiver' : 'Activer' }}
        </button>
    </form>
@endif
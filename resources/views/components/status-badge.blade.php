@props(['status'])

@php
    $colors = [
        \App\Models\Ticket::STATUS_PENDING => 'bg-amber-100 text-amber-800',
        \App\Models\Ticket::STATUS_IN_PROGRESS => 'bg-sky-100 text-sky-800',
        \App\Models\Ticket::STATUS_CLOSED => 'bg-green-100 text-green-800',
        \App\Models\Ticket::STATUS_CANCELLED => 'bg-gray-200 text-gray-600',
    ];
@endphp

<span class="rounded px-2 py-1 text-xs {{ $colors[$status] ?? 'bg-gray-100 text-gray-600' }}">
    {{ \App\Models\Ticket::STATUS_LABELS[$status] ?? $status }}
</span>
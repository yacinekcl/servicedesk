@props(['title'])

<x-layouts.app :title="$title">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">{{ $title }}</h1>
        {{ $actions ?? '' }}
    </div>

    <div class="rounded-lg bg-white shadow p-6 ">
        {{ $slot }}
    </div>
</x-layouts.app>
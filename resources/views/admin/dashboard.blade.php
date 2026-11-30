@php
    $statusStyles = [
        \App\Models\Ticket::STATUS_PENDING => ['label' => 'En attente', 'box' => 'border-amber-200 bg-amber-50', 'num' => 'text-amber-700'],
        \App\Models\Ticket::STATUS_IN_PROGRESS => ['label' => 'En cours', 'box' => 'border-sky-200 bg-sky-50', 'num' => 'text-sky-700'],
        \App\Models\Ticket::STATUS_CLOSED => ['label' => 'Clôturés', 'box' => 'border-emerald-200 bg-emerald-50', 'num' => 'text-emerald-700'],
        \App\Models\Ticket::STATUS_CANCELLED => ['label' => 'Annulés', 'box' => 'border-slate-200 bg-slate-50', 'num' => 'text-slate-600'],
    ];

    $inProgress = $statuses[\App\Models\Ticket::STATUS_IN_PROGRESS];
    $closed = $statuses[\App\Models\Ticket::STATUS_CLOSED];
    $maxCategory = max(1, collect($categories)->max('count'));
    $dashboardData = [
    'pie' => ['inProgress' => $inProgress, 'closed' => $closed],
    'categories' => $categories,
];
@endphp

<x-dashboard title="Tableau de bord">
    <x-slot:actions>
        <form method="GET" action="{{ route('admin.dashboard') }}">
            <label for="period" class="sr-only">Période</label>
            <select id="period" name="period" onchange="this.form.submit()"
                    class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-orange-500 focus:outline-none">
                @foreach($periods as $value => $label)
                    <option value="{{ $value }}" @selected($period === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </x-slot:actions>

    <p class="mb-5 text-sm text-slate-600">
        {{ $start ? 'Depuis le '.$start->format('d/m/Y') : 'Depuis le début' }}
    </p>

    {{-- Cartes : total et statuts --}}
    <div class="mb-6 grid grid-cols-2 gap-3 lg:grid-cols-5">
        <div class="col-span-2 rounded-lg border border-orange-200 bg-orange-50 p-4 shadow-sm lg:col-span-1">
            <p class="text-xs font-medium text-slate-500">Total des tickets</p>
            <p class="mt-1 text-3xl font-bold text-[#f37021]">{{ $total }}</p>
        </div>
        @foreach($statusStyles as $key => $s)
            <div class="rounded-lg border p-4 shadow-sm {{ $s['box'] }}">
                <p class="text-xs font-medium text-slate-500">{{ $s['label'] }}</p>
                <p class="mt-1 text-3xl font-bold {{ $s['num'] }}">{{ $statuses[$key] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mb-6 grid gap-6 lg:grid-cols-2">
        {{-- Pie Chart / Camembert --}}
        <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <h2 class="mb-3 text-sm font-semibold text-slate-800">En cours de traitement vs clôturés</h2>
            @if($inProgress + $closed > 0)
                <div class="relative h-64"><canvas id="status-chart"></canvas></div>
            @else
                <p class="py-16 text-center text-sm text-slate-400">Aucune donnée sur la période.</p>
            @endif
        </section>

        {{-- Meilleurs techniciens --}}
        <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <h2 class="text-sm font-semibold text-slate-800">Meilleurs techniciens</h2>
            <p class="mb-3 text-xs text-slate-500">Tickets clôturés pendant la période</p>

            @if(count($ranking) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-200 text-xs text-slate-500">
                            <tr>
                                <th class="py-2 pr-3 font-semibold">#</th>
                                <th class="py-2 pr-3 font-semibold">Technicien</th>
                                <th class="py-2 pr-3 font-semibold">Clôturés</th>
                                <th class="py-2 pr-3 font-semibold" title="Moyenne entre la prise en charge et la clôture">Traitement</th>
                                <th class="py-2 font-semibold" title="Moyenne entre la création et la prise en charge">Prise en charge</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach($ranking as $i => $r)
                            <tr>
                                <td class="py-2 pr-3 font-semibold {{ $i === 0 ? 'text-[#f37021]' : 'text-slate-400' }}">{{ $i + 1 }}</td>
                                <td class="py-2 pr-3 font-medium text-slate-900">{{ $r['name'] }}</td>
                                <td class="py-2 pr-3 font-semibold">{{ $r['closed'] }}</td>
                                <td class="whitespace-nowrap py-2 pr-3 text-slate-600">{{ $r['handling'] }}</td>
                                <td class="whitespace-nowrap py-2 text-slate-600">{{ $r['response'] }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="py-16 text-center text-sm text-slate-400">Aucun ticket clôturé sur la période.</p>
            @endif
        </section>
    </div>

    {{-- Cartes : classement des catégories --}}
    <section>
        <div class="mb-3 flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="text-sm font-semibold text-slate-800">Tickets par catégorie</h2>
            <p class="text-xs text-slate-500">Cliquez sur une catégorie pour voir le détail par type d'incident.</p>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($categories as $i => $c)
                @php $pct = $total > 0 ? round($c['count'] / $total * 100) : 0; @endphp
                <button type="button" data-category="{{ $c['id'] }}"
                        class="rounded-lg border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-[#f37021] hover:shadow {{ $c['count'] === 0 ? 'opacity-60' : '' }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600">
                            {{ $c['count'] > 0 ? '#'.($i + 1) : '—' }}
                        </span>
                        @unless($c['active'])
                            <span class="text-xs text-slate-400">Inactive</span>
                        @endunless
                    </div>
                    <p class="mt-2 truncate font-semibold text-slate-900">{{ $c['name'] }}</p>
                    <p class="mt-1 text-3xl font-bold text-[#f37021]">{{ $c['count'] }}</p>
                    <p class="text-xs text-slate-500">{{ $pct }} % des tickets</p>
                    <div class="mt-3 h-1.5 rounded-full bg-slate-100">
                        <div class="h-1.5 rounded-full bg-[#f37021]" style="width: {{ round($c['count'] / $maxCategory * 100) }}%"></div>
                    </div>
                </button>
            @empty
                <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-400 sm:col-span-2 lg:col-span-3">Aucune catégorie.</div>
            @endforelse
        </div>
    </section>

    {{-- Fenêtre : classement des types d'incident d'une catégorie --}}
    <dialog id="category-dialog" class="m-auto max-h-[85vh] w-full max-w-lg overflow-y-auto rounded-lg border border-slate-200 bg-white p-0 shadow-xl backdrop:bg-black/40">
        <div class="space-y-4 p-6">
            <div>
                <h2 id="cat-title" class="text-lg font-bold text-slate-900"></h2>
                <p id="cat-total" class="text-sm text-slate-500"></p>
            </div>
            <ol id="cat-types" class="space-y-3"></ol>
            <div class="flex justify-end border-t border-slate-100 pt-4">
                <button type="button" onclick="this.closest('dialog').close()"
                        class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Fermer</button>
            </div>
        </div>
    </dialog>

    <script type="application/json" id="dashboard-data">@json($dashboardData)</script>

    <script>
        const data = JSON.parse(document.getElementById('dashboard-data').textContent);
        const dialog = document.getElementById('category-dialog');

        const el = (tag, cls, text) => {
            const node = document.createElement(tag);
            if (cls) node.className = cls;
            if (text !== undefined) node.textContent = text;
            return node;
        };

        function openCategory(id) {
            const c = data.categories.find((x) => x.id === id);
            if (!c) return;

            document.getElementById('cat-title').textContent = c.name;
            document.getElementById('cat-total').textContent =
                c.count + (c.count > 1 ? ' tickets' : ' ticket') + ' sur la période';

            const list = document.getElementById('cat-types');
            list.replaceChildren();

            if (c.types.length === 0) {
                list.append(el('li', 'text-sm text-slate-400', "Aucun type d'incident pour cette catégorie."));
            }

            const max = Math.max(1, ...c.types.map((t) => t.count));

            c.types.forEach((t, i) => {
                const li = el('li', t.count === 0 ? 'opacity-50' : '');

                const row = el('div', 'flex items-baseline justify-between gap-3 text-sm');
                const label = (t.count > 0 ? '#' + (i + 1) + '  ' : '') + t.name + (t.active ? '' : ' (inactif)');
                row.append(el('span', 'font-medium text-slate-800', label));
                row.append(el('span', 'font-semibold text-slate-900', String(t.count)));

                const track = el('div', 'mt-1 h-1.5 rounded-full bg-slate-100');
                const bar = el('div', 'h-1.5 rounded-full bg-[#f37021]');
                bar.style.width = Math.round((t.count / max) * 100) + '%';
                track.append(bar);

                li.append(row, track);
                list.append(li);
            });

            dialog.showModal();
        }

        document.querySelectorAll('[data-category]').forEach((button) => {
            button.addEventListener('click', () => openCategory(Number(button.dataset.category)));
        });

        // Clic sur le fond sombre : fermer
        dialog.addEventListener('click', (e) => {
            if (e.target === dialog) dialog.close();
        });
    </script>
</x-dashboard>
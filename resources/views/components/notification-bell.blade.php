@php $unread = auth()->user()->unreadNotifications()->count(); @endphp

<details id="notif-bell" data-dropdown class="relative">
    <summary aria-label="Notifications"
             class="relative flex size-10 cursor-pointer list-none items-center justify-center rounded-md text-white hover:bg-gray-600 [&::-webkit-details-marker]:hidden">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5" aria-hidden="true">
            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
        </svg>
        <span id="notif-badge"
              class="absolute right-0.5 top-0.5 min-w-5 rounded-full bg-[#f37021] px-1 text-center text-[11px] font-semibold leading-5 text-white {{ $unread > 0 ? '' : 'hidden' }}">{{ $unread > 9 ? '9+' : $unread }}</span>
    </summary>

    <div class="fixed inset-x-3 top-[4.5rem] z-30 rounded-md border border-slate-200 bg-white shadow-lg md:absolute md:inset-x-auto md:right-0 md:top-12 md:w-96">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <p class="text-sm font-semibold text-slate-900">Notifications</p>
            <button type="button" id="notif-read-all" class="text-xs font-medium text-[#f37021] hover:underline">Tout marquer comme lu</button>
        </div>
        <ul id="notif-list" class="max-h-96 divide-y divide-slate-100 overflow-y-auto">
            <li class="px-4 py-6 text-center text-sm text-slate-400">Chargement…</li>
        </ul>
    </div>
</details>

<script>
    (() => {
        const feedUrl = @json(route('notifications.index'));
        const readAllUrl = @json(route('notifications.read-all'));
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
        const INTERVAL = 15000; // 15 secondes

        const root = document.getElementById('notif-bell');
        const badge = document.getElementById('notif-badge');
        const list = document.getElementById('notif-list');
        const readAll = document.getElementById('notif-read-all');
        let timer = null;

        const el = (tag, cls, text) => {
            const node = document.createElement(tag);
            if (cls) node.className = cls;
            if (text !== undefined) node.textContent = text;
            return node;
        };

        function render({ unread, items }) {
            badge.textContent = unread > 9 ? '9+' : String(unread);
            badge.classList.toggle('hidden', unread === 0);

            list.replaceChildren();

            if (items.length === 0) {
                const empty = el('li', 'px-4 py-6 text-center text-sm text-slate-400', 'Aucune notification.');
                list.append(empty);
                return;
            }

            items.forEach((n) => {
                const li = document.createElement('li');
                const link = el('a', 'flex gap-3 px-4 py-3 text-sm hover:bg-slate-50 ' + (n.read ? '' : 'bg-orange-50'));
                link.href = n.url;

                const dot = el('span', 'mt-1.5 size-2 shrink-0 rounded-full ' + (n.read ? 'bg-transparent' : 'bg-[#f37021]'));
                const body = el('span', 'min-w-0');
                body.append(
                    el('span', 'block text-slate-800', n.text),
                    el('span', 'mt-0.5 block text-xs text-slate-500', n.time),
                );

                link.append(dot, body);
                li.append(link);
                list.append(li);
            });
        }

        async function refresh() {
            if (document.hidden) return;

            try {
                const response = await fetch(feedUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                });

                if (response.status === 401 || response.status === 419) {
                    clearInterval(timer); // session expirée : on arrête
                    return;
                }

                if (response.ok) render(await response.json());
            } catch (e) {
                // réseau indisponible : nouvel essai au prochain cycle
            }
        }

        refresh();
        timer = setInterval(refresh, INTERVAL);

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) refresh();
        });

        root.addEventListener('toggle', () => {
            if (root.open) refresh();
        });

        readAll.addEventListener('click', async () => {
            await fetch(readAllUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });
            refresh();
        });
    })();
</script>
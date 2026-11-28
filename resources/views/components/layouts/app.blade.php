@php
    $menu = collect();

    if (auth()->check()) {
        $menu = collect([
            ['label' => 'Tableau de bord', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'can' => 'admin', 'active' => ['admin.dashboard']],
            ['label' => 'Mes demandes', 'route' => 'tickets.index', 'icon' => 'tickets', 'can' => null, 'active' => ['tickets.index']],
            ['label' => 'Traitement des tickets', 'route' => 'tickets.processing', 'icon' => 'processing', 'can' => 'handle-tickets', 'active' => ['tickets.processing*']],
            ['label' => 'Utilisateurs', 'route' => 'users.index', 'icon' => 'users', 'can' => 'admin', 'active' => ['users.*']],
            ['label' => 'Rôles', 'route' => 'roles.index', 'icon' => 'roles', 'can' => 'admin', 'active' => ['roles.*']],
            ['label' => 'Catégories et types d\'incidents', 'route' => 'categories.index', 'icon' => 'categories', 'can' => 'admin', 'active' => ['categories.*']],
        ])->filter(fn ($item) => \Illuminate\Support\Facades\Route::has($item['route'])
            && ($item['can'] === null || auth()->user()->can($item['can']))
        )->values();
    }

    $user = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Service Desk' }} | Service Desk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    @auth
        <!-- Top Navbar -->
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b-[7px] border-orange-500 bg-[#373c42] px-4 md:px-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-lg font-semibold text-white">
                <span>Service Desk</span>
            </a>

            <!-- Center Brand Watermark -->
            <x-logo
                class="pointer-events-none absolute left-1/2 top-1/2 hidden h-14 w-auto -translate-x-1/2 -translate-y-1/2 sm:block"
            />

            <!-- Desktop User Dropdown -->
            <details data-dropdown class="relative hidden md:block">
                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-md px-2 py-1.5 hover:bg-gray-600 [&::-webkit-details-marker]:hidden">
                    <span class="flex size-9 items-center justify-center rounded-full bg-amber-100 text-sm font-semibold text-amber-900">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                    <span class="min-w-0 text-left">
                        <span class="block truncate text-sm font-medium text-white">{{ $user->name }}</span>
                        <span class="block truncate text-xs text-slate-300">{{ $user->role->name }}</span>
                    </span>
                </summary>

                <div class="absolute right-0 top-12 z-10 w-64 rounded-md border border-slate-200 bg-white p-2 shadow-lg">
                    <div class="border-b border-slate-100 px-3 pb-2 pt-1">
                        <p class="truncate text-sm font-medium text-slate-900">{{ $user->name }}</p>
                        <p class="truncate text-xs text-slate-500">Sona : {{ $user->sona }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $user->role->name }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="pt-2">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-3 rounded px-3 py-2 text-left text-sm text-slate-600 transition-colors hover:bg-rose-50 hover:text-rose-700">
                            <x-icon-log-out class="size-5" />
                            <span>Déconnexion</span>
                        </button>
                    </form>
                </div>
            </details>

            <!-- Mobile Navigation Dropdown -->
            <details data-dropdown class="relative md:hidden">
                <summary aria-label="Ouvrir la navigation" class="flex size-10 cursor-pointer list-none items-center justify-center rounded-md text-white hover:bg-gray-600 [&::-webkit-details-marker]:hidden">
                    <x-icon-menu class="size-6" />
                </summary>

                <nav aria-label="Navigation mobile" class="absolute right-0 top-12 z-10 w-64 space-y-1 rounded-md border border-slate-200 bg-white p-2 shadow-lg">
                    <div class="mb-1 border-b border-slate-100 px-3 pb-2 pt-1">
                        <p class="truncate text-sm font-medium text-slate-900">{{ $user->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $user->role->name }}</p>
                    </div>

                    @foreach($menu as $item)
                        <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded px-3 py-2.5 text-sm text-slate-700 hover:bg-slate-100">
                            <x-menu-icon :name="$item['icon']" />
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                    <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 pt-1">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-3 rounded px-3 py-2.5 text-left text-sm text-rose-700 hover:bg-rose-50">
                            <x-icon-log-out class="size-5" />
                            <span>Déconnexion</span>
                        </button>
                    </form>
                </nav>
            </details>
        </header>

        <!-- Body Layout -->
        <div class="flex min-h-[calc(100vh-4rem)]">
            <!-- Desktop Sidebar -->
            <aside class="sticky top-16 hidden h-[calc(100vh-4rem)] w-64 shrink-0 flex-col overflow-y-auto border-r border-slate-200 bg-[#464a50] md:flex">
                <nav aria-label="Navigation principale" class="flex-1 space-y-1 px-3 py-6">
                    @foreach($menu as $item)
                        @php $active = request()->routeIs(...$item['active']); @endphp
                        <a href="{{ route($item['route']) }}" @class([
                            'flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors',
                            'bg-[#f37021] text-white' => $active,
                            'text-white hover:bg-slate-100 hover:text-slate-900' => ! $active,
                        ])>
                            <x-menu-icon :name="$item['icon']" />
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </aside>

            <!-- Main Content -->
            <main class="min-w-0 flex-1 bg-gray-300 px-4 py-6 sm:px-6 md:px-8 md:py-8">
                <div class="mx-auto max-w-6xl">
                    @if(session('success'))
                        <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>

        <script>
            document.addEventListener('click', (e) => {
                document.querySelectorAll('details[data-dropdown][open]').forEach((dropdown) => {
                    if (! dropdown.contains(e.target)) {
                        dropdown.removeAttribute('open');
                    }
                });
            });
        </script>
    @else
        <!-- Login/Guest Header -->
        <header class="relative border-b-[7px] border-orange-500 bg-[#373c42]">
            <div class="mx-auto flex h-16 max-w-6xl items-center px-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-lg font-semibold text-white">
                    <span>Service Desk</span>
                </a>
                <x-logo
                    class="pointer-events-none absolute left-1/2 top-1/2  h-14 w-auto -translate-x-1/2 -translate-y-1/2 sm:block"
                />
            </div>
        </header>

        <!-- Login/Guest Content -->
        <main
            class="flex min-h-[calc(100vh-4rem-7px)] items-center justify-center bg-cover bg-center bg-no-repeat"
            style="background-image: url('{{ asset('images/login-background.jpg') }}')"
        >
            {{ $slot }}
        </main>
    @endauth
</body>
</html>
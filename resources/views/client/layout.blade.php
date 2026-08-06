<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace Client') · GarageCenter</title>
    {{--
        NOTE ÉQUIPE : Tailwind est chargé via CDN pour l'instant afin que
        l'espace client fonctionne indépendamment du pipeline Vite tant que
        celui-ci n'est pas configuré/partagé par l'équipe. À remplacer par
        @vite(...) une fois la config Tailwind commune stabilisée.
    --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#1F4E5F', dark: '#163942' },
                        accent: '#C0392B',
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="min-h-screen flex">

        <aside class="w-64 shrink-0 bg-primary text-white flex flex-col">
            <div class="px-6 py-5 border-b border-white/10">
                <p class="text-lg font-bold">GarageCenter</p>
                <p class="text-xs text-white/60">Espace Client</p>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
                @php
                    $links = [
                        ['route' => 'client.dashboard', 'label' => 'Tableau de bord', 'icon' => '🏠'],
                        ['route' => 'client.garages.index', 'label' => 'Mes garages', 'icon' => '🏢'],
                        ['route' => 'client.vehicles.index', 'label' => 'Mes véhicules', 'icon' => '🚗'],
                        ['route' => 'client.rendez-vous.index', 'label' => 'Rendez-vous', 'icon' => '📅'],
                        ['route' => 'client.devis.index', 'label' => 'Devis', 'icon' => '📄'],
                        ['route' => 'client.interventions.index', 'label' => 'Interventions', 'icon' => '🔧'],
                        ['route' => 'client.garanties.index', 'label' => 'Garanties', 'icon' => '🛡️'],
                        ['route' => 'client.factures.index', 'label' => 'Factures', 'icon' => '💳'],
                        ['route' => 'client.wallet.index', 'label' => 'Mon portefeuille', 'icon' => '💰'],
                        ['route' => 'client.notifications.index', 'label' => 'Notifications', 'icon' => '🔔'],
                    ];
                @endphp

                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg transition
                              {{ request()->routeIs($link['route'].'*') ? 'bg-white/15 font-semibold' : 'hover:bg-white/10 text-white/85' }}">
                        <span>{{ $link['icon'] }}</span>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="px-3 py-4 border-t border-white/10 text-sm">
                <a href="{{ route('client.profile.show') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white/10 text-white/85">
                    <span>👤</span>
                    <span>{{ auth()->user()?->full_name ?? 'Profil' }}</span>
                </a>
                @if (app()->environment('local'))
                    <form action="{{ route('dev.logout') }}" method="POST" class="mt-1">
                        @csrf
                        <button type="submit" class="w-full text-left flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white/10 text-white/60 text-xs">
                            <span>🚪</span> Déconnexion (dev)
                        </button>
                    </form>
                @endif
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between">
                <h1 class="text-xl font-bold text-primary">@yield('title', 'Tableau de bord')</h1>
                @isset($garage)
                    <span class="text-sm text-slate-500">{{ $garage->nom }}</span>
                @endisset
            </header>

            <main class="flex-1 p-8">
                @if (session('status'))
                    <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

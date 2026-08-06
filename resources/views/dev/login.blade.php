<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion (dev) · GarageCenter</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { primary: '#1F4E5F', accent: '#C0392B' } } },
        };
    </script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-2xl bg-white rounded-xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Connexion temporaire (dev)</h1>
        <p class="text-sm text-slate-500 mt-1 mb-6">
            Le module d'authentification n'est pas encore branché. Choisis un
            utilisateur seedé pour te connecter et tester les espaces.
            Cette page disparaîtra dès que le vrai login sera prêt.
        </p>

        <div class="divide-y divide-slate-100 border border-slate-200 rounded-lg overflow-hidden">
            @forelse ($users as $user)
                <a href="{{ route('dev.login.as', $user) }}"
                   class="flex items-center justify-between px-4 py-3 hover:bg-slate-50 transition">
                    <div>
                        <p class="font-medium text-slate-800">{{ $user->prenom }} {{ $user->nom }}</p>
                        <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    </div>
                    <div class="flex gap-1">
                        @forelse ($user->garageUsers as $gu)
                            <span class="text-xs px-2 py-1 rounded-full
                                {{ $gu->role === 'CLIENT' ? 'bg-primary/10 text-primary' : 'bg-accent/10 text-accent' }}">
                                {{ $gu->role }}
                            </span>
                        @empty
                            @if ($user->is_superuser)
                                <span class="text-xs px-2 py-1 rounded-full bg-slate-800 text-white">SUPER ADMIN</span>
                            @endif
                        @endforelse
                    </div>
                </a>
            @empty
                <p class="px-4 py-6 text-sm text-slate-500">
                    Aucun utilisateur en base. Lance <code class="bg-slate-100 px-1 rounded">php artisan migrate --seed</code>.
                </p>
            @endforelse
        </div>
    </div>
</body>
</html>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord - Gestion de Freelance</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="min-h-screen md:flex">
        <aside class="bg-slate-950 px-5 py-6 text-white md:w-64">
            <a class="text-lg font-bold" href="{{ route('dashboard') }}">Gestion de Freelance</a>
            <nav class="mt-8 flex gap-2 overflow-x-auto md:flex-col" aria-label="Navigation principale">
                <a class="rounded-lg bg-blue-700 px-3 py-2" href="{{ route('dashboard') }}">Tableau de bord</a>
                <span class="rounded-lg px-3 py-2 text-slate-300">Clients</span>
                <span class="rounded-lg px-3 py-2 text-slate-300">Projets</span>
                <span class="rounded-lg px-3 py-2 text-slate-300">Tâches</span>
                <span class="rounded-lg px-3 py-2 text-slate-300">Devis</span>
                <span class="rounded-lg px-3 py-2 text-slate-300">Factures</span>
                <span class="rounded-lg px-3 py-2 text-slate-300">Paiements</span>
            </nav>
            <form class="mt-8" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-sm text-slate-300 hover:text-white" type="submit">Se déconnecter</button>
            </form>
        </aside>
        <main class="w-full p-5 md:p-10">
            <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-blue-700">Vue d'ensemble</p>
                    <h1 class="mt-1 text-3xl font-bold">Bonjour, {{ auth()->user()->name }}</h1>
                    <p class="mt-2 text-slate-600">Voici les éléments qui nécessitent votre attention.</p>
                </div>
            </header>
            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Indicateurs de l'activité">
                @foreach ([
                    'Projets actifs' => $summary['active_projects'],
                    'Tâches à venir' => $summary['upcoming_tasks'],
                    'Devis en attente' => $summary['pending_quotes'],
                    'Factures en retard' => $summary['overdue_invoices'],
                ] as $label => $value)
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h2 class="text-sm font-medium text-slate-600">{{ $label }}</h2>
                        <p class="mt-3 text-3xl font-bold">{{ $value }}</p>
                    </article>
                @endforeach
            </section>
            <section class="mt-8 rounded-xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-semibold">Votre activité, au même endroit</h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                    Gérez vos clients et missions, planifiez vos tâches, préparez vos devis et suivez les factures et paiements.
                </p>
            </section>
        </main>
    </div>
</body>
</html>

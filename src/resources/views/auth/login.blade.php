<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - Gestion de Freelance</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="mx-auto flex min-h-screen max-w-md items-center px-6">
        <section class="w-full rounded-2xl bg-white p-8 shadow">
            <p class="text-sm font-semibold text-blue-700">Gestion de Freelance</p>
            <h1 class="mt-2 text-2xl font-bold">Connexion</h1>
            <p class="mt-2 text-sm text-slate-600">Connectez-vous pour accéder à votre activité.</p>
            <form class="mt-6 space-y-4" method="POST" action="{{ route('login.store') }}">
                @csrf
                <div>
                    <label class="block text-sm font-medium" for="email">Adresse e-mail</label>
                    <input class="mt-1 w-full rounded-lg border-slate-300" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium" for="password">Mot de passe</label>
                    <input class="mt-1 w-full rounded-lg border-slate-300" id="password" name="password" type="password" required autocomplete="current-password">
                    @error('password') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input name="remember" type="checkbox" value="1" class="rounded border-slate-300">
                    Se souvenir de moi
                </label>
                <button class="w-full rounded-lg bg-blue-700 px-4 py-2.5 font-semibold text-white hover:bg-blue-800" type="submit">Se connecter</button>
            </form>
        </section>
    </main>
</body>
</html>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer un compte - Gestion de Freelance</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="mx-auto flex min-h-screen max-w-md items-center px-6">
        <section class="w-full rounded-2xl bg-white p-8 shadow">
            <p class="text-sm font-semibold text-blue-700">Gestion de Freelance</p>
            <h1 class="mt-2 text-2xl font-bold">Créer votre compte</h1>
            <p class="mt-2 text-sm text-slate-600">Votre espace privé pour gérer votre activité.</p>
            <form class="mt-6 space-y-4" method="POST" action="{{ route('register.store') }}">
                @csrf
                <div>
                    <label class="block text-sm font-medium" for="name">Nom</label>
                    <input class="mt-1 w-full rounded-lg border-slate-300" id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" autofocus>
                    @error('name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium" for="email">Adresse e-mail</label>
                    <input class="mt-1 w-full rounded-lg border-slate-300" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
                    @error('email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium" for="password">Mot de passe (12 caractères minimum)</label>
                    <input class="mt-1 w-full rounded-lg border-slate-300" id="password" name="password" type="password" required autocomplete="new-password">
                    @error('password') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium" for="password_confirmation">Confirmer le mot de passe</label>
                    <input class="mt-1 w-full rounded-lg border-slate-300" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                </div>
                <button class="w-full rounded-lg bg-blue-700 px-4 py-2.5 font-semibold text-white hover:bg-blue-800" type="submit">Créer mon compte</button>
            </form>
            <p class="mt-5 text-sm text-slate-600">Déjà inscrit ? <a class="font-medium text-blue-700" href="{{ route('login') }}">Se connecter</a></p>
        </section>
    </main>
</body>
</html>

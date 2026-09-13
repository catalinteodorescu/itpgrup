<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Autentificare · ITPgrup admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-paper">

    <div class="w-full max-w-sm">
        <div class="mb-6 text-center font-display text-lg font-semibold text-ink">
            ITP<span class="text-brand-500">grup</span> <span class="text-ink-soft font-normal">admin</span>
        </div>

        <form method="POST" action="{{ route('admin.login') }}" class="record space-y-4 p-6">
            @csrf

            @if($errors->any())
                <div class="rounded border border-brick/30 bg-brick/5 px-3.5 py-2.5 text-sm text-brick">
                    {{ $errors->first() }}
                </div>
            @endif

            <x-field label="Email" name="email" type="email" required autofocus />
            <x-field label="Parolă" name="password" type="password" required />

            <label class="flex items-center gap-2 text-sm text-ink-soft">
                <input type="checkbox" name="remember" class="rounded border-line">
                Ține-mă minte
            </label>

            <button type="submit" class="btn-primary w-full">Intră în cont</button>
        </form>
    </div>

</body>
</html>

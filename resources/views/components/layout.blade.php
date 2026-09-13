<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'ITPgrup — Inspecții tehnice periodice' }}</title>
    <meta name="description" content="{{ $description ?? 'Programează online inspecția tehnică periodică (ITP) pentru auto, moto și ATV. Stații în București și Ilfov.' }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="flex min-h-screen flex-col">

    <header class="border-b border-line bg-white" x-data="{ mobileOpen: false }">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <a href="{{ route('home') }}" class="font-display text-lg font-semibold text-ink">
                ITP<span class="text-brand-500">grup</span>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-ink-soft md:flex">
                <div x-data="{ open: false }" class="relative" @keydown.escape.window="open = false">
                    <button type="button" @click="open = !open" @click.outside="open = false" class="flex items-center gap-1 hover:text-brand-600">
                        Stație ITP
                        <span class="text-xs" x-text="open ? '▲' : '▼'"></span>
                    </button>
                    <div x-show="open" x-cloak x-transition
                         class="absolute left-0 top-full z-10 mt-2 w-56 rounded border border-line bg-white py-1.5 shadow-card">
                        <a href="{{ route('locations.index') }}" class="block px-4 py-2 hover:bg-paper hover:text-brand-600">Stații & prețuri</a>
                        <a href="{{ route('pages.required-documents') }}" class="block px-4 py-2 hover:bg-paper hover:text-brand-600">Acte necesare ITP</a>
                        <a href="{{ route('pages.itp-verification') }}" class="block px-4 py-2 hover:bg-paper hover:text-brand-600">Verificare ITP</a>
                    </div>
                </div>
                <a href="{{ route('rca.index') }}" class="hover:text-brand-600">Verificare RCA</a>
                <a href="{{ route('pollution-tax.index') }}" class="hover:text-brand-600">Taxă poluare</a>
                <a href="{{ route('insurance.index') }}" class="hover:text-brand-600">Asigurări</a>
                <a href="{{ route('contact.index') }}" class="hover:text-brand-600">Contact</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('booking.create') }}" class="btn-primary">Programează-te</a>
                <button type="button" @click="mobileOpen = !mobileOpen" aria-label="Meniu"
                        class="flex h-9 w-9 items-center justify-center rounded border border-line text-ink md:hidden">
                    <span x-text="mobileOpen ? '✕' : '☰'"></span>
                </button>
            </div>
        </div>

        <nav x-show="mobileOpen" x-cloak x-transition class="border-t border-line px-6 py-4 md:hidden">
            <div class="flex flex-col gap-1 text-sm font-medium text-ink-soft">
                <a href="{{ route('locations.index') }}" class="rounded px-2 py-2 hover:bg-paper hover:text-brand-600">Stații & prețuri</a>
                <a href="{{ route('pages.required-documents') }}" class="rounded px-2 py-2 hover:bg-paper hover:text-brand-600">Acte necesare ITP</a>
                <a href="{{ route('pages.itp-verification') }}" class="rounded px-2 py-2 hover:bg-paper hover:text-brand-600">Verificare ITP</a>
                <a href="{{ route('rca.index') }}" class="rounded px-2 py-2 hover:bg-paper hover:text-brand-600">Verificare RCA</a>
                <a href="{{ route('pollution-tax.index') }}" class="rounded px-2 py-2 hover:bg-paper hover:text-brand-600">Taxă poluare</a>
                <a href="{{ route('insurance.index') }}" class="rounded px-2 py-2 hover:bg-paper hover:text-brand-600">Asigurări</a>
                <a href="{{ route('contact.index') }}" class="rounded px-2 py-2 hover:bg-paper hover:text-brand-600">Contact</a>
            </div>
        </nav>
    </header>

    <x-announcements-banner />

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="border-t border-line bg-white">
        <div class="mx-auto max-w-6xl px-6 py-12">
            <div class="grid gap-10 md:grid-cols-4">
                <div>
                    <div class="font-display text-lg font-semibold text-ink">ITP<span class="text-brand-500">grup</span></div>
                    <p class="mt-3 text-sm text-ink-soft">Inspecții tehnice periodice pentru auto, moto și ATV, în mai multe puncte de lucru din București și Ilfov.</p>

                    <div class="mt-5 flex items-center gap-3">
                        <a href="https://www.facebook.com/www.itpgrup.ro" target="_blank" rel="noopener" aria-label="ITPgrup pe Facebook"
                           class="flex h-8 w-8 items-center justify-center rounded border border-line text-ink-soft hover:border-brand-500 hover:text-brand-600">
                            f
                        </a>
                    </div>
                </div>
                <div>
                    <div class="font-display text-sm font-medium text-ink">Servicii</div>
                    <ul class="mt-3 space-y-2 text-sm text-ink-soft">
                        <li><a href="{{ route('booking.create') }}" class="hover:text-brand-600">Programare ITP online</a></li>
                        <li><a href="{{ route('pages.required-documents') }}" class="hover:text-brand-600">Acte necesare ITP</a></li>
                        <li><a href="{{ route('pages.itp-verification') }}" class="hover:text-brand-600">Verificare ITP</a></li>
                        <li><a href="{{ route('rca.index') }}" class="hover:text-brand-600">Verificare RCA</a></li>
                        <li><a href="{{ route('pollution-tax.index') }}" class="hover:text-brand-600">Calculator taxă de poluare</a></li>
                        <li><a href="{{ route('insurance.index') }}" class="hover:text-brand-600">Asigurări auto</a></li>
                        <li><a href="{{ route('pages.car-sales') }}" class="hover:text-brand-600">Vânzări auto</a></li>
                    </ul>
                </div>
                <div>
                    <div class="font-display text-sm font-medium text-ink">Companie</div>
                    <ul class="mt-3 space-y-2 text-sm text-ink-soft">
                        <li><a href="{{ route('locations.index') }}" class="hover:text-brand-600">Stațiile noastre</a></li>
                        <li><a href="{{ route('pages.partners') }}" class="hover:text-brand-600">Parteneri</a></li>
                        <li><a href="{{ route('pages.legislation') }}" class="hover:text-brand-600">Legislație</a></li>
                        <li><a href="{{ route('contact.index') }}" class="hover:text-brand-600">Contact</a></li>
                    </ul>

                    <div class="mt-5">
                        <div class="font-display text-sm font-medium text-ink">Aplicația ITPgrup</div>
                        <p class="mt-1.5 text-xs text-ink-soft">Notificări când expiră ITP, RCA sau rovinieta.</p>
                        <div class="mt-2.5 flex flex-col gap-2">
                            <a href="https://itunes.apple.com/ro/app/itpgrup/id1358013275?mt=8" target="_blank" rel="noopener"
                               class="record px-3 py-1.5 text-xs font-medium text-ink hover:border-brand-500">App Store ↗</a>
                            <a href="https://play.google.com/store/apps/details?id=com.application.itpgrup" target="_blank" rel="noopener"
                               class="record px-3 py-1.5 text-xs font-medium text-ink hover:border-brand-500">Google Play ↗</a>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="font-display text-sm font-medium text-ink">Legal</div>
                    <ul class="mt-3 space-y-2 text-sm text-ink-soft">
                        <li><a href="{{ route('pages.privacy') }}" class="hover:text-brand-600">Politica de confidențialitate</a></li>
                        <li><a href="{{ route('pages.cookies') }}" class="hover:text-brand-600">Politica cookies</a></li>
                        <li><a href="{{ route('pages.terms') }}" class="hover:text-brand-600">Termeni și condiții</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 border-t border-line pt-6 text-xs text-ink-soft">
                © {{ date('Y') }} ITPgrup. Toate drepturile rezervate.
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>

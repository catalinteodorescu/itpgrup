<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin' }} · ITPgrup</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper text-ink font-body antialiased">

    <div class="flex min-h-screen">
        <aside class="w-60 shrink-0 border-r border-line bg-white">
            <div class="border-b border-line px-5 py-4">
                <a href="{{ route('admin.dashboard') }}" class="font-display text-base font-semibold text-ink">
                    ITP<span class="text-brand-500">grup</span> <span class="text-ink-soft font-normal">admin</span>
                </a>
            </div>

            <nav class="flex flex-col gap-0.5 p-3 text-sm">
                @php
                    $links = [
                        ['route' => 'admin.dashboard', 'label' => 'Tablou de bord', 'match' => 'admin.dashboard'],
                        ['route' => 'admin.announcements.index', 'label' => 'Anunțuri', 'match' => 'admin.announcements.*'],
                        ['route' => 'admin.appointments.index', 'label' => 'Programări', 'match' => 'admin.appointments.*'],
                        ['route' => 'admin.customers.index', 'label' => 'Clienți', 'match' => 'admin.customers.*'],
                        ['route' => 'admin.vehicles.index', 'label' => 'Vehicule', 'match' => 'admin.vehicles.*'],
                        ['route' => 'admin.inspections.index', 'label' => 'Inspecții ITP', 'match' => 'admin.inspections.*'],
                        ['route' => 'admin.insurance-policies.index', 'label' => 'Polițe RCA', 'match' => 'admin.insurance-policies.*'],
                        ['route' => 'admin.insurers.index', 'label' => 'Asigurători', 'match' => 'admin.insurers.*'],
                        ['route' => 'admin.locations.index', 'label' => 'Stații', 'match' => 'admin.locations.*'],
                        ['route' => 'admin.vehicle-types.index', 'label' => 'Tipuri vehicule & prețuri', 'match' => 'admin.vehicle-types.*'],
                        ['route' => 'admin.inspectors.index', 'label' => 'Inspectori', 'match' => 'admin.inspectors.*'],
                    ];
                @endphp

                @foreach($links as $link)
                    <a href="{{ route($link['route']) }}"
                       class="rounded px-3 py-2 {{ request()->routeIs($link['match']) ? 'bg-brand-50 text-brand-700 font-medium' : 'text-ink-soft hover:bg-paper-dim hover:text-ink' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <div class="flex-1">
            <header class="flex items-center justify-between border-b border-line bg-white px-6 py-3">
                <div class="text-sm text-ink-soft">{{ $title ?? '' }}</div>
                <div class="flex items-center gap-4 text-sm">
                    <span class="text-ink-soft">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="text-ink-soft hover:text-brick">Ieși din cont</button>
                    </form>
                </div>
            </header>

            <main class="p-6">
                @if(session('status'))
                    <div class="mb-5 rounded border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700">
                        {{ session('status') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

</body>
</html>

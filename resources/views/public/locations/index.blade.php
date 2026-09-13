<x-layout title="Stații ITP · ITPgrup">
    <div class="mx-auto max-w-6xl px-6 py-14">
        <h1 class="text-3xl">Stațiile noastre</h1>
        <p class="mt-2 max-w-xl text-ink-soft">Alege stația cea mai apropiată de tine pentru a vedea programul și prețurile.</p>

        <div class="mt-10 grid gap-5 md:grid-cols-2">
            @foreach($locations as $location)
                <a href="{{ route('locations.show', $location) }}"
                   @if($location->photoUrl())
                       class="group relative flex h-72 flex-col justify-end overflow-hidden rounded bg-cover bg-center p-6"
                       style="background-image: linear-gradient(0deg, rgba(4,33,26,0.82), rgba(4,33,26,0.1) 60%); background-image: linear-gradient(0deg, rgba(4,33,26,0.82), rgba(4,33,26,0.05) 55%), url('{{ $location->photoUrl() }}')"
                   @else
                       class="record p-6 hover:border-brand-500"
                   @endif
                >
                    <div class="font-display text-xl font-medium {{ $location->photoUrl() ? 'text-white' : 'text-ink' }}">{{ $location->name }}</div>
                    <p class="mt-1.5 text-sm {{ $location->photoUrl() ? 'text-white/80' : 'text-ink-soft' }}">{{ $location->address }}</p>

                    <div class="mt-5 space-y-1 border-t {{ $location->photoUrl() ? 'border-white/20' : 'border-line' }} pt-4 text-sm">
                        <div class="flex justify-between"><span class="{{ $location->photoUrl() ? 'text-white/70' : 'text-ink-soft' }}">Luni – Vineri</span><span class="{{ $location->photoUrl() ? 'text-white' : 'text-ink' }}">{{ $location->working_hours['mon_fri'] ?? '—' }}</span></div>
                        <div class="flex justify-between"><span class="{{ $location->photoUrl() ? 'text-white/70' : 'text-ink-soft' }}">Sâmbătă</span><span class="{{ $location->photoUrl() ? 'text-white' : 'text-ink' }}">{{ $location->working_hours['sat'] ?? '—' }}</span></div>
                        <div class="flex justify-between"><span class="{{ $location->photoUrl() ? 'text-white/70' : 'text-ink-soft' }}">Telefon</span><span class="{{ $location->photoUrl() ? 'text-white' : 'text-ink' }}">{{ $location->phone }}</span></div>
                    </div>

                    <div class="mt-5 text-sm font-medium {{ $location->photoUrl() ? 'text-amber' : 'text-brand-600' }}">Vezi prețuri și programează-te →</div>
                </a>
            @endforeach
        </div>
    </div>
</x-layout>

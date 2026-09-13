<x-layout>

    {{-- HERO --}}
    @php $heroPhoto = $locations->first(fn ($l) => $l->photoUrl())?->photoUrl(); @endphp
    <section class="relative bg-brand-900 bg-cover bg-center"
             @if($heroPhoto) style="background-image: linear-gradient(115deg, rgba(4,33,26,0.90) 20%, rgba(15,107,84,0.55) 60%, rgba(15,107,84,0.25) 100%), url('{{ $heroPhoto }}')" @endif>
        <div class="mx-auto max-w-6xl px-6 py-20 md:py-28">
            <div class="max-w-xl">
                <h1 class="text-4xl leading-tight text-white sm:text-5xl">
                    Inspecția tehnică,<br>fără cozi și fără bătăi de cap.
                </h1>
                <p class="mt-5 max-w-md text-brand-100">
                    Alege stația, alege ora, confirmă în 2 minute. ITPgrup operează {{ $locations->count() }} puncte de lucru
                    în București și Ilfov, pentru auto, moto și ATV.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('booking.create') }}" class="btn-amber">Programează-te acum</a>
                    <a href="{{ route('locations.index') }}" class="rounded border border-white/40 px-5 py-3 font-display font-medium text-white hover:bg-white/10">Vezi stațiile</a>
                </div>
            </div>

            <div class="mt-12 grid max-w-lg grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach([
                    [$locations->count(), 'stații active'],
                    ['24/7', 'programare online'],
                    ['~30 min', 'durată medie'],
                    ['instant', 'verificare RCA'],
                ] as [$value, $label])
                    <div class="rounded border border-white/20 bg-white/10 px-4 py-3">
                        <div class="font-display text-xl font-medium text-white">{{ $value }}</div>
                        <div class="text-xs text-brand-100">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SERVICII, fiecare cu propria culoare - aceeasi culoare se regaseste pe pagina serviciului respectiv --}}
    <section class="mx-auto max-w-6xl px-6 py-16">
        <h2 class="text-2xl">Tot ce ține de mașină, într-un loc</h2>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <a href="{{ route('booking.create') }}" class="rounded bg-brand-500 p-5 text-white hover:bg-brand-600">
                <div class="font-display font-medium">Programare ITP</div>
                <p class="mt-1.5 text-sm text-brand-100">Alege stația și ora online, fără telefoane.</p>
            </a>
            <a href="{{ route('rca.index') }}" class="rounded bg-amber p-5 text-ink hover:bg-amber-dark">
                <div class="font-display font-medium">Verificare RCA</div>
                <p class="mt-1.5 text-sm text-ink/70">Confirmă rapid dacă o poliță e valabilă.</p>
            </a>
            <a href="{{ route('pollution-tax.index') }}" class="rounded bg-brick p-5 text-white hover:bg-brick-800">
                <div class="font-display font-medium">Taxă de poluare</div>
                <p class="mt-1.5 text-sm text-white/80">Calculează costul înainte să înmatriculezi.</p>
            </a>
            <a href="{{ route('insurance.index') }}" class="rounded bg-brand-800 p-5 text-white hover:bg-brand-900">
                <div class="font-display font-medium">Asigurări auto</div>
                <p class="mt-1.5 text-sm text-brand-100">RCA și CASCO prin partenerii noștri.</p>
            </a>
        </div>
    </section>

    {{-- STATII, cu poze reale unde exista --}}
    <section class="border-t border-line bg-white">
        <div class="mx-auto max-w-6xl px-6 py-16">
            <div class="flex items-baseline justify-between">
                <h2 class="text-2xl">Stațiile noastre</h2>
                <a href="{{ route('locations.index') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700">Toate stațiile →</a>
            </div>

            <div class="mt-8 grid gap-5 md:grid-cols-3">
                @foreach($locations as $location)
                    <a href="{{ route('locations.show', $location) }}"
                       @if($location->photoUrl())
                           class="group relative flex h-64 flex-col justify-end overflow-hidden rounded bg-cover bg-center p-5"
                           style="background-image: linear-gradient(0deg, rgba(4,33,26,0.75), rgba(4,33,26,0.05)), url('{{ $location->photoUrl() }}')"
                       @else
                           class="record flex h-64 flex-col justify-end p-5 hover:border-brand-500"
                       @endif
                    >
                        <div class="font-display text-lg font-medium {{ $location->photoUrl() ? 'text-white' : 'text-ink' }}">{{ $location->name }}</div>
                        <div class="text-sm {{ $location->photoUrl() ? 'text-white/80' : 'text-ink-soft' }}">{{ $location->working_hours['mon_fri'] ?? '' }} · L-V</div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA final --}}
    <section class="bg-brand-50">
        <div class="mx-auto max-w-6xl px-6 py-16 text-center">
            <h2 class="text-2xl">ITP-ul expiră curând?</h2>
            <p class="mx-auto mt-2 max-w-md text-ink-soft">Programează-te acum, ca să nu circuli fără inspecție valabilă.</p>
            <a href="{{ route('booking.create') }}" class="btn-amber mt-6 inline-flex">Programează-te acum</a>
        </div>
    </section>

</x-layout>

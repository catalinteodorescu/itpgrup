<x-layout title="Asigurări auto · ITPgrup">
    <section class="bg-brand-800">
        <div class="mx-auto max-w-3xl px-6 py-12">
            <h1 class="text-3xl text-white">Asigurări auto</h1>
            <p class="mt-3 max-w-xl text-brand-100">
                Emitem polițe RCA direct la stație, în paralel cu inspecția tehnică — nu mai ai nevoie de o oprire în plus.
                Lucrăm cu următorii asigurători:
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-3xl px-6 py-14">
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
            @foreach($insurers as $insurer)
                <div class="record px-4 py-3 text-center font-display font-medium text-ink-soft">{{ $insurer->name }}</div>
            @endforeach
        </div>

        <div class="mt-10 record p-6 text-center">
            <h2 class="font-display text-lg font-medium">Vrei poliță RCA la următoarea vizită?</h2>
            <p class="mt-1.5 text-sm text-ink-soft">Programează-te la ITP și menționează la stație că vrei și RCA.</p>
            <a href="{{ route('booking.create') }}" class="btn-primary mt-4 inline-flex">Programează-te</a>
        </div>
    </div>
</x-layout>

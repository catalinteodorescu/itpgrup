<x-layout title="Acte necesare ITP · ITPgrup">
    <div class="mx-auto max-w-2xl px-6 py-14">
        <h1 class="text-3xl">Acte necesare ITP</h1>
        <p class="mt-3 text-ink-soft">Ca inspecția să se poată efectua, ai nevoie de următoarele, la prezentarea mașinii:</p>

        <div class="record mt-8">
            @foreach([
                'Certificatul de înmatriculare (sau dovada înlocuitoare / autorizația provizorie de circulație)',
                'Cartea de identitate a vehiculului (CIV) — original, sau copie doar în cazul leasingului',
                'Polița RCA (Asigurarea Obligatorie de Răspundere Civilă) valabilă',
                'Actul de identitate al persoanei care prezintă mașina la inspecție',
            ] as $doc)
                <div class="record-row">
                    <span class="text-ink">{{ $doc }}</span>
                </div>
            @endforeach
        </div>

        <div class="record mt-6 p-5">
            <h2 class="font-display text-lg font-medium">Înainte să vii</h2>
            <p class="mt-1.5 text-sm text-ink-soft">
                Mașina trebuie să fie curată (mai ales caroseria și șasiul) și cu anvelopele umflate la presiunea
                nominală — altfel inspecția poate fi respinsă direct la verificarea vizuală.
            </p>
        </div>

        <p class="mt-6 text-sm text-ink-soft">
            Procedura completă, cu toate cerințele tehnice pe categorii de vehicule, e stabilită prin reglementările
            RAR (Registrul Auto Român) — dacă vrei textul integral,
            <a href="https://www.rarom.ro" target="_blank" rel="nofollow noopener" class="text-brand-600 underline">consultă site-ul oficial RAR</a>.
        </p>

        <a href="{{ route('booking.create') }}" class="btn-primary mt-8 inline-flex">Programează-te acum</a>
    </div>
</x-layout>

<x-layout title="Calculează taxa auto · ITPgrup">
    <section class="bg-brick">
        <div class="mx-auto max-w-2xl px-6 py-12">
            <h1 class="text-3xl text-white">Calculează taxa auto</h1>
            <p class="mt-3 text-white/80">
                Suma datorată depinde de anul fabricației, norma de poluare și capacitatea cilindrică a vehiculului,
                iar formula de calcul s-a schimbat de mai multe ori în timp. Ca să primești mereu suma corectă,
                recomandăm calculatorul oficial ANAF, actualizat legal:
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-2xl px-6 py-14">
        <div class="space-y-2">
            <a href="https://static.anaf.ro/static/10/Anaf/AsistentaContribuabili_r/calculator_taxe/taxa_timbru_2016.html"
               target="_blank" rel="nofollow noopener" class="record flex items-center justify-between p-4 hover:border-brand-500">
                <span class="font-display font-medium">Calculator taxă auto — ANAF</span>
                <span class="text-ink-soft">↗</span>
            </a>
        </div>

        <div class="mt-10 record p-6">
            <h2 class="font-display text-lg font-medium">Ai nevoie și de ITP?</h2>
            <p class="mt-1.5 text-sm text-ink-soft">Dacă înmatriculezi o mașină second-hand, ai nevoie și de o inspecție tehnică validă.</p>
            <a href="{{ route('booking.create') }}" class="btn-primary mt-4 inline-flex">Programează-te la ITP</a>
        </div>
    </div>
</x-layout>

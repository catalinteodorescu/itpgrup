<x-layout title="Verificare ITP · ITPgrup">
    <div class="mx-auto max-w-2xl px-6 py-14">
        <h1 class="text-3xl">Verificare ITP</h1>
        <p class="mt-3 text-ink-soft">
            Prin Registrul Auto Român poți verifica direct dacă inspecția tehnică periodică a mașinii tale
            e încă valabilă.
        </p>

        <div class="mt-8 space-y-2">
            <a href="http://prog.rarom.ro/rarpol/rarpol.asp" target="_blank" rel="nofollow noopener"
               class="record flex items-center justify-between p-4 hover:border-brand-500">
                <span class="font-display font-medium">Verificare ITP România (RAR)</span>
                <span class="text-ink-soft">↗</span>
            </a>
            <a href="https://rta.government.bg/images/Image/check-inspection/index.html" target="_blank" rel="nofollow noopener"
               class="record flex items-center justify-between p-4 hover:border-brand-500">
                <span class="font-display font-medium">Verificare ITP Bulgaria</span>
                <span class="text-ink-soft">↗</span>
            </a>
        </div>

        <div class="mt-10 record p-6 text-center">
            <h2 class="font-display text-lg font-medium">ITP-ul urmează să expire?</h2>
            <p class="mt-1.5 text-sm text-ink-soft">Programează-te din timp, ca să nu circuli fără inspecție valabilă.</p>
            <a href="{{ route('booking.create') }}" class="btn-primary mt-4 inline-flex">Programează-te</a>
        </div>
    </div>
</x-layout>

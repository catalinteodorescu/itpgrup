<x-layout title="Parteneri · ITPgrup">
    <div class="mx-auto max-w-3xl px-6 py-14">
        <h1 class="text-3xl">Parteneri</h1>
        <p class="mt-3 max-w-xl text-ink-soft">Colaborăm cu asigurători și furnizori de servicii auto pentru a-ți oferi totul într-un singur loc.</p>

        <div class="mt-8">
            <a href="{{ route('insurance.index') }}" class="record flex items-center justify-between p-5 hover:border-brand-500">
                <span>
                    <span class="block font-display font-medium">Asigurători partener</span>
                    <span class="block text-sm text-ink-soft">Vezi lista completă și emite o poliță RCA</span>
                </span>
                <span class="text-ink-soft">→</span>
            </a>
        </div>
    </div>
</x-layout>

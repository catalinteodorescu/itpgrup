<x-layout title="Verificare RCA · ITPgrup">
    <section class="bg-amber">
        <div class="mx-auto max-w-xl px-6 py-12">
            <h1 class="text-3xl text-ink">Verificare RCA</h1>
            <p class="mt-3 text-ink/70">
                Caută în polițele emise prin ITPgrup pentru un vehicul. Pentru verificarea oficială, validă pentru orice
                asigurător din România, folosește
                <a href="https://www.csa-isc.ro" target="_blank" rel="nofollow noopener" class="text-ink underline">registrul CSA</a>.
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-xl px-6 py-14">
        <form method="POST" action="{{ route('rca.check') }}" class="flex gap-3">
            @csrf
            <div class="flex-1">
                <input type="text" name="plate_number" placeholder="ex: B123ABC" value="{{ $plate ?? '' }}" class="field-input uppercase" required>
                @error('plate_number')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-primary shrink-0">Verifică</button>
        </form>

        @if($searched)
            <div class="mt-8 record">
                @if($policy)
                    <div class="record-row">
                        <span class="record-label">Vehicul</span>
                        <span class="record-value">{{ $plate }}</span>
                    </div>
                    <div class="record-row">
                        <span class="record-label">Asigurător</span>
                        <span class="record-value">{{ $policy->insurer?->name ?? '—' }}</span>
                    </div>
                    <div class="record-row">
                        <span class="record-label">Valabilă până la</span>
                        <span class="record-value">{{ $policy->ends_on->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="record-row">
                        <span class="record-label">Status</span>
                        @if($policy->is_active && $policy->ends_on->isFuture())
                            <span class="badge-confirmed">Validă</span>
                        @else
                            <span class="badge-cancelled">Expirată</span>
                        @endif
                    </div>
                @else
                    <div class="p-5 text-center text-sm text-ink-soft">
                        Nu am găsit nicio poliță emisă prin ITPgrup pentru <strong class="text-ink">{{ $plate }}</strong>.
                        Încearcă registrul oficial CSA de mai sus.
                    </div>
                @endif
            </div>
        @endif
    </div>
</x-layout>

<x-layout :title="$location->name.' · ITPgrup'">

    <section class="relative bg-brand-900 bg-cover bg-center"
             @if($location->photoUrl()) style="background-image: linear-gradient(0deg, rgba(4,33,26,0.85), rgba(4,33,26,0.35)), url('{{ $location->photoUrl() }}')" @endif>
        <div class="mx-auto max-w-4xl px-6 py-14">
            <a href="{{ route('locations.index') }}" class="text-sm text-brand-100 hover:text-white">← Toate stațiile</a>
            <div class="mt-3 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-3xl text-white">{{ $location->name }}</h1>
                    <p class="mt-1 text-brand-100">{{ $location->address }}</p>
                </div>
                <a href="{{ route('booking.create') }}" class="btn-amber shrink-0">Programează-te aici</a>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-4xl px-6 py-14">
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="record">
                <div class="record-row"><span class="record-label">Luni – Vineri</span><span class="record-value">{{ $location->working_hours['mon_fri'] ?? '—' }}</span></div>
                <div class="record-row"><span class="record-label">Sâmbătă</span><span class="record-value">{{ $location->working_hours['sat'] ?? '—' }}</span></div>
                <div class="record-row"><span class="record-label">Duminică</span><span class="record-value">{{ $location->working_hours['sun'] ?? '—' }}</span></div>
            </div>
            <div class="record">
                <div class="record-row"><span class="record-label">Telefon</span><span class="record-value">{{ $location->phone }}</span></div>
                <div class="record-row"><span class="record-label">Adresă</span><span class="record-value text-right">{{ $location->address }}</span></div>
            </div>
        </div>

        <h2 class="mt-12 text-2xl">Prețuri</h2>
        <div class="mt-5 space-y-6">
            @foreach($groupedTypes as $categoryName => $types)
                <div class="record">
                    <div class="border-b border-line bg-paper px-4 py-2.5 text-sm font-medium text-ink-soft">{{ $categoryName }}</div>
                    @foreach($types as $type)
                        <div class="record-row">
                            <span class="record-label">{{ $type->name }}</span>
                            <span class="record-value">{{ number_format($type->pivot->price, 0) }} lei</span>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</x-layout>

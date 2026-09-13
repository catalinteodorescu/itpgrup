<x-admin-layout title="Tablou de bord">

    <div class="grid gap-4 sm:grid-cols-3 lg:grid-cols-5">
        @foreach([
            ['label' => 'Programări azi', 'value' => $stats['today']],
            ['label' => 'Programări săptămâna asta', 'value' => $stats['this_week']],
            ['label' => 'În așteptare', 'value' => $stats['pending']],
            ['label' => 'Clienți', 'value' => $stats['customers']],
            ['label' => 'Vehicule', 'value' => $stats['vehicles']],
        ] as $card)
            <div class="record p-4">
                <div class="text-xs text-ink-soft">{{ $card['label'] }}</div>
                <div class="mt-1 font-display text-2xl font-medium text-ink">{{ $card['value'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <div>
            <h2 class="mb-3 text-lg font-display font-medium">Următoarele programări</h2>
            <div class="record">
                @forelse($upcoming as $appointment)
                    <div class="record-row">
                        <span>
                            <span class="block text-sm font-medium text-ink">{{ $appointment->customer->name }}</span>
                            <span class="block text-xs text-ink-soft">{{ $appointment->vehicle?->plate_number }} · {{ $appointment->location->name }}</span>
                        </span>
                        <span class="text-right text-sm text-ink-soft">{{ $appointment->scheduled_at->format('d M, H:i') }}</span>
                    </div>
                @empty
                    <div class="p-5 text-center text-sm text-ink-soft">Nicio programare viitoare.</div>
                @endforelse
            </div>
        </div>

        <div>
            <h2 class="mb-3 text-lg font-display font-medium">Inspecții ce expiră curând</h2>
            <div class="record">
                @forelse($expiringInspections as $inspection)
                    <div class="record-row">
                        <span>
                            <span class="block text-sm font-medium text-ink">{{ $inspection->vehicle->plate_number }}</span>
                            <span class="block text-xs text-ink-soft">{{ $inspection->customer?->name }}</span>
                        </span>
                        <span class="text-right text-sm text-brick">{{ $inspection->valid_until->format('d M Y') }}</span>
                    </div>
                @empty
                    <div class="p-5 text-center text-sm text-ink-soft">Nimic în următoarele 14 zile.</div>
                @endforelse
            </div>
        </div>
    </div>

</x-admin-layout>

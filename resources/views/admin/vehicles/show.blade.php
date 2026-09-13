<x-admin-layout :title="$vehicle->plate_number">

    <a href="{{ route('admin.vehicles.index') }}" class="text-sm text-ink-soft hover:text-brand-600">← Vehicule</a>

    <div class="mt-3 flex items-start justify-between">
        <h1 class="text-2xl font-display font-medium">{{ $vehicle->plate_number }}</h1>
        <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="btn-outline">Editează</a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="record">
            <div class="record-row"><span class="record-label">Proprietar</span><span class="record-value">{{ $vehicle->customer?->name ?? '—' }}</span></div>
            <div class="record-row"><span class="record-label">Marcă / model</span><span class="record-value">{{ $vehicle->manufacturer }} {{ $vehicle->model }}</span></div>
            <div class="record-row"><span class="record-label">VIN</span><span class="record-value">{{ $vehicle->vin ?? '—' }}</span></div>
            <div class="record-row"><span class="record-label">Serie CIV</span><span class="record-value">{{ $vehicle->civ_series ?? '—' }}</span></div>
            <div class="record-row"><span class="record-label">Combustibil</span><span class="record-value">{{ $vehicle->fuel_type ?? '—' }}</span></div>
            <div class="record-row"><span class="record-label">Capacitate (cmc)</span><span class="record-value">{{ $vehicle->engine_capacity ?? '—' }}</span></div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div>
                <h2 class="mb-2 text-sm font-medium text-ink-soft">Inspecții ITP</h2>
                <div class="record">
                    @forelse($vehicle->inspections as $inspection)
                        <div class="record-row">
                            <span class="record-label">{{ $inspection->inspected_at?->format('d M Y') }}</span>
                            <span class="record-value">valabilă până la {{ $inspection->valid_until?->format('d M Y') }}</span>
                        </div>
                    @empty
                        <div class="p-4 text-center text-sm text-ink-soft">Nicio inspecție înregistrată.</div>
                    @endforelse
                </div>
            </div>

            <div>
                <h2 class="mb-2 text-sm font-medium text-ink-soft">Polițe RCA</h2>
                <div class="record">
                    @forelse($vehicle->insurancePolicies as $policy)
                        <div class="record-row">
                            <span class="record-label">{{ $policy->insurer?->name }}</span>
                            <span class="record-value">până la {{ $policy->ends_on->format('d M Y') }}</span>
                        </div>
                    @empty
                        <div class="p-4 text-center text-sm text-ink-soft">Nicio poliță.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</x-admin-layout>

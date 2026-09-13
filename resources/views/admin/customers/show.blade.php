<x-admin-layout :title="$customer->name">

    <a href="{{ route('admin.customers.index') }}" class="text-sm text-ink-soft hover:text-brand-600">← Clienți</a>

    <div class="mt-3 flex items-start justify-between">
        <h1 class="text-2xl font-display font-medium">{{ $customer->name }}</h1>
        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn-outline">Editează</a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="record">
            <div class="record-row"><span class="record-label">Telefon</span><span class="record-value">{{ $customer->phone }}</span></div>
            <div class="record-row"><span class="record-label">Telefon secundar</span><span class="record-value">{{ $customer->phone_secondary ?? '—' }}</span></div>
            <div class="record-row"><span class="record-label">Email</span><span class="record-value">{{ $customer->email ?? '—' }}</span></div>
        </div>

        <div class="lg:col-span-2">
            <h2 class="mb-2 text-sm font-medium text-ink-soft">Vehicule ({{ $customer->vehicles->count() }})</h2>
            <div class="record">
                @forelse($customer->vehicles as $vehicle)
                    <div class="record-row">
                        <span class="record-label">{{ $vehicle->plate_number }}</span>
                        <span class="record-value">{{ $vehicle->manufacturer }} {{ $vehicle->model }}</span>
                    </div>
                @empty
                    <div class="p-4 text-center text-sm text-ink-soft">Niciun vehicul înregistrat.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div>
            <h2 class="mb-2 text-sm font-medium text-ink-soft">Programări</h2>
            <div class="record">
                @forelse($customer->appointments as $appointment)
                    <div class="record-row">
                        <span class="record-label">{{ $appointment->scheduled_at->format('d M Y, H:i') }}</span>
                        <span class="record-value">{{ $appointment->location->name }}</span>
                    </div>
                @empty
                    <div class="p-4 text-center text-sm text-ink-soft">Nicio programare.</div>
                @endforelse
            </div>
        </div>

        <div>
            <h2 class="mb-2 text-sm font-medium text-ink-soft">Polițe RCA</h2>
            <div class="record">
                @forelse($customer->insurancePolicies as $policy)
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

</x-admin-layout>

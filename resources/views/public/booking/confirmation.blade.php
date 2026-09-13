<x-layout title="Programare confirmată · ITPgrup">
    <div class="mx-auto max-w-xl px-6 py-16">
        <div class="text-center">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-600 text-xl font-display">✓</span>
            <h1 class="mt-4 text-3xl">Programare înregistrată</h1>
            <p class="mt-2 text-ink-soft">Îți așteptăm confirmarea telefonică din partea stației. Iată detaliile:</p>
        </div>

        <div class="record mt-8">
            <div class="record-row">
                <span class="record-label">Cod programare</span>
                <span class="record-value">#{{ str_pad($appointment->id, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="record-row">
                <span class="record-label">Stație</span>
                <span class="record-value">{{ $appointment->location->name }}</span>
            </div>
            <div class="record-row">
                <span class="record-label">Data și ora</span>
                <span class="record-value">{{ $appointment->scheduled_at->translatedFormat('d F Y, H:i') }}</span>
            </div>
            <div class="record-row">
                <span class="record-label">Vehicul</span>
                <span class="record-value">{{ $appointment->vehicle?->plate_number }}</span>
            </div>
            <div class="record-row">
                <span class="record-label">Tip inspecție</span>
                <span class="record-value">{{ $appointment->vehicleType?->name }}</span>
            </div>
            <div class="record-row">
                <span class="record-label">Status</span>
                <span class="badge-pending">{{ \App\Models\Appointment::statusLabel($appointment->status) }}</span>
            </div>
        </div>

        <div class="mt-8 flex justify-center gap-3">
            <a href="{{ route('home') }}" class="btn-outline">Înapoi acasă</a>
            <a href="{{ route('locations.show', $appointment->location) }}" class="btn-primary">Vezi detalii stație</a>
        </div>
    </div>
</x-layout>

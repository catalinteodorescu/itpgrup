<x-admin-layout title="Editează programare">

    <a href="{{ route('admin.appointments.index') }}" class="text-sm text-ink-soft hover:text-brand-600">← Programări</a>

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <div class="record lg:col-span-1">
            <div class="record-row"><span class="record-label">Client</span><span class="record-value">{{ $appointment->customer->name }}</span></div>
            <div class="record-row"><span class="record-label">Telefon</span><span class="record-value">{{ $appointment->customer->phone }}</span></div>
            <div class="record-row"><span class="record-label">Vehicul</span><span class="record-value">{{ $appointment->vehicle?->plate_number }}</span></div>
            <div class="record-row"><span class="record-label">Stație</span><span class="record-value">{{ $appointment->location->name }}</span></div>
            <div class="record-row"><span class="record-label">Tip inspecție</span><span class="record-value">{{ $appointment->vehicleType?->name ?? '—' }}</span></div>
        </div>

        <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}" class="record lg:col-span-2 space-y-5 p-6">
            @csrf
            @method('PUT')

            <x-field label="Data și ora" name="scheduled_at" type="datetime-local" :value="$appointment->scheduled_at->format('Y-m-d\TH:i')" required />

            <x-select label="Status" name="status" :value="$appointment->status" :options="[
                'pending' => 'În așteptare',
                'confirmed' => 'Confirmată',
                'completed' => 'Finalizată',
                'cancelled' => 'Anulată',
            ]" required />

            <x-textarea label="Notă internă" name="note" :value="$appointment->note" />

            <div class="flex gap-3 border-t border-line pt-5">
                <button type="submit" class="btn-primary">Salvează modificările</button>
                <button type="submit" form="delete-appointment" class="btn-outline text-brick hover:border-brick"
                    onclick="return confirm('Ștergi această programare?')">Șterge</button>
            </div>
        </form>
    </div>

    <form id="delete-appointment" method="POST" action="{{ route('admin.appointments.destroy', $appointment) }}" class="hidden">
        @csrf @method('DELETE')
    </form>

</x-admin-layout>

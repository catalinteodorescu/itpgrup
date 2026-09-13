<x-admin-layout title="Programări">

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-display font-medium">Programări</h1>

        <form method="GET" class="flex gap-3">
            <select name="location_id" class="field-input" onchange="this.form.submit()">
                <option value="">Toate stațiile</option>
                @foreach($locations as $location)
                    <option value="{{ $location->id }}" @selected(request('location_id') == $location->id)>{{ $location->name }}</option>
                @endforeach
            </select>
            <select name="status" class="field-input" onchange="this.form.submit()">
                <option value="">Toate statusurile</option>
                @foreach(['pending' => 'În așteptare', 'confirmed' => 'Confirmată', 'completed' => 'Finalizată', 'cancelled' => 'Anulată'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="record overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-paper text-left text-xs text-ink-soft">
                    <th class="px-4 py-3 font-medium">Data & ora</th>
                    <th class="px-4 py-3 font-medium">Client</th>
                    <th class="px-4 py-3 font-medium">Vehicul</th>
                    <th class="px-4 py-3 font-medium">Stație</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $appointment)
                    <tr class="border-b border-line last:border-b-0">
                        <td class="px-4 py-3 text-ink">{{ $appointment->scheduled_at->format('d M Y, H:i') }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $appointment->customer->name }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $appointment->vehicle?->plate_number }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $appointment->location->name }}</td>
                        <td class="px-4 py-3">
                            <span class="badge-{{ $appointment->status }}">{{ \App\Models\Appointment::statusLabel($appointment->status) }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.appointments.edit', $appointment) }}" class="text-brand-600 hover:underline">Editează</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-ink-soft">Nicio programare găsită.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $appointments->links() }}</div>

</x-admin-layout>

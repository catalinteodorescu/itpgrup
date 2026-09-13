<x-admin-layout title="Vehicule">

    <div class="mb-5 flex items-center justify-between gap-4">
        <h1 class="text-xl font-display font-medium">Vehicule</h1>
        <form method="GET" class="w-64">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Caută nr. înmatriculare…" class="field-input uppercase">
        </form>
    </div>

    <div class="record overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-paper text-left text-xs text-ink-soft">
                    <th class="px-4 py-3 font-medium">Nr. înmatriculare</th>
                    <th class="px-4 py-3 font-medium">Marcă / model</th>
                    <th class="px-4 py-3 font-medium">Proprietar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $vehicle)
                    <tr class="cursor-pointer border-b border-line last:border-b-0 hover:bg-paper" onclick="window.location='{{ route('admin.vehicles.show', $vehicle) }}'">
                        <td class="px-4 py-3 font-medium text-ink">{{ $vehicle->plate_number }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $vehicle->manufacturer }} {{ $vehicle->model }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $vehicle->customer?->name ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-8 text-center text-ink-soft">Niciun vehicul găsit.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $vehicles->links() }}</div>

</x-admin-layout>

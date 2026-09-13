<x-admin-layout title="Inspecții ITP">

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-display font-medium">Inspecții ITP</h1>
        <div class="flex gap-3">
            <form method="GET">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Caută nr. înmatriculare…" class="field-input uppercase">
            </form>
            <a href="{{ route('admin.inspections.create') }}" class="btn-primary">+ Adaugă inspecție</a>
        </div>
    </div>

    <div class="record overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-paper text-left text-xs text-ink-soft">
                    <th class="px-4 py-3 font-medium">Vehicul</th>
                    <th class="px-4 py-3 font-medium">Data inspecției</th>
                    <th class="px-4 py-3 font-medium">Valabilă până la</th>
                    <th class="px-4 py-3 font-medium">Stație</th>
                    <th class="px-4 py-3 font-medium">Plătit</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($inspections as $inspection)
                    <tr class="border-b border-line last:border-b-0">
                        <td class="px-4 py-3 font-medium text-ink">{{ $inspection->vehicle->plate_number }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $inspection->inspected_at?->format('d M Y') }}</td>
                        <td class="px-4 py-3 {{ $inspection->isExpired() ? 'text-brick' : 'text-ink-soft' }}">{{ $inspection->valid_until?->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $inspection->location?->name }}</td>
                        <td class="px-4 py-3">
                            <span class="{{ $inspection->is_paid ? 'badge-confirmed' : 'badge-pending' }}">{{ $inspection->is_paid ? 'Da' : 'Nu' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.inspections.edit', $inspection) }}" class="text-brand-600 hover:underline">Editează</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-ink-soft">Nicio inspecție găsită.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $inspections->links() }}</div>

</x-admin-layout>

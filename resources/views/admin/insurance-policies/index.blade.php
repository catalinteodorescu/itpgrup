<x-admin-layout title="Polițe RCA">

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-display font-medium">Polițe RCA</h1>
        <div class="flex gap-3">
            <form method="GET">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Caută nr. înmatriculare…" class="field-input uppercase">
            </form>
            <a href="{{ route('admin.insurance-policies.create') }}" class="btn-primary">+ Adaugă poliță</a>
        </div>
    </div>

    <div class="record overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-paper text-left text-xs text-ink-soft">
                    <th class="px-4 py-3 font-medium">Vehicul</th>
                    <th class="px-4 py-3 font-medium">Asigurător</th>
                    <th class="px-4 py-3 font-medium">Valabilă</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($policies as $policy)
                    <tr class="border-b border-line last:border-b-0">
                        <td class="px-4 py-3 font-medium text-ink">{{ $policy->vehicle->plate_number }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $policy->insurer?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $policy->starts_on->format('d M Y') }} – {{ $policy->ends_on->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            @if($policy->is_active && $policy->ends_on->isFuture())
                                <span class="badge-confirmed">Validă</span>
                            @else
                                <span class="badge-cancelled">Expirată</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.insurance-policies.edit', $policy) }}" class="text-brand-600 hover:underline">Editează</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-ink-soft">Nicio poliță găsită.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $policies->links() }}</div>

</x-admin-layout>

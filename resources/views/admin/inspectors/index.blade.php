<x-admin-layout title="Inspectori">

    <div class="mb-5 flex items-center justify-between">
        <h1 class="text-xl font-display font-medium">Inspectori</h1>
        <a href="{{ route('admin.inspectors.create') }}" class="btn-primary">+ Adaugă inspector</a>
    </div>

    <div class="record overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-paper text-left text-xs text-ink-soft">
                    <th class="px-4 py-3 font-medium">Nume</th>
                    <th class="px-4 py-3 font-medium">Stație</th>
                    <th class="px-4 py-3 font-medium">Telefon</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($inspectors as $inspector)
                    <tr class="border-b border-line last:border-b-0">
                        <td class="px-4 py-3 font-medium text-ink">{{ $inspector->name }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $inspector->location?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $inspector->phone }}</td>
                        <td class="px-4 py-3">
                            <span class="{{ $inspector->is_active ? 'badge-confirmed' : 'badge-cancelled' }}">{{ $inspector->is_active ? 'Activ' : 'Inactiv' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.inspectors.edit', $inspector) }}" class="text-brand-600 hover:underline">Editează</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-admin-layout>

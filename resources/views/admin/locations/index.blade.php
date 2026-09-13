<x-admin-layout title="Stații">

    <div class="mb-5 flex items-center justify-between">
        <h1 class="text-xl font-display font-medium">Stații</h1>
        <a href="{{ route('admin.locations.create') }}" class="btn-primary">+ Adaugă stație</a>
    </div>

    <div class="record overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-paper text-left text-xs text-ink-soft">
                    <th class="px-4 py-3 font-medium">Nume</th>
                    <th class="px-4 py-3 font-medium">Telefon</th>
                    <th class="px-4 py-3 font-medium">Programări/oră</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($locations as $location)
                    <tr class="border-b border-line last:border-b-0">
                        <td class="px-4 py-3 font-medium text-ink">{{ $location->name }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $location->phone }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $location->appointments_per_hour }}</td>
                        <td class="px-4 py-3">
                            <span class="{{ $location->is_active ? 'badge-confirmed' : 'badge-cancelled' }}">
                                {{ $location->is_active ? 'Activă' : 'Inactivă' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.locations.edit', $location) }}" class="text-brand-600 hover:underline">Editează</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-admin-layout>

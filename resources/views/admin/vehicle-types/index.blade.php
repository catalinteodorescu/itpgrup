<x-admin-layout title="Tipuri vehicule & prețuri">

    <div class="mb-5 flex items-center justify-between">
        <h1 class="text-xl font-display font-medium">Tipuri vehicule & prețuri</h1>
        <a href="{{ route('admin.vehicle-types.create') }}" class="btn-primary">+ Adaugă tip</a>
    </div>

    <div class="record overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-paper text-left text-xs text-ink-soft">
                    <th class="px-4 py-3 font-medium">Denumire</th>
                    <th class="px-4 py-3 font-medium">Categorie</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($vehicleTypes as $type)
                    <tr class="border-b border-line last:border-b-0">
                        <td class="px-4 py-3 font-medium text-ink">{{ $type->name }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $type->category?->name }}</td>
                        <td class="px-4 py-3">
                            <span class="{{ $type->is_active ? 'badge-confirmed' : 'badge-cancelled' }}">{{ $type->is_active ? 'Activ' : 'Inactiv' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.vehicle-types.edit', $type) }}" class="text-brand-600 hover:underline">Editează</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-admin-layout>

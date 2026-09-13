<x-admin-layout title="Clienți">

    <div class="mb-5 flex items-center justify-between gap-4">
        <h1 class="text-xl font-display font-medium">Clienți</h1>
        <form method="GET" class="w-64">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Caută nume, telefon, email…" class="field-input">
        </form>
    </div>

    <div class="record overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-paper text-left text-xs text-ink-soft">
                    <th class="px-4 py-3 font-medium">Nume</th>
                    <th class="px-4 py-3 font-medium">Telefon</th>
                    <th class="px-4 py-3 font-medium">Email</th>
                    <th class="px-4 py-3 font-medium">Vehicule</th>
                    <th class="px-4 py-3 font-medium">Programări</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr class="cursor-pointer border-b border-line last:border-b-0 hover:bg-paper" onclick="window.location='{{ route('admin.customers.show', $customer) }}'">
                        <td class="px-4 py-3 font-medium text-ink">{{ $customer->name }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $customer->phone }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $customer->email }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $customer->vehicles_count }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $customer->appointments_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-ink-soft">Niciun client găsit.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $customers->links() }}</div>

</x-admin-layout>

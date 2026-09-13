<x-admin-layout title="Asigurători">

    <div class="mb-5 flex items-center justify-between">
        <h1 class="text-xl font-display font-medium">Asigurători</h1>
        <a href="{{ route('admin.insurers.create') }}" class="btn-primary">+ Adaugă asigurător</a>
    </div>

    <div class="record overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-paper text-left text-xs text-ink-soft">
                    <th class="px-4 py-3 font-medium">Nume</th>
                    <th class="px-4 py-3 font-medium">Polițe emise</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($insurers as $insurer)
                    <tr class="border-b border-line last:border-b-0">
                        <td class="px-4 py-3 font-medium text-ink">{{ $insurer->name }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $insurer->insurance_policies_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.insurers.edit', $insurer) }}" class="text-brand-600 hover:underline">Editează</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-admin-layout>

@php $editing = $insurer->exists; @endphp

<x-admin-layout :title="$editing ? 'Editează asigurător' : 'Asigurător nou'">

    <a href="{{ route('admin.insurers.index') }}" class="text-sm text-ink-soft hover:text-brand-600">← Asigurători</a>

    <form method="POST" action="{{ $editing ? route('admin.insurers.update', $insurer) : route('admin.insurers.store') }}" class="record mt-4 max-w-lg space-y-5 p-6">
        @csrf
        @if($editing) @method('PUT') @endif

        <x-field label="Nume asigurător" name="name" :value="$insurer->name" required />

        <div class="flex gap-3 border-t border-line pt-5">
            <button type="submit" class="btn-primary">{{ $editing ? 'Salvează modificările' : 'Adaugă asigurătorul' }}</button>
            @if($editing)
                <button type="submit" form="delete-insurer" class="btn-outline text-brick hover:border-brick"
                    onclick="return confirm('Ștergi acest asigurător?')">Șterge</button>
            @endif
        </div>
    </form>

    @if($editing)
        <form id="delete-insurer" method="POST" action="{{ route('admin.insurers.destroy', $insurer) }}" class="hidden">
            @csrf @method('DELETE')
        </form>
    @endif

</x-admin-layout>

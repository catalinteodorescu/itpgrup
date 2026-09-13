@php $editing = $inspector->exists; @endphp

<x-admin-layout :title="$editing ? 'Editează inspector' : 'Inspector nou'">

    <a href="{{ route('admin.inspectors.index') }}" class="text-sm text-ink-soft hover:text-brand-600">← Inspectori</a>

    <form method="POST" action="{{ $editing ? route('admin.inspectors.update', $inspector) : route('admin.inspectors.store') }}" class="record mt-4 max-w-xl space-y-5 p-6">
        @csrf
        @if($editing) @method('PUT') @endif

        <x-field label="Nume" name="name" :value="$inspector->name" required />
        <x-field label="Telefon" name="phone" :value="$inspector->phone" />
        <x-select label="Stație" name="location_id" :value="$inspector->location_id" :options="$locations->pluck('name', 'id')" placeholder="Fără stație fixă" />

        <label class="flex items-center gap-2 text-sm text-ink-soft">
            <input type="checkbox" name="is_active" value="1" @checked($inspector->is_active ?? true) class="rounded border-line">
            Inspector activ
        </label>

        <div class="flex gap-3 border-t border-line pt-5">
            <button type="submit" class="btn-primary">{{ $editing ? 'Salvează modificările' : 'Adaugă inspectorul' }}</button>
            @if($editing)
                <button type="submit" form="delete-inspector" class="btn-outline text-brick hover:border-brick"
                    onclick="return confirm('Ștergi acest inspector?')">Șterge</button>
            @endif
        </div>
    </form>

    @if($editing)
        <form id="delete-inspector" method="POST" action="{{ route('admin.inspectors.destroy', $inspector) }}" class="hidden">
            @csrf @method('DELETE')
        </form>
    @endif

</x-admin-layout>

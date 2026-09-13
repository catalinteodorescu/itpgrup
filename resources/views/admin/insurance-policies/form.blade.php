@php $editing = $policy->exists; @endphp

<x-admin-layout :title="$editing ? 'Editează poliță' : 'Poliță nouă'">

    <a href="{{ route('admin.insurance-policies.index') }}" class="text-sm text-ink-soft hover:text-brand-600">← Polițe RCA</a>

    <form method="POST" action="{{ $editing ? route('admin.insurance-policies.update', $policy) : route('admin.insurance-policies.store') }}" class="record mt-4 max-w-2xl space-y-5 p-6">
        @csrf
        @if($editing) @method('PUT') @endif

        <x-select label="Vehicul" name="vehicle_id" :value="$policy->vehicle_id" :options="$vehicles->pluck('plate_number', 'id')" placeholder="Alege vehiculul" required />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-select label="Asigurător" name="insurer_id" :value="$policy->insurer_id" :options="$insurers->pluck('name', 'id')" placeholder="—" />
            <x-select label="Emisă la stația" name="location_id" :value="$policy->location_id" :options="$locations->pluck('name', 'id')" placeholder="—" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-field label="Valabilă de la" name="starts_on" type="date" :value="optional($policy->starts_on)->format('Y-m-d')" required />
            <x-field label="Valabilă până la" name="ends_on" type="date" :value="optional($policy->ends_on)->format('Y-m-d')" required />
        </div>

        <label class="flex items-center gap-2 text-sm text-ink-soft">
            <input type="checkbox" name="is_active" value="1" @checked($policy->is_active ?? true) class="rounded border-line">
            Poliță activă
        </label>

        <div class="flex gap-3 border-t border-line pt-5">
            <button type="submit" class="btn-primary">{{ $editing ? 'Salvează modificările' : 'Adaugă poliță' }}</button>
            @if($editing)
                <button type="submit" form="delete-policy" class="btn-outline text-brick hover:border-brick"
                    onclick="return confirm('Ștergi această poliță?')">Șterge</button>
            @endif
        </div>
    </form>

    @if($editing)
        <form id="delete-policy" method="POST" action="{{ route('admin.insurance-policies.destroy', $policy) }}" class="hidden">
            @csrf @method('DELETE')
        </form>
    @endif

</x-admin-layout>

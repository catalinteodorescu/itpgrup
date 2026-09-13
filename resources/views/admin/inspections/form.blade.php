@php $editing = $inspection->exists; @endphp

<x-admin-layout :title="$editing ? 'Editează inspecție' : 'Inspecție nouă'">

    <a href="{{ route('admin.inspections.index') }}" class="text-sm text-ink-soft hover:text-brand-600">← Inspecții ITP</a>

    <form method="POST" action="{{ $editing ? route('admin.inspections.update', $inspection) : route('admin.inspections.store') }}" class="record mt-4 max-w-2xl space-y-5 p-6">
        @csrf
        @if($editing) @method('PUT') @endif

        <x-select label="Vehicul" name="vehicle_id" :value="$inspection->vehicle_id" :options="$vehicles->pluck('plate_number', 'id')" placeholder="Alege vehiculul" required />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-select label="Stație" name="location_id" :value="$inspection->location_id" :options="$locations->pluck('name', 'id')" placeholder="—" />
            <x-select label="Inspector" name="inspector_id" :value="$inspection->inspector_id" :options="$inspectors->pluck('name', 'id')" placeholder="—" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-field label="Data inspecției" name="inspected_at" type="date" :value="optional($inspection->inspected_at)->format('Y-m-d')" required />
            <x-field label="Valabilă până la" name="valid_until" type="date" :value="optional($inspection->valid_until)->format('Y-m-d')" required />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-field label="Kilometraj" name="odometer_km" type="number" :value="$inspection->odometer_km" />
            <x-field label="Cost (lei)" name="cost" type="number" :value="$inspection->cost" />
        </div>

        <x-select label="Asigurător (dacă s-a emis și RCA)" name="insurer_id" :value="$inspection->insurer_id" :options="$insurers->pluck('name', 'id')" placeholder="—" />

        <label class="flex items-center gap-2 text-sm text-ink-soft">
            <input type="checkbox" name="is_paid" value="1" @checked($inspection->is_paid) class="rounded border-line">
            Plătit
        </label>

        <x-textarea label="Note" name="notes" :value="$inspection->notes" />

        <div class="flex gap-3 border-t border-line pt-5">
            <button type="submit" class="btn-primary">{{ $editing ? 'Salvează modificările' : 'Adaugă inspecția' }}</button>
            @if($editing)
                <button type="submit" form="delete-inspection" class="btn-outline text-brick hover:border-brick"
                    onclick="return confirm('Ștergi această inspecție?')">Șterge</button>
            @endif
        </div>
    </form>

    @if($editing)
        <form id="delete-inspection" method="POST" action="{{ route('admin.inspections.destroy', $inspection) }}" class="hidden">
            @csrf @method('DELETE')
        </form>
    @endif

</x-admin-layout>

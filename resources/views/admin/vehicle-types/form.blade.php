@php
    $editing = $vehicleType->exists;
    $priceFor = fn($locationId) => $vehicleType->locationPrices?->firstWhere('location_id', $locationId)?->price;
@endphp

<x-admin-layout :title="$editing ? 'Editează tip vehicul' : 'Tip vehicul nou'">

    <a href="{{ route('admin.vehicle-types.index') }}" class="text-sm text-ink-soft hover:text-brand-600">← Tipuri vehicule</a>

    <form method="POST" action="{{ $editing ? route('admin.vehicle-types.update', $vehicleType) : route('admin.vehicle-types.store') }}" class="record mt-4 max-w-2xl space-y-5 p-6">
        @csrf
        @if($editing) @method('PUT') @endif

        <x-field label="Denumire" name="name" :value="$vehicleType->name" required />

        <x-select label="Categorie" name="vehicle_category_id" :value="$vehicleType->vehicle_category_id" :options="$categories->pluck('name', 'id')" placeholder="Alege categoria" required />

        <label class="flex items-center gap-2 text-sm text-ink-soft">
            <input type="checkbox" name="is_active" value="1" @checked($vehicleType->is_active ?? true) class="rounded border-line">
            Tip activ (selectabil la programare)
        </label>

        <div>
            <div class="field-label mb-2">Preț per stație (lei)</div>
            <div class="space-y-2">
                @foreach($locations as $location)
                    <div class="flex items-center justify-between gap-4 rounded border border-line px-3.5 py-2.5">
                        <span class="text-sm text-ink">{{ $location->name }}</span>
                        <input type="number" step="0.01" min="0" name="prices[{{ $location->id }}]"
                               value="{{ $priceFor($location->id) }}"
                               class="w-28 rounded border border-line px-2 py-1 text-right text-sm focus:border-brand-500 focus:ring-1 focus:ring-brand-500">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex gap-3 border-t border-line pt-5">
            <button type="submit" class="btn-primary">{{ $editing ? 'Salvează modificările' : 'Adaugă tipul' }}</button>
            @if($editing)
                <button type="submit" form="delete-vehicle-type" class="btn-outline text-brick hover:border-brick"
                    onclick="return confirm('Ștergi acest tip de vehicul?')">Șterge</button>
            @endif
        </div>
    </form>

    @if($editing)
        <form id="delete-vehicle-type" method="POST" action="{{ route('admin.vehicle-types.destroy', $vehicleType) }}" class="hidden">
            @csrf @method('DELETE')
        </form>
    @endif

</x-admin-layout>

<x-admin-layout title="Editează vehicul">

    <a href="{{ route('admin.vehicles.show', $vehicle) }}" class="text-sm text-ink-soft hover:text-brand-600">← {{ $vehicle->plate_number }}</a>

    <form method="POST" action="{{ route('admin.vehicles.update', $vehicle) }}" class="record mt-4 max-w-2xl space-y-5 p-6">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
            <x-field label="Număr înmatriculare" name="plate_number" :value="$vehicle->plate_number" required />
            <x-select label="Proprietar" name="customer_id" :value="$vehicle->customer_id" :options="$customers->pluck('name', 'id')" placeholder="Fără proprietar" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-field label="Marcă" name="manufacturer" :value="$vehicle->manufacturer" />
            <x-field label="Model" name="model" :value="$vehicle->model" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-field label="VIN (serie șasiu)" name="vin" :value="$vehicle->vin" />
            <x-field label="Serie CIV" name="civ_series" :value="$vehicle->civ_series" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-field label="Combustibil" name="fuel_type" :value="$vehicle->fuel_type" />
            <x-field label="Capacitate cilindrică (cmc)" name="engine_capacity" :value="$vehicle->engine_capacity" />
        </div>

        <div class="border-t border-line pt-5">
            <button type="submit" class="btn-primary">Salvează modificările</button>
        </div>
    </form>

</x-admin-layout>

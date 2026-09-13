@php $editing = $location->exists; @endphp

<x-admin-layout :title="$editing ? 'Editează stație' : 'Stație nouă'">

    <a href="{{ route('admin.locations.index') }}" class="text-sm text-ink-soft hover:text-brand-600">← Stații</a>

    <form method="POST" action="{{ $editing ? route('admin.locations.update', $location) : route('admin.locations.store') }}" class="record mt-4 max-w-2xl space-y-5 p-6">
        @csrf
        @if($editing) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <x-field label="Nume" name="name" :value="$location->name" required />
            <x-field label="Slug URL (opțional)" name="slug" :value="$location->slug" placeholder="ex: baneasa" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-field label="Telefon" name="phone" :value="$location->phone" />
            <x-field label="Programări posibile pe oră" name="appointments_per_hour" type="number" :value="$location->appointments_per_hour ?? 2" required />
        </div>

        <x-field label="Adresă" name="address" :value="$location->address" />

        <div class="grid gap-4 sm:grid-cols-3">
            <x-field label="Program Luni–Vineri" name="working_hours_mon_fri" :value="$location->working_hours['mon_fri'] ?? ''" placeholder="08:00–20:00" />
            <x-field label="Program Sâmbătă" name="working_hours_sat" :value="$location->working_hours['sat'] ?? ''" placeholder="09:00–14:00" />
            <x-field label="Program Duminică" name="working_hours_sun" :value="$location->working_hours['sun'] ?? ''" placeholder="Închis" />
        </div>

        <label class="flex items-center gap-2 text-sm text-ink-soft">
            <input type="checkbox" name="is_active" value="1" @checked($location->is_active ?? true) class="rounded border-line">
            Stație activă (vizibilă pe site și disponibilă la programare)
        </label>

        <div class="flex gap-3 border-t border-line pt-5">
            <button type="submit" class="btn-primary">{{ $editing ? 'Salvează modificările' : 'Adaugă stația' }}</button>
            @if($editing)
                <button type="submit" form="delete-location" class="btn-outline text-brick hover:border-brick"
                    onclick="return confirm('Ștergi această stație?')">Șterge</button>
            @endif
        </div>
    </form>

    @if($editing)
        <form id="delete-location" method="POST" action="{{ route('admin.locations.destroy', $location) }}" class="hidden">
            @csrf @method('DELETE')
        </form>
    @endif

</x-admin-layout>

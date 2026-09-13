@php $editing = $announcement->exists; @endphp

<x-admin-layout :title="$editing ? 'Editează anunț' : 'Anunț nou'">

    <a href="{{ route('admin.announcements.index') }}" class="text-sm text-ink-soft hover:text-brand-600">← Anunțuri</a>

    <form method="POST" action="{{ $editing ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" class="record mt-4 max-w-2xl space-y-5 p-6">
        @csrf
        @if($editing) @method('PUT') @endif

        <x-field label="Titlu" name="title" :value="$announcement->title" required />
        <x-textarea label="Text (opțional)" name="body" :value="$announcement->body" :rows="3" />

        <x-select label="Tip" name="type" :value="$announcement->type ?? 'info'" :options="[
            'info' => 'Informativ',
            'atentie' => 'Atenție',
            'urgent' => 'Urgent',
        ]" required />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-field label="Activ de la" name="starts_at" type="datetime-local"
                      :value="$announcement->starts_at ? $announcement->starts_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')" required />
            <div>
                <x-field label="Activ până la (opțional)" name="ends_at" type="datetime-local"
                          :value="$announcement->ends_at?->format('Y-m-d\TH:i')" />
                <p class="mt-1.5 text-xs text-ink-soft">Lasă gol dacă vrei ca anunțul să rămână afișat până îl dezactivezi manual.</p>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-field label="Link (opțional)" name="link_url" type="url" :value="$announcement->link_url" placeholder="https://…" />
            <x-field label="Text buton (opțional)" name="link_text" :value="$announcement->link_text" placeholder="Vezi detalii" />
        </div>

        <div class="flex gap-3 border-t border-line pt-5">
            <button type="submit" class="btn-primary">{{ $editing ? 'Salvează modificările' : 'Adaugă anunțul' }}</button>
        </div>
    </form>

</x-admin-layout>

<x-layout title="Contact · ITPgrup">
    <div class="mx-auto max-w-5xl px-6 py-14">
        <h1 class="text-3xl">Contact</h1>

        <div class="mt-10 grid gap-10 md:grid-cols-2">
            <div class="space-y-4">
                @foreach($locations as $location)
                    <div class="record p-5">
                        <div class="font-display font-medium text-ink">{{ $location->name }}</div>
                        <div class="mt-2 space-y-1 text-sm text-ink-soft">
                            <div>{{ $location->address }}</div>
                            <div>{{ $location->phone }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>
                @if(session('status'))
                    <div class="mb-5 rounded border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="record space-y-4 p-5">
                    @csrf
                    <x-field label="Nume" name="name" required />
                    <x-field label="Email" name="email" type="email" required />
                    <x-field label="Telefon" name="phone" />
                    <x-textarea label="Mesaj" name="message" :rows="5" required />
                    <button type="submit" class="btn-primary w-full">Trimite mesajul</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>

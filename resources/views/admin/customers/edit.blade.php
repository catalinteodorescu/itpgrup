<x-admin-layout title="Editează client">

    <a href="{{ route('admin.customers.show', $customer) }}" class="text-sm text-ink-soft hover:text-brand-600">← {{ $customer->name }}</a>

    <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="record mt-4 max-w-xl space-y-5 p-6">
        @csrf
        @method('PUT')

        <x-field label="Nume" name="name" :value="$customer->name" required />
        <x-field label="Telefon" name="phone" :value="$customer->phone" required />
        <x-field label="Telefon secundar" name="phone_secondary" :value="$customer->phone_secondary" />
        <x-field label="Email" name="email" type="email" :value="$customer->email" />

        <div class="border-t border-line pt-5">
            <button type="submit" class="btn-primary">Salvează modificările</button>
        </div>
    </form>

</x-admin-layout>

<x-layout title="Programare ITP online · ITPgrup">
    <section class="bg-brand-500">
        <div class="mx-auto max-w-6xl px-6 py-12 text-center">
            <h1 class="text-3xl text-white sm:text-4xl">Programează-te la ITP</h1>
            <p class="mx-auto mt-3 max-w-md text-brand-100">Alege stația, tipul de vehicul și ora care ți se potrivesc. Confirmarea vine imediat.</p>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-6 py-14">
        @livewire('booking-wizard')
    </div>
</x-layout>

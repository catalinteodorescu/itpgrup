<div class="mx-auto max-w-2xl">

    {{-- Progres pași - e o secvență reală, deci numerotarea e justificată --}}
    <ol class="mb-10 flex items-center justify-between text-sm">
        @foreach(['Stație', 'Tip vehicul', 'Data și ora', 'Datele tale'] as $i => $label)
            @php $n = $i + 1; @endphp
            <li class="flex flex-1 items-center {{ $loop->last ? '' : 'after:mx-3 after:h-px after:flex-1 after:bg-line' }}">
                <span class="flex items-center gap-2 {{ $step >= $n ? 'text-brand-600' : 'text-ink-soft/50' }}">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border text-xs font-display font-medium
                        {{ $step > $n ? 'border-brand-500 bg-brand-500 text-white' : ($step === $n ? 'border-brand-500 text-brand-600' : 'border-line') }}">
                        {{ $step > $n ? '✓' : $n }}
                    </span>
                    <span class="hidden font-medium sm:inline">{{ $label }}</span>
                </span>
            </li>
        @endforeach
    </ol>

    <div class="record">

        {{-- Pasul 1: stație --}}
        @if($step === 1)
            <div class="p-6">
                <h2 class="text-xl">Alege stația</h2>
                <p class="mt-1 text-sm text-ink-soft">Selectează punctul de lucru unde vrei să vii la inspecție.</p>

                <div class="mt-5 space-y-2">
                    @foreach($this->locations as $location)
                        <button
                            type="button"
                            wire:click="selectLocation({{ $location->id }})"
                            class="flex w-full items-center justify-between rounded border border-line px-4 py-3.5 text-left hover:border-brand-500 hover:bg-brand-50/50"
                        >
                            <span>
                                <span class="block font-display font-medium text-ink">{{ $location->name }}</span>
                                <span class="block text-sm text-ink-soft">{{ $location->address }}</span>
                            </span>
                            <span class="text-ink-soft">→</span>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Pasul 2: tip vehicul --}}
        @if($step === 2)
            <div class="p-6">
                <button type="button" wire:click="backTo(1)" class="text-sm text-ink-soft hover:text-brand-600">← {{ $this->selectedLocation?->name }}</button>
                <h2 class="mt-2 text-xl">Ce tip de vehicul ai?</h2>
                <p class="mt-1 text-sm text-ink-soft">Prețul afișat este cel valabil pentru stația aleasă.</p>

                <div class="mt-5 space-y-5">
                    @foreach($this->vehicleTypes as $categoryName => $types)
                        <div>
                            <div class="mb-2 text-sm font-medium text-ink-soft">{{ $categoryName }}</div>
                            <div class="space-y-2">
                                @foreach($types as $type)
                                    <button
                                        type="button"
                                        wire:click="selectVehicleType({{ $type->id }})"
                                        class="flex w-full items-center justify-between rounded border border-line px-4 py-3 text-left hover:border-brand-500 hover:bg-brand-50/50"
                                    >
                                        <span class="text-ink">{{ $type->name }}</span>
                                        <span class="font-display font-medium text-brand-600">{{ number_format($type->priceAt($this->selectedLocation) ?? 0, 0) }} lei</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Pasul 3: data si ora --}}
        @if($step === 3)
            <div class="p-6">
                <button type="button" wire:click="backTo(2)" class="text-sm text-ink-soft hover:text-brand-600">← {{ $this->selectedVehicleType?->name }}</button>
                <h2 class="mt-2 text-xl">Alege data și ora</h2>

                <div class="mt-5">
                    <label class="field-label">Data</label>
                    <input type="date" wire:model.live="date" min="{{ now()->format('Y-m-d') }}" class="field-input max-w-xs">
                </div>

                <div class="mt-5">
                    <div class="field-label">Ore disponibile</div>

                    @if(empty($this->availableTimes))
                        <p class="rounded border border-line bg-paper px-4 py-3 text-sm text-ink-soft">
                            Nu mai sunt ore libere în data selectată. Încearcă altă zi.
                        </p>
                    @else
                        <div class="grid grid-cols-4 gap-2 sm:grid-cols-6">
                            @foreach($this->availableTimes as $slot)
                                <button
                                    type="button"
                                    wire:click="selectTime('{{ $slot }}')"
                                    class="rounded border border-line py-2 text-sm font-display hover:border-brand-500 hover:bg-brand-50"
                                >
                                    {{ $slot }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Pasul 4: date de contact --}}
        @if($step === 4)
            <form wire:submit="submit" class="p-6">
                <button type="button" wire:click="backTo(3)" class="text-sm text-ink-soft hover:text-brand-600">← {{ $date }}, ora {{ $time }}</button>
                <h2 class="mt-2 text-xl">Datele tale de contact</h2>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <x-field label="Nume complet" name="name" wire:model="name" required />
                    </div>
                    <x-field label="Telefon" name="phone" wire:model="phone" required />
                    <x-field label="Email (opțional)" name="email" type="email" wire:model="email" />
                    <x-field label="Număr de înmatriculare" name="plateNumber" wire:model="plateNumber" required />
                    <x-field label="Marcă" name="manufacturer" wire:model="manufacturer" />
                    <x-field label="Model" name="model" wire:model="model" />
                </div>

                <div class="mt-6 rounded border border-line bg-paper p-4 text-sm">
                    <div class="flex justify-between py-1"><span class="text-ink-soft">Stație</span><span class="font-medium">{{ $this->selectedLocation?->name }}</span></div>
                    <div class="flex justify-between py-1"><span class="text-ink-soft">Vehicul</span><span class="font-medium">{{ $this->selectedVehicleType?->name }}</span></div>
                    <div class="flex justify-between py-1"><span class="text-ink-soft">Data și ora</span><span class="font-medium">{{ $date }}, {{ $time }}</span></div>
                    <div class="flex justify-between py-1"><span class="text-ink-soft">Preț estimat</span><span class="font-display font-medium text-brand-600">{{ number_format($this->estimatedPrice ?? 0, 0) }} lei</span></div>
                </div>

                <button type="submit" class="btn-primary mt-6 w-full" wire:loading.attr="disabled">
                    <span wire:loading.remove>Confirmă programarea</span>
                    <span wire:loading>Se trimite...</span>
                </button>
            </form>
        @endif

    </div>
</div>

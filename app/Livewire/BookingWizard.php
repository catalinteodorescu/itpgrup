<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Location;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Carbon\Carbon;
use Livewire\Component;

class BookingWizard extends Component
{
    public int $step = 1;

    public ?int $locationId = null;

    public ?int $vehicleTypeId = null;

    public string $date = '';

    public string $time = '';

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $plateNumber = '';

    public string $manufacturer = '';

    public string $model = '';

    public function mount(): void
    {
        $this->date = now()->addDay()->format('Y-m-d');
    }

    public function getLocationsProperty()
    {
        return Location::where('is_active', true)->orderBy('name')->get();
    }

    public function getVehicleTypesProperty()
    {
        return VehicleType::where('is_active', true)->with('category')->orderBy('name')->get()->groupBy(fn ($t) => $t->category?->name ?? 'Alte categorii');
    }

    public function getSelectedLocationProperty(): ?Location
    {
        return $this->locationId ? Location::find($this->locationId) : null;
    }

    public function getSelectedVehicleTypeProperty(): ?VehicleType
    {
        return $this->vehicleTypeId ? VehicleType::find($this->vehicleTypeId) : null;
    }

    public function getEstimatedPriceProperty(): ?float
    {
        if (! $this->selectedLocation || ! $this->selectedVehicleType) {
            return null;
        }

        return $this->selectedVehicleType->priceAt($this->selectedLocation);
    }

    public function getAvailableTimesProperty(): array
    {
        if (! $this->locationId || ! $this->date) {
            return [];
        }

        $location = $this->selectedLocation;

        if (! $location) {
            return [];
        }

        $hours = $location->hoursForDate(Carbon::parse($this->date));

        if (! $hours) {
            return [];
        }

        [$start, $end] = $hours;
        $slots = [];
        $cursor = Carbon::parse("{$this->date} {$start}");
        $closing = Carbon::parse("{$this->date} {$end}");

        while ($cursor->lt($closing)) {
            if ($cursor->isFuture()) {
                $taken = Appointment::where('location_id', $location->id)
                    ->where('scheduled_at', $cursor->format('Y-m-d H:i:s'))
                    ->where('status', '!=', Appointment::STATUS_CANCELLED)
                    ->count();

                if ($taken < $location->appointments_per_hour) {
                    $slots[] = $cursor->format('H:i');
                }
            }

            $cursor->addHour();
        }

        return $slots;
    }

    public function selectLocation(int $id): void
    {
        $this->locationId = $id;
        $this->step = 2;
    }

    public function selectVehicleType(int $id): void
    {
        $this->vehicleTypeId = $id;
        $this->step = 3;
    }

    public function selectTime(string $time): void
    {
        $this->time = $time;
        $this->step = 4;
    }

    public function backTo(int $step): void
    {
        $this->step = $step;
    }

    public function updatedDate(): void
    {
        $this->time = '';
    }

    public function submit()
    {
        $this->validate([
            'locationId' => ['required', 'exists:locations,id'],
            'vehicleTypeId' => ['required', 'exists:vehicle_types,id'],
            'date' => ['required', 'date'],
            'time' => ['required'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'plateNumber' => ['required', 'string', 'max:20'],
            'manufacturer' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
        ], [], [
            'locationId' => 'stație',
            'vehicleTypeId' => 'tip vehicul',
            'plateNumber' => 'număr de înmatriculare',
        ]);

        $customer = Customer::firstOrCreate(
            ['phone' => $this->phone],
            ['name' => $this->name, 'email' => $this->email ?: null]
        );
        $customer->forceFill(['name' => $this->name, 'email' => $this->email ?: null])->save();

        $plate = strtoupper(str_replace(' ', '', $this->plateNumber));

        $vehicle = Vehicle::firstOrCreate(
            ['plate_number' => $plate],
            ['customer_id' => $customer->id]
        );
        $vehicle->forceFill([
            'customer_id' => $customer->id,
            'manufacturer' => $this->manufacturer ?: $vehicle->manufacturer,
            'model' => $this->model ?: $vehicle->model,
        ])->save();

        $appointment = Appointment::create([
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'location_id' => $this->locationId,
            'vehicle_type_id' => $this->vehicleTypeId,
            'scheduled_at' => "{$this->date} {$this->time}:00",
            'status' => Appointment::STATUS_PENDING,
        ]);

        return redirect()->route('booking.confirmation', $appointment);
    }

    public function render()
    {
        return view('livewire.booking-wizard');
    }
}

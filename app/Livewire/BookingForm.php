<?php

namespace App\Livewire;

use App\Models\Booking;
use Livewire\Component;
use App\Models\Airport;
use App\Models\City;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class BookingForm extends Component
{
    // Public form fields
    public ?string $link = null;

    public string $departure_search = '';   // what user types / selected label
    public ?int $departure_id = null;       // selected record id
    public ?string $departure_type = null;  // 'airport' or 'city'
    public ?string $departure_label = null; // presentation label

    public string $destination_search = '';
    public ?int $destination_id = null;
    public ?string $destination_type = null;
    public ?string $destination_label = null;

    public ?string $departure_time = null;  // HTML datetime-local
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public int $passengers = 1;
    public string $flight_class = '';    // economy|premium_economy|business|first_class

    // Autocomplete result collections
    public Collection $departureResults;
    public Collection $destinationResults;

    // UI flags
    public bool $showDepartureResults = false;
    public bool $showDestinationResults = false;

    public function mount(): void
    {
        $this->departureResults = collect();
        $this->destinationResults = collect();
    }

    /* -----------------------------------------------------------------
     |  Search (manual trigger from Alpine, debounced client-side)
     |----------------------------------------------------------------- */

    public function searchDepartureInput(?string $value = null): void
    {
        $value = $value ?? '';
        $this->departure_search = $value;

        // reset selection
        $this->departure_id = null;
        $this->departure_type = null;
        $this->departure_label = null;

        $trimmed = trim($value);
        if ($trimmed === '' || strlen($trimmed) < 2) {
            $this->showDepartureResults = false;
            $this->departureResults = collect();
            return;
        }

        $this->showDepartureResults = true;
        $this->departureResults = $this->searchLocations($trimmed);
    }

    public function searchDestinationInput(?string $value = null): void
    {
        $value = $value ?? '';
        $this->destination_search = $value;

        // reset selection
        $this->destination_id = null;
        $this->destination_type = null;
        $this->destination_label = null;

        $trimmed = trim($value);
        if ($trimmed === '' || strlen($trimmed) < 2) {
            $this->showDestinationResults = false;
            $this->destinationResults = collect();
            return;
        }

        $this->showDestinationResults = true;
        $this->destinationResults = $this->searchLocations($trimmed);
    }

    /* -----------------------------------------------------------------
     |  Unified Airport + City search
     |----------------------------------------------------------------- */
    protected function searchLocations(string $term): Collection
    {
        $term = trim($term);

        // Airports
        $airports = Airport::query()
            ->select('id', 'name', 'code', 'city_id', 'country_id')
            ->with([
                'city:id,name',
                'country:id,name',
            ])
            ->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('code', 'like', "%{$term}%");
            })
            ->limit(8)
            ->get()
            ->map(fn($a) => [
                'id' => $a->id,
                'type' => 'airport',
                'label' => "{$a->name} ({$a->code})",
                'sub' => trim(
                    collect([
                        optional($a->city)->name,
                        optional($a->country)->name,
                    ])->filter()->implode(', ')
                ),
            ]);

        // Cities
        $cities = City::query()
            ->select('id', 'name', 'country_id')
            ->with('country:id,name')
            ->where('name', 'like', "%{$term}%")
            ->limit(8)
            ->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'type' => 'city',
                'label' => $c->name,
                'sub' => optional($c->country)->name ?? '',
            ]);

        return collect($airports)->merge($cities)->sortBy('label')->values();
    }

    /* -----------------------------------------------------------------
     |  Selection from result list
     |----------------------------------------------------------------- */
    public function selectDeparture(int $index): void
    {
        $item = $this->departureResults->get($index);
        if (!$item) {
            return;
        }

        $this->departure_id = $item['id'];
        $this->departure_type = $item['type'];
        $this->departure_label = (string) $item['label'];
        $this->departure_search = (string) $item['label'];
        $this->showDepartureResults = false;
    }

    public function selectDestination(int $index): void
    {
        $item = $this->destinationResults->get($index);
        if (!$item) {
            return;
        }

        $this->destination_id = $item['id'];
        $this->destination_type = $item['type'];
        $this->destination_label = (string) $item['label'];
        $this->destination_search = (string) $item['label'];
        $this->showDestinationResults = false;
    }

    /* -----------------------------------------------------------------
     |  Validation
     |----------------------------------------------------------------- */
    protected function rules(): array
    {
        return [
            'link' => ['nullable', 'string', 'max:255'],
            'departure_id' => ['required', 'integer'],
            'departure_type' => ['required', Rule::in(['airport', 'city'])],
            'destination_id' => ['required', 'integer'],
            'destination_type' => ['required', Rule::in(['airport', 'city'])],
            'departure_time' => ['required', 'date'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc,dns'],
            'phone' => ['required', 'string', 'max:30'],
            'passengers' => ['required', 'integer', 'min:1', 'max:500'],
            'flight_class' => ['required', Rule::in(['economy', 'premium_economy', 'business', 'first_class'])],
        ];
    }

    /* -----------------------------------------------------------------
     |  Submit
     |----------------------------------------------------------------- */

    public function submit(): void
    {
        $validated = $this->validate();

        $validated['phone'] = preg_replace('/\s+/', '', $validated['phone']);
        $validated['departure_time'] = Carbon::parse($validated['departure_time']);

        // Save to DB
        Booking::create([
            ...$validated,
            'departure_label' => $this->departure_label,
            'destination_label' => $this->destination_label,
        ]);

        $this->dispatch('booking-submitted', [
            'name' => $validated['name'],
            'departure' => $this->departure_label,
            'destination' => $this->destination_label,
        ]);


        session()->flash('booking_success', 'Your booking request was submitted!');
        $this->resetExcept(['departureResults', 'destinationResults']);
    }


    public function render()
    {
        return view('livewire.booking-form');
    }
}
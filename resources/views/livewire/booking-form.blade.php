<div>
    @if (session()->has('booking_success'))
        <div class="alert alert-success">
            {{ session('booking_success') }}
        </div>
    @endif

    <form wire:submit.prevent="submit" class="row g-3">

        {{-- Link / Reference --}}
        <div class="col-12" style="display:none">
            <label class="form-label">Package Link / Reference (optional)</label>
            <input type="text" class="form-control" wire:model.lazy="link"
                placeholder="https://example.com/package/xyz">
            @error('link') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        {{-- Departure Autocomplete --}}
        <div class="col-md-3 position-relative" x-data="{ value: @entangle('departure_search').defer, open: true }">
            <label class="form-label">Departure</label>
            <input type="text" class="form-control" x-model.debounce.400ms="value"
                @input="$wire.searchDepartureInput(value)" placeholder="Type airport or city...">

            @error('departure_id')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            @if($showDepartureResults && collect($departureResults)->isNotEmpty())

                <ul class="list-group position-absolute w-100 shadow-sm z-10" style="max-height:240px;overflow-y:auto;">
                    @foreach($departureResults as $i => $res)
                        <li class="list-group-item list-group-item-action" @click.prevent="
                                                                                value = '{{ $res['label'] }}'; 
                                                                                $wire.selectDeparture({{ $i }});
                                                                                open = false;
                                                                            " style="cursor:pointer;">
                            <strong>{{ $res['label'] }}</strong>
                            @if($res['sub'])
                                <br><small class="text-muted">{{ $res['sub'] }}</small>
                            @endif
                            <span class="badge bg-secondary float-end">{{ ucfirst($res['type']) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>


        {{-- Destination Autocomplete --}}
        <div class="col-md-3 position-relative" x-data="{ value: @entangle('destination_search').defer, open: true }">
            <label class="form-label">Destination</label>
            <input type="text" class="form-control" x-model.debounce.400ms="value"
                @input="$wire.searchDestinationInput(value)" placeholder="Type airport or city...">

            @error('destination_id')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            @if($showDestinationResults && collect($destinationResults)->isNotEmpty())

                <ul class="list-group position-absolute w-100 shadow-sm z-10" style="max-height:240px;overflow-y:auto;">
                    @foreach($destinationResults as $i => $res)
                        <li class="list-group-item list-group-item-action" @click.prevent="
                                                                value = '{{ $res['label'] }}'; 
                                                                $wire.selectDestination({{ $i }});
                                                                open = false;
                                                            " style="cursor:pointer;">
                            <strong>{{ $res['label'] }}</strong>
                            @if($res['sub'])
                                <br><small class="text-muted">{{ $res['sub'] }}</small>
                            @endif
                            <span class="badge bg-secondary float-end">{{ ucfirst($res['type']) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>


        {{-- Departure Date/Time --}}
        <div class="col-md-3">
            <label class="form-label">Departure Time</label>
            <input type="datetime-local" class="form-control" wire:model="departure_time">
            @error('departure_time') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        {{-- Name --}}
        <div class="col-md-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" wire:model.lazy="name" placeholder="Your full name">
            @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        {{-- Email --}}
        <div class="col-md-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" wire:model.lazy="email" placeholder="you@example.com">
            @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        {{-- Phone --}}
        <div class="col-md-3">
            <label class="form-label">Phone</label>
            <input type="text" class="form-control" wire:model.lazy="phone" placeholder="+1234567890">
            @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3" x-data="{
    open: false,
    updateLabel() {
        let passengers = $wire.passengers || 1;
        let classMap = {
            economy: 'Economy',
            premium_economy: 'Premium Economy',
            business: 'Business',
            first_class: 'First Class'
        };
        let flightClass = $wire.flight_class ? classMap[$wire.flight_class] : 'Select Class';
        return `${passengers} Passenger${passengers > 1 ? 's' : ''}, ${flightClass}`;
    }
}">
            <label class="form-label">Destination</label>
            <!-- Dropdown Button -->
            <button @click="open = !open" type="button"
                class="btn btn-outline-primary w-100 d-flex justify-content-between">
                <span x-text="updateLabel()"></span>
                <i class="bi" :class="open ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open" @click.outside="open = false" x-transition
                class="border bg-white rounded shadow p-3 mt-2 position-absolute" style="width: 300px; z-index: 999;">

                <!-- Passengers -->
                <div class="mb-3">
                    <label class="form-label">No. of Passengers</label>
                    <input type="number" min="1" class="form-control" wire:model="passengers">
                    @error('passengers') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <!-- Flight Class -->
                <div class="mb-2">
                    <label class="form-label">Flight Class</label>
                    <select class="form-select" wire:model="flight_class">
                        <option value="">Select Class</option>
                        <option value="economy">Economy</option>
                        <option value="premium_economy">Premium Economy</option>
                        <option value="business">Business</option>
                        <option value="first_class">First Class</option>
                    </select>
                    @error('flight_class') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <!-- Close Button -->
                <button type="button" class="btn btn-primary w-100 mt-2" @click="open = false">Done</button>
            </div>
        </div>



        {{-- Submit --}}
        <div class="col-3">
            <label class="form-label" style="display: block">Submit</label>

            <button type="submit" class="btn btn-primary px-4">Submit Booking Request</button>
        </div>
    </form>
</div>
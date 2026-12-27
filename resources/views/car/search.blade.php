<x-app-layout>
    <main>
        {{-- Found Cars --}}
        <section>
            <div class="container">
                <div class="sm:flex items-center justify-between mb-medium">
                    <div class="flex items-center">
                        <button class="show-filters-button flex items-center">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                style="width: 20px"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 13.5V3.75m0 9.75a1.5 1.5 0 0 1 0 3m0-3a1.5 1.5 0 0 0 0 3m0 3.75V16.5m12-3V3.75m0 9.75a1.5 1.5 0 0 1 0 3m0-3a1.5 1.5 0 0 0 0 3m0 3.75V16.5m-6-9V3.75m0 3.75a1.5 1.5 0 0 1 0 3m0-3a1.5 1.5 0 0 0 0 3m0 9.75V10.5"
                                />
                            </svg>
                            Filters
                        </button>
                        <h2>Define your search criteria</h2>
                    </div>

                    <select class="sort-dropdown">
                        <option value="">Order By</option>
                        <option value="price">Price Asc</option>
                        <option value="-price">Price Desc</option>
                    </select>
                </div>

                <div class="search-car-results-wrapper">
                    <div class="search-cars-sidebar">
                        <div class="card card-found-cars">
                            <p class="m-0">Found <strong>{{ $cars->total() }}</strong> cars</p>

                            <button class="close-filters-button">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="currentColor"
                                    style="width: 24px"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </button>
                        </div>

                        {{-- Find a car form --}}
                        <section class="find-a-car">
                            <form
                                action="{{ route('car.search') }}"
                                method="GET"
                                class="find-a-car-form card flex p-medium"
                            >
                                <div class="find-a-car-inputs">
                                    
                                    <div class="form-group">
                                        <label class="mb-medium">Maker</label>
                                        <x-maker-select :selected-value="request('maker_id')" />
                                    </div>

                                    <div class="form-group">
                                        <label class="mb-medium">Model</label>
                                        <x-model-select :selected-value="request('model_id')" />
                                    </div>

                                    <div class="form-group">
                                        <label class="mb-medium">Type</label>
                                        <x-car-type-select :selected-value="request('car_type_id')" />
                                    </div>

                                    <div class="form-group">
                                        <label class="mb-medium">Year</label>
                                        <div class="flex gap-1">
                                            <input
                                                type="number"
                                                placeholder="Year From"
                                                name="year_from"
                                                value="{{ request('year_from') }}"
                                                min="1980"
                                                max="{{ now()->year }}"
                                                step="1"
                                                inputmode="numeric"
                                            />
                                            <input
                                                type="number"
                                                placeholder="Year To"
                                                name="year_to"
                                                value="{{ request('year_to') }}"
                                                min="1980"
                                                max="{{ now()->year }}"
                                                step="1"
                                                inputmode="numeric"
                                            />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="mb-medium">Price</label>
                                        <div class="flex gap-1">
                                            <input
                                                type="number"
                                                placeholder="Price From"
                                                name="price_from"
                                                value="{{ request('price_from') }}"
                                                min="0"
                                                step="1"
                                                inputmode="numeric"
                                            />
                                            <input
                                                type="number"
                                                placeholder="Price To"
                                                name="price_to"
                                                value="{{ request('price_to') }}"
                                                min="0"
                                                step="1"
                                                inputmode="numeric"
                                            />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="mb-medium">Mileage</label>
                                        <div class="flex gap-1">
                                            <select name="mileage">
                                                <option value="">Any Mileage</option>
                                                @foreach ([10000, 20000, 30000, 40000, 50000, 60000, 70000, 80000, 90000, 100000, 150000, 200000, 250000, 300000] as $mileage)
                                                    <option value="{{ $mileage }}" @selected((string) request('mileage') === (string) $mileage)>
                                                        {{ number_format($mileage) }} or less
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="mb-medium">State</label>
                                        <x-state-select :selected-value="request('state_id')" />
                                    </div>

                                    <div class="form-group">
                                        <label class="mb-medium">City</label>
                                        <x-city-select :selected-value="request('city_id')" />
                                    </div>

                                    <div class="form-group">
                                        <label class="mb-medium">Fuel Type</label>
                                        <x-fuel-type-select :selected-value="request('fuel_type_id')" />
                                    </div>
                                </div>

                                <div class="flex">
                                    {{-- <button type="button" class="btn btn-find-a-car-reset">
                                        Reset
                                    </button> --}}
                                    <a href="{{ route('car.search') }}" class="btn btn-find-a-car-reset">
                                        Reset
                                    </a>

                                    <button class="btn btn-primary btn-find-a-car-submit">
                                        Search
                                    </button>
                                </div>
                            </form>
                        </section>
                        {{-- /Find a car form --}}
                    </div>

                    <div class="search-cars-results">
                        @if ($cars->isEmpty())
                            <p class="text-center">No cars found. Please try different search criteria.</p>
                        @endif
                        <div class="car-items-listing">
                            @foreach($cars as $car)
                            <x-car-item :$car :isInWatchlist="$car->is_in_watchlist" />
                            @endforeach
                        </div>
                        {{ $cars->onEachSide(1)->links('pagination') }}

                    </div>
                </div>
            </div>
        </section>
        {{-- /Found Cars --}}
    </main>
</x-app-layout>

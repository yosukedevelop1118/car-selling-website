    {{-- Find a car form --}}
    <section class="find-a-car">
      <div class="container">
        {{-- {{ $data() }} --}}
        <form
          action="{{ route('car.search') }}"
          method="GET"
          class="find-a-car-form card flex p-medium"
        >
          <div class="find-a-car-inputs">
            <div>
              <x-maker-select />
            </div>
            <div>
              <x-model-select />
            </div>
            <div>
              <x-state-select />
            </div>
            <div>
              <x-city-select />
            </div>
            <div>
              <x-car-type-select />
            </div>
            <div>
              <input
                type="number"
                placeholder="Year From"
                name="year_from"
                min="1980"
                max="{{ now()->year }}"
                step="1"
                inputmode="numeric"
                />
            </div>
            <div>
              <input
                type="number"
                placeholder="Year To"
                name="year_to"
                min="1980"
                max="{{ now()->year }}"
                step="1"
                inputmode="numeric"
                />
            </div>
            <div>
              <input
                  type="number"
                  name="price_from"
                  placeholder="Price From"
                  min="0"
                  step="1"
                  inputmode="numeric"
                />
            </div>
            <div>
              <input
                  type="number"
                  name="price_to"
                  placeholder="Price To"
                  min="0"
                  step="1"
                  inputmode="numeric"
                />
            </div>
            <div>
              <x-fuel-type-select />
            </div>
          </div>
          <div>
            <button type="button" class="btn btn-find-a-car-reset">
              Reset
            </button>
            <button class="btn btn-primary btn-find-a-car-submit">
              Search
            </button>
          </div>
        </form>
      </div>
    </section>
    {{-- Find a car form --}}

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
              <select id="makerSelect" name="maker_id">
                <option value="">Maker</option>
              </select>
            </div>
            <div>
              <select id="modelSelect" name="model_id">
                <option value="" style="display: block">Model</option>
              </select>
            </div>
            <div>
              <select id="stateSelect" name="state_id">
                <option value="">State/Region</option>
              </select>
            </div>
            <div>
              <select id="citySelect" name="city_id">
                <option value="">City</option>
              </select>
            </div>
            <div>
              <select name="car_type_id">
                <option value="">Type</option>
              </select>
            </div>
            <div>
              <input type="number" placeholder="Year From" name="year_from" />
            </div>
            <div>
              <input type="number" placeholder="Year To" name="year_to" />
            </div>
            <div>
              <input type="number" placeholder="Price From" />
            </div>
            <div>
              <input type="number" placeholder="Price To" />
            </div>
            <div>
              <select>
                <option value="">Fuel Type</option>
                <option value="2">Diesel</option>
                <option value="3">Electric</option>
                <option value="1">Gasoline</option>
                <option value="4">Hybrid</option>
              </select>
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

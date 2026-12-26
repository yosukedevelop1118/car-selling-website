<x-app-layout title="Home Page">
  {{-- Home Slider --}}
  <section class="hero-slider">
    {{-- Carousel wrapper --}}
    <div class="hero-slides">
      {{-- item 1 --}}
      <div class="hero-slide">
        <div class="container">
          <div class="slide-content">
            <h1 class="hero-slider-title">
              Buy <strong>The Best Cars</strong> <br />
              in your region
            </h1>
            <div class="hero-slide-content">
              <p>
                Use powerful search tool to find your desired cars based on
                multiple search criteria: Maker, Model, Year, Price Range, Car
                Type, etc...
              </p>
              <a
                  href="{{ route('car.search') }}"
                  class="btn btn-hero-slider"
                  style="display: inline-block; text-decoration: none;"
              >
                  Find the car
              </a>
            </div>
          </div>
          <div class="slide-image">
            <img src="/img/car-png-39071.png" alt="" class="img-responsive" />
          </div>
        </div>
      </div>
      
      {{-- item 2 --}}
      <div class="hero-slide">
        <div class="flex container">
          <div class="slide-content">
            <h2 class="hero-slider-title">
              Do you want to<br />
              <strong>sell your car?</strong>
            </h2>
            <div class="hero-slider-content">
              <p>
                Submit your car in our user friendly interface, describe it,
                upload photos and the perfect buyer will find it...
              </p>

              <a
                  href="{{ route('car.create') }}"
                  class="btn btn-hero-slider"
                  style="display: inline-block; text-decoration: none;"
              >
                  Add Your Car
              </a>
            </div>
          </div>
          <div class="slide-image">
            <img src="/img/car-png-39071.png" alt="" class="img-responsive" />
          </div>
        </div>
      </div>
      <button type="button" class="hero-slide-prev">
        <svg
          style="width: 18px"
          aria-hidden="true"
          xmlns="http://www.3.org/2000/svg"
          fill="none"
          viewBox="0 0 6 10"
        >
          <path
            stroke="currentColor"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M5 1 1 5l4 4"
          />
        </svg>
        <span class="sr-only">Previous</span>
      </button>
      <button type="button" class="hero-slide-next">
        <svg
          style="width: 18px"
          aria-hidden="true"
          xmlns="http://www.3.org/2000/svg"
          fill="none"
          viewBox="0 0 6 10"
        >
          <path
            stroke="currentColor"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="m1 9 4-4-4-4"
          />
        </svg>
        <span class="sr-only">Next</span>
      </button>
    </div>
  </section>
  {{-- Home Slider --}}

  <main>
    <x-search-form />


    {{-- New Cars --}}
    <section>
      <div class="container">
        <h2>Latest Added Cars</h2>
        @if ($cars->isEmpty())
            <p class="text-center">
                There are no cars yet.
            </p>
        @else
            <div class="car-items-listing">
                @foreach ($cars as $car)
                    <x-car-item :$car :isInWatchlist="$car->is_in_watchlist" />
                @endforeach
            </div>
        @endif
      </div>
    </section>
    {{-- New Cars --}}
  </main>
</x-app-layout>
<x-app-layout>
    <main>
        <div class="container">
            <h1 class="car-details-page-title">{{ $car->maker->name }} {{ $car->model->name }} - {{ $car->year }}</h1>
            <div class="car-details-region">{{ $car->city->name }} - {{ $car->published_at }}</div>

            <div class="car-details-content">
                <div class="car-images-and-description">
                    <div class="car-images-carousel">
                        <div class="car-image-wrapper">
                            <img
                                {{-- src="/img/cars/Lexus-RX200t-2016/1.jpeg" --}}
                                {{-- src="{{ $car->primaryImage->image_path }}" --}}
                                src="{{ $car->primaryImage?->image_path ?? '/img/car-png-39071.png' }}"                                alt=""
                                class="car-active-image"
                                id="activeImage"
                            />
                        </div>

                        <div class="car-image-thumbnails">
                            {{-- @for ($i = 1; $i <= 7; $i++)
                                <img
                                    src="/img/cars/Lexus-RX200t-2016/{{ $i }}.jpeg"
                                    alt=""
                                />
                            @endfor --}}
                            @foreach($car->images as $image)
                             <img src="{{ $image->image_path }}" alt="">
                            @endforeach
                        </div>

                        <button class="carousel-button prev-button" id="prevButton">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                style="width: 64px"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15.75 19.5 8.25 12l7.5-7.5"
                                />
                            </svg>
                        </button>

                        <button class="carousel-button next-button" id="nextButton">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                style="width: 64px"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m8.25 4.5 7.5 7.5-7.5 7.5"
                                />
                            </svg>
                        </button>
                    </div>

                    <div class="card car-detailed-description">
                        <h2 class="car-details-title">Detailed Description</h2>
                        {!! $car->description !!}
                    </div>

                    <div class="card car-detailed-description">
                        <h2 class="car-details-title">Car Specifications</h2>

                        <ul class="car-specifications">
                            {{-- @foreach ($car->features->getAttributes() as $feature => $available)
                                @if ($feature === 'car_id')
                                    @continue
                                @endif

                            @endforeach --}}
                            <x-car-specification :value="$car->features->abs" >
                                ABS
                            </x-car-specification>
                            <x-car-specification :value="$car->features->air_conditioning" >
                                Air Conditioning
                            </x-car-specification>
                            <x-car-specification :value="$car->features->power_windows" >
                                Power Windows
                            </x-car-specification>
                            <x-car-specification :value="$car->features->power_door_locks" >
                                Power Door Locks
                            </x-car-specification>
                            <x-car-specification :value="$car->features->bluetooth_connectivity" >
                                Bluetooth Connectivity
                            </x-car-specification>
                            <x-car-specification :value="$car->features->remote_start" >
                                Remote Start
                            </x-car-specification>
                            <x-car-specification :value="$car->features->gps_navigation" >
                                GPS Navigation System
                            </x-car-specification>
                            <x-car-specification :value="$car->features->heated_seats" >
                                Heated Seats
                            </x-car-specification>
                            <x-car-specification :value="$car->features->climate_control" >
                                Climate Control
                            </x-car-specification>
                            <x-car-specification :value="$car->features->rear_parking_sensors" >
                                Rear Parking Sensors
                            </x-car-specification>
                            <x-car-specification :value="$car->features->leather_seats" >
                                Leather Seats
                            </x-car-specification>
                        </ul>
                    </div>
                </div>

                <div class="car-details card">
                    <div class="flex items-center justify-between">
                        <p class="car-details-price">{{ format_price($car->price) }}</p>

                        <x-favourite-button
                        :$car
                        :isInWatchlist="$car->is_in_watchlist"
                        :size="20"
                        />
                    </div>

                    <hr />

                    <table class="car-details-table">
                        <tbody>
                        <tr>
                            <th>Maker</th>
                            <td>{{ $car->maker->name }}</td>
                        </tr>
                        <tr>
                            <th>Model</th>
                            <td>{{ $car->model->name }}</td>
                        </tr>
                        <tr>
                            <th>Year</th>
                            <td>{{ $car->year }}</td>
                        </tr>
                        <tr>
                            <th>Vin</th>
                            <td>{{ $car->vin }}</td>
                        </tr>
                        <tr>
                            <th>Mileage</th>
                            <td>{{ $car->mileage }}</td>
                        </tr>
                        <tr>
                            <th>Car Type</th>
                            <td>{{ $car->carType->name }}</td>
                        </tr>
                        <tr>
                            <th>Fuel Type</th>
                            <td>{{ $car->fuelType->name }}</td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td>{{ $car->address }}</td>
                        </tr>
                        </tbody>
                    </table>

                    <hr />

                    <div class="flex gap-1 my-medium">
                        <img
                            src="/img/avatar.png"
                            alt=""
                            class="car-details-owner-image"
                        />
                        <div>
                            <h3 class="car-details-owner">{{ $car->owner->name }}</h3>
                            <div class="text-muted">{{ $car->owner->cars()->count() }} cars</div>
                        </div>
                    </div>

                    {{-- <a href="tel:{{\Illuminate\Support\Str::mask($car->phone, '*', -3)}}" class="car-details-phone"></a> --}}
                    <button
                        type="button"
                        class="car-details-phone"
                        data-phone-url="{{ route('car.phone', $car) }}"
                        style="background: transparent; color: inherit; cursor: pointer; font: inherit; width: 100%;"
                        >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            style="width: 16px"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"
                            />
                        </svg>

                        <span data-phone-text>
                            {{ \Illuminate\Support\Str::mask($car->phone, '*', -3) }}
                        </span>
                        <span class="car-details-phone-view" data-phone-view>
                            view full number
                        </span>
                    </button>
                    {{-- </a> --}}
                </div>
            </div>
        </div>
        <script>
            document.querySelector('[data-phone-url]')?.addEventListener('click', async function () {
                if (this.dataset.phone) {
                    window.location.href = 'tel:' + this.dataset.phone;
                    return;
                }

                this.disabled = true;

                try {
                    const response = await fetch(this.dataset.phoneUrl, {
                        headers: {
                            Accept: 'application/json',
                        },
                    });

                    if (!response.ok) {
                        throw new Error('Phone number could not be loaded');
                    }

                    const data = await response.json();

                    this.dataset.phone = data.phone;
                    this.querySelector('[data-phone-text]').textContent = data.phone;
                    this.querySelector('[data-phone-view]')?.remove();
                } catch (error) {
                    this.querySelector('[data-phone-view]').textContent = 'try again';
                } finally {
                    this.disabled = false;
                }
            });
        </script>
    </main>
</x-app-layout>

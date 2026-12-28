@props(['car', 'isInWatchlist' => false])
<div class="car-item card">
    <a href="{{ route('car.show', $car) }}">
        <img
        {{-- src="/img/cars/Lexus-RX200t-2016/1.jpeg" --}}
        src="{{ $car->primaryImage?->image_path ?? '/img/car-png-39071.png' }}"        alt=""
        class="car-item-img rounded-t"
        />
    </a>
    <div class="p-medium">
        <div class="flex items-center justify-between">
            <small class="m-0 text-muted">{{ $car->city->name }}</small>
            <x-favourite-button :$car :$isInWatchlist />
        </div>
        <h2 class="car-item-title">{{ $car->year }} - {{ $car->maker->name }} {{ $car->model->name }}</h2>
        <p class="car-item-price">{{ format_price($car->price) }}</p>
        <hr />
        <p class="m-0">
            <span class="car-item-badge">{{ $car->carType->name }}</span>
            <span class="car-item-badge">{{ $car->fuelType->name }}</span>
        </p>
    </div>
</div>

<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
class CarController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Car::class);

        $cars = $request->user()
        ->cars()
        ->with(['primaryImage', 'maker', 'model'])
        ->orderBy('created_at', 'desc')
        ->paginate(5)
        // ->withPath('/user/cars')
        // ->appends(['sort' => 'price'])
        // ->withQueryString()
        ->fragment('cars')
        ;

        return view('car.index', ['cars' => $cars]);
    }

    public function create()
    {
        $this->authorize('create', Car::class);

        $features = [
            'abs' => 'ABS',
            'air_conditioning' => 'Air Conditioning',
            'power_windows' => 'Power Windows',
            'power_door_locks' => 'Power Door Locks',
            // 'cruise_control' => 'Cruise Control',
            'bluetooth_connectivity' => 'Bluetooth Connectivity',
            'remote_start' => 'Remote Start',
            'gps_navigation' => 'GPS Navigation',
            'heated_seats' => 'Heated Seats',
            'climate_control' => 'Climate Control',
            'rear_parking_sensors' => 'Rear Parking Sensors',
            'leather_seats' => 'Leather Seats',
        ];

        [$featuresLeft, $featuresRight] = array_chunk($features, 6, true);

        return view('car.create', [
            'featuresLeft' => $featuresLeft,
            'featuresRight' => $featuresRight,
        ]);
    }

    public function store(StoreCarRequest $request)
    {
        $car = Car::create([
            'maker_id' => $request->integer('maker_id'),
            'model_id' => $request->integer('model_id'),
            'year' => $request->integer('year'),
            'price' => $request->integer('price'),
            'vin' => $request->input('vin'),
            'mileage' => $request->integer('mileage'),
            'car_type_id' => $request->integer('car_type_id'),
            'fuel_type_id' => $request->integer('fuel_type_id'),
            'user_id' => $request->user()->id,
            'city_id' => $request->integer('city_id'),
            'address' => $request->input('address'),
            'phone' => $request->input('phone'),
            'description' => $request->input('description'),
            'published_at' => $request->boolean('published') ? now() : null,
        ]);

        $featureKeys = [
            'abs', 'air_conditioning', 'power_windows', 'power_door_locks',
            // 'cruise_control', 
            'bluetooth_connectivity', 'remote_start',
            'gps_navigation', 'heated_seats', 'climate_control',
            'rear_parking_sensors', 'leather_seats',
        ];

        $features = [];
        foreach ($featureKeys as $key) {
            $features[$key] = $request->boolean("features.$key");
        }

        $car->features()->create($features);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store("cars/{$car->id}", 'public');

                $car->images()->create([
                    'image_path' => '/storage/' . $path,
                    'position' => $index + 1,
                ]);
            }
        }

        return redirect()->route('car.index')
            ->with('success', 'Car was created successfully');
    }


    public function show(Car $car)
    {
        if (Gate::denies('view', $car)) {
            abort(404);
        }

        $car->is_in_watchlist = $car->favouredUsers()
            ->where('users.id', auth()->id())
            ->exists();

        return view('car.show', ['car' => $car]);
    }

    public function edit(Car $car)
    {
        $this->authorize('update', $car);

        $car->load(['features', 'city']);

        $features = [
            'abs' => 'ABS',
            'air_conditioning' => 'Air Conditioning',
            'power_windows' => 'Power Windows',
            'power_door_locks' => 'Power Door Locks',
            // 'cruise_control' => 'Cruise Control',
            'bluetooth_connectivity' => 'Bluetooth Connectivity',
            'remote_start' => 'Remote Start',
            'gps_navigation' => 'GPS Navigation',
            'heated_seats' => 'Heated Seats',
            'climate_control' => 'Climate Control',
            'rear_parking_sensors' => 'Rear Parking Sensors',
            'leather_seats' => 'Leather Seats',
        ];

        [$featuresLeft, $featuresRight] = array_chunk($features, 6, true);

        return view('car.edit', compact('car', 'featuresLeft', 'featuresRight'));
    }

    public function update(UpdateCarRequest $request, Car $car)
    {
        $this->authorize('update', $car);

        $data = $request->validated();

        $features = [];
        foreach ([
            'abs', 'air_conditioning', 'power_windows', 'power_door_locks',
            // 'cruise_control', 
            'bluetooth_connectivity', 'remote_start',
            'gps_navigation', 'heated_seats', 'climate_control',
            'rear_parking_sensors', 'leather_seats',
        ] as $key) {
            $features[$key] = $request->boolean("features.$key");
        }

        unset($data['state_id'], $data['features'], $data['images'], $data['published']);

        $data['published_at'] = $request->boolean('published')
            ? ($car->published_at ?? now())
            : null;

        $car->update($data);
        $car->features()->updateOrCreate([], $features);

        return redirect()->route('car.index')
            ->with('success', 'Car updated successfully');
    }

    public function destroy(Car $car)
    {
        $this->authorize('delete', $car);

        $car->delete();

        return redirect()->route('car.index')
            ->with('success', 'Car deleted successfully');
    }

    public function search(Request $request)
    {
        $query = Car::select('cars.*')
            ->where('published_at', '<', now())
            ->with(['primaryImage', 'city', 'maker', 'model', 'carType', 'fuelType'])
            ->withExists([
                'favouredUsers as is_in_watchlist' => fn ($query) =>
                    $query->where('users.id', auth()->id()),
            ])
            ->when($request->filled('maker_id'), fn ($q) => $q->where('maker_id', $request->integer('maker_id')))
            ->when($request->filled('model_id'), fn ($q) => $q->where('model_id', $request->integer('model_id')))
            ->when($request->filled('car_type_id'), fn ($q) => $q->where('car_type_id', $request->integer('car_type_id')))
            ->when($request->filled('fuel_type_id'), fn ($q) => $q->where('fuel_type_id', $request->integer('fuel_type_id')))
            ->when($request->filled('city_id'), fn ($q) => $q->where('city_id', $request->integer('city_id')))
            ->when($request->filled('state_id'), fn ($q) => $q->whereHas('city', fn ($cityQuery) => $cityQuery->where('state_id', $request->integer('state_id'))))
            ->when($request->filled('year_from'), fn ($q) => $q->where('year', '>=', $request->integer('year_from')))
            ->when($request->filled('year_to'), fn ($q) => $q->where('year', '<=', $request->integer('year_to')))
            ->when($request->filled('price_from'), fn ($q) => $q->where('price', '>=', $request->integer('price_from')))
            ->when($request->filled('price_to'), fn ($q) => $q->where('price', '<=', $request->integer('price_to')))
            ->when($request->filled('mileage'), fn ($q) => $q->where('mileage', '<=', $request->integer('mileage')))
            ->when($request->input('sort') === 'price', fn ($q) => $q->orderBy('price', 'asc'))
            ->when($request->input('sort') === '-price', fn ($q) => $q->orderBy('price', 'desc'))
            ->when(! in_array($request->input('sort'), ['price', '-price'], true), fn ($q) => $q->orderBy('published_at', 'desc'))
            ;

        $cars = $query->paginate(15)->withQueryString();

        return view('car.search', ['cars' => $cars]);
    }

    public function watchlist(Request $request)
    {
        $cars = $request->user()
           ->favouriteCars()
           ->with(['primaryImage', 'city', 'maker', 'model', 'carType', 'fuelType'])
           ->paginate(15);

        return view('car.watchlist', ['cars' => $cars]);
    }


    public function images(Car $car)
    {
        $this->authorize('update', $car);

        $car->load(['images' => fn ($query) => $query->orderBy('position')]);

        return view('car.images', compact('car'));
    }

    public function storeImages(Request $request, Car $car)
    {
        $this->authorize('update', $car);

        $request->validate([
            'images' => ['required', 'array'],
            'images.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ], [
            'images.required' => '画像を選んでください',
            'images.*.image' => '画像ファイルを選んでください',
            'images.*.mimes' => ':values形式の画像を選んでください',
            'images.*.max' => '画像は:maxキロバイト以内にしてください',
        ]);

        $position = (int) $car->images()->max('position');

        foreach ($request->file('images') as $image) {
            $path = $image->store("cars/{$car->id}", 'public');

            $car->images()->create([
                'image_path' => '/storage/' . $path,
                'position' => ++$position,
            ]);
        }

        return redirect()->route('car.images', $car)
            ->with('success', 'Images added successfully');
    }

    public function updateImagePositions(Request $request, Car $car)
    {
        $this->authorize('update', $car);

        $data = $request->validate([
            'positions' => ['required', 'array'],
            'positions.*' => ['required', 'integer', 'min:1'],
        ]);

        foreach ($data['positions'] as $imageId => $position) {
            $car->images()->whereKey($imageId)->update(['position' => $position]);
        }

        return redirect()->route('car.images', $car)
            ->with('success', 'Image positions updated successfully');
    }

    public function destroyImage(Car $car, int $image)
    {
        $this->authorize('update', $car);

        $carImage = $car->images()->findOrFail($image);

        if (str_starts_with($carImage->image_path, '/storage/')) {
            Storage::disk('public')->delete(
                str_replace('/storage/', '', $carImage->image_path)
            );
        }

        $carImage->delete();

        $car->images()->orderBy('position')->get()
            ->each(fn ($item, $index) => $item->update(['position' => $index + 1]));

        return redirect()->route('car.images', $car)
            ->with('success', 'Image deleted successfully');
    }

    public function toggleWatchlist(Request $request, Car $car)
    {
        if (Gate::denies('view', $car)) {
            abort(404);
        }

        $result = $request->user()
            ->favouriteCars()
            ->toggle($car->id);

        $added = ! empty($result['attached']);

        return back()->with(
            'success',
            $added
                ? 'Car added to your favourite cars'
                : 'Car removed from your favourite cars'
        );
    }

    public function phone(Car $car)
    {
        if (Gate::denies('view', $car)) {
            abort(404);
        }

        return response()->json([
            'phone' => $car->phone,
        ]);
    }

}

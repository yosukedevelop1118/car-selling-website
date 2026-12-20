<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\User;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = User::find(2)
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
        return view('car.create');
    }

    public function store()
    {
        //
    }

    public function show(Car $car)
    {
        return view('car.show', ['car' => $car]);
    }

    public function edit(Car $car)
    {
        return view('car.edit');
    }

    public function update(Request $request, Car $car)
    {
        //
    }

    public function destroy(Car $car)
    {
        //
    }

public function search(Request $request)
{
    $query = Car::select('cars.*')
        ->where('published_at', '<', now())
        ->with(['primaryImage', 'city', 'maker', 'model', 'carType', 'fuelType'])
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
    public function watchlist()
    {
        $cars = User::find(4)
           ->favouriteCars()
           ->with(['primaryImage', 'city', 'maker', 'model', 'carType', 'fuelType'])
           ->paginate(15);

        return view('car.watchlist', ['cars' => $cars]);
    }
}

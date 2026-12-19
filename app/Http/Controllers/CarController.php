<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\User;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = User::find(5)
        ->cars()
        ->with(['primaryImage', 'maker', 'model'])
        ->orderBy('created_at', 'desc')
        ->get();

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

    public function search()
    {
        $query = Car::where('published_at', '<', now())
        ->with(['primaryImage', 'city', 'maker', 'model', 'carType', 'fuelType'])
        ->orderBy('published_at', 'desc');

        $carCount = $query->count();

        $cars = $query->limit(30)->get();

        return view('car.search', ['cars' => $cars, 'carCount' => $carCount]);
    }

    public function watchlist()
    {
        $cars = User::find(4)
           ->favouriteCars()
           ->with(['primaryImage', 'city', 'maker', 'model', 'carType', 'fuelType'])
           ->get();

        return view('car.watchlist', ['cars' => $cars]);
    }
}

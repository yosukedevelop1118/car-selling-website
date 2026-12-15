<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        return view('car.index');
    }

    public function create()
    {
        return view('car.create');
    }

    public function store()
    {
        //
    }

    public function show()
    {
        return view('car.show');
    }

    public function edit()
    {
        return view('car.edit');
    }

    public function update()
    {
        //
    }

    public function destroy()
    {
        //
    }

    public function search()
    {
        return view('car.search');
    }
}

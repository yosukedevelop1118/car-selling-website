<x-app-layout>
    <main>
        <div class="container-small">
            <h1 class="car-details-page-title">Edit car</h1>

            <p>
                <a href="{{ route('car.images', $car) }}">
                    Manage your images from here
                </a>
            </p>

            <form
                action="{{ route('car.update', $car) }}"
                method="POST"
                class="card add-new-car-form"
            >
                @csrf
                @method('PUT')

                <div class="form-content">
                    <div class="form-details">
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>Maker</label>
                                    <x-maker-select :selected-value="old('maker_id', $car->maker_id)" />
                                    @error('maker_id')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Model</label>
                                    <x-model-select :selected-value="old('model_id', $car->model_id)" />
                                    @error('model_id')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Year</label>
                                    <select name="year">
                                        <option value="">Year</option>
                                        @for ($year = now()->year; $year >= 1990; $year--)
                                            <option value="{{ $year }}" @selected(old('year', $car->year) == $year)>{{ $year }}</option>
                                        @endfor
                                    </select>
                                    @error('year')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Car Type</label>
                            <div class="row">
                                <x-car-type-select :selected-value="old('car_type_id', $car->car_type_id)" />
                            </div>
                            @error('car_type_id')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>Price</label>
                                    <input type="number" placeholder="Price" name="price" value="{{ old('price', $car->price) }}"/>
                                    @error('price')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Vin Code</label>
                                    <input placeholder="Vin Code" name="vin" value="{{ old('vin', $car->vin) }}"/>
                                    @error('vin')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Mileage (ml)</label>
                                    <input placeholder="Mileage" name="mileage" value="{{ old('mileage', $car->mileage) }}"/>
                                    @error('mileage')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Fuel Type</label>
                            <div class="row">
                                <x-fuel-type-select :selected-value="old('fuel_type_id', $car->fuel_type_id)" />
                            </div>
                            @error('fuel_type_id')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>State/Region</label>
                                    <x-state-select :selected-value="old('state_id', $car->city?->state_id)" />
                                    @error('state_id')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>City</label>
                                    <x-city-select :selected-value="old('city_id', $car->city_id)" />
                                    @error('city_id')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>Address</label>
                                    <input placeholder="Address" name="address" value="{{ old('address', $car->address) }}"/>
                                    @error('address')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input placeholder="Phone" name="phone" value="{{ old('phone', $car->phone) }}"/>
                                    @error('phone')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <div class="col">
                                    @foreach ($featuresLeft as $name => $label)
                                        <label class="checkbox">
                                            <input type="checkbox" name="features[{{ $name }}]" value="1"
                                                @checked(old("features.$name", $car->features?->$name)) />
                                            {{ $label }}
                                        </label>
                                    @endforeach
                                </div>

                                <div class="col">
                                    @foreach ($featuresRight as $name => $label)
                                        <label class="checkbox">
                                            <input type="checkbox" name="features[{{ $name }}]" value="1"
                                                @checked(old("features.$name", $car->features?->$name)) />
                                            {{ $label }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Detailed Description</label>
                            <textarea rows="10" name="description">{{ old('description', $car->description) }}</textarea>
                            @error('description')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="checkbox">
                                <input type="checkbox" name="published" value="1"
                                    @checked(old('published', $car->published_at)) />
                                Published
                            </label>
                        </div>
                    </div>
                </div>

                <div class="p-medium" style="width: 100%">
                    <div class="flex justify-end gap-1">
                        <a href="{{ route('car.index') }}" class="btn btn-default">Cancel</a>
                        <button class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </main>
</x-app-layout>
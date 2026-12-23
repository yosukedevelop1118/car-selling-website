<x-app-layout>


    <main>
        <div class="container-small">
            <h1 class="car-details-page-title">Add new car</h1>

            <form
                action="{{ route('car.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="card add-new-car-form"
            >
            @csrf
                <div class="form-content">
                    <div class="form-details">
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>Maker</label>
                                        <x-maker-select :selected-value="old('maker_id')" />
                                    @error('maker_id')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                    {{-- <p class="error-message">This field is required</p> --}}
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Model</label>
                                        <x-model-select :selected-value="old('model_id')" />
                                    @error('model_id')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Year</label>
                                    <select  name="year">
                                        <option value="">Year</option>
                                        @for ($year = 2026; $year >= 1990; $year--)
                                            <option value="{{ $year }}"  @selected(old('year') == $year)>{{ $year }}</option>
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
                                <x-car-type-select :selected-value="old('car_type_id')" />
                            </div>
                                    @error('car_type_id')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>Price</label>
                                    <input type="number" placeholder="Price" name="price" value="{{ old('price') }}"/>
                                    @error('price')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Vin Code</label>
                                    <input placeholder="Vin Code" name="vin" value="{{ old('vin') }}"/>
                                    @error('vin')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Mileage (ml)</label>
                                    <input placeholder="Mileage" name="mileage" value="{{ old('mileage') }}"/>
                                    @error('mileage')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Fuel Type</label>
                            <div class="row">
                                <x-fuel-type-select :selected-value="old('fuel_type_id')" />
                            </div>
                                    @error('fuel_type_id')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>State/Region</label>
                                        <x-state-select :selected-value="old('state_id')" />
                                    @error('state_id')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>City</label>
                                        <x-city-select :selected-value="old('city_id')" />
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
                                    <input placeholder="Address" name="address" value="{{ old('address') }}"/>
                                    @error('address')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input placeholder="Phone" name="phone" value="{{ old('phone') }}"/>
                                    @error('address')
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
                                            <input type="checkbox" name="features[{{ $name }}]" value="1" @checked(old("features.$name")) />
                                            {{ $label }}
                                        </label>
                                    @endforeach
                                </div>

                                <div class="col">
                                    @foreach ($featuresRight as $name => $label)
                                        <label class="checkbox">
                                            <input type="checkbox" name="features[{{ $name }}]" value="1" @checked(old("features.$name")) />
                                            {{ $label }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Detailed Description</label>
                            <textarea rows="10" name="description">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                        </div>

                        <div class="form-group">
                            <label class="checkbox">
                                <input type="checkbox" name="published"  value="1"  @checked(old('published')) />
                                Published
                            </label>
                        </div>
                    </div>

                    <div class="form-images">
                        <div class="form-image-upload">
                            <div class="upload-placeholder">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.5"
                                    stroke="currentColor"
                                    style="width: 48px"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                                    />
                                </svg>
                            </div>
                            <input id="carFormImageUpload" type="file" multiple name="images[]"/>
                        </div>

                        <div id="imagePreviews" class="car-form-images"></div>
                                    @error('images.*')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                    </div>
                </div>

                <div class="p-medium" style="width: 100%">
                    <div class="flex justify-end gap-1">
                        <button type="button" class="btn btn-default">Reset</button>
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </main>
</x-app-layout>

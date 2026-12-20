<select id="car_type_select" name="car_type_id">
    <option value="">CarType</option>
    @foreach ($car_types as $car_type)
        <option value="{{ $car_type->id }}" @selected((string) $car_type->id === (string) $selectedValue)>
            {{ $car_type->name }}
        </option>
    @endforeach
</select>
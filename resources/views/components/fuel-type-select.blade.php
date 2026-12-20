<select id="fuel_type_select" name="fuel_type_id">
    <option value="">FuelType</option>
    @foreach ($fuel_types as $fuel_type)
        <option value="{{ $fuel_type->id }}" @selected((string) $fuel_type->id === (string) $selectedValue)>
            {{ $fuel_type->name }}
        </option>
    @endforeach
</select>
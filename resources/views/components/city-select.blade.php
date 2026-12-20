<select id="citySelect" name="city_id">
    <option value="" style="display: block">City</option>
    @foreach ($cities as $city)
        <option value="{{ $city->id }}" data-parent="{{ $city->state_id }}" @selected((string) $city->id === (string) $selectedValue)>
            {{ $city->name }}
        </option>
    @endforeach
</select>
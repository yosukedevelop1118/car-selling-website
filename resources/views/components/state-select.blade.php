<select id="stateSelect" name="state_id">
    <option value="">State/Region</option>
    @foreach ($states as $state)
        <option value="{{ $state->id }}" @selected((string) $state->id === (string) $selectedValue)>
            {{ $state->name }}
        </option>
    @endforeach
</select>
<x-app-layout>
    <main>
        <div class="container-small">
            <h1 class="car-details-page-title">Car images</h1>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('car.images.positions', $car) }}" method="POST" class="card">
                @csrf
                @method('PUT')

                @forelse ($car->images as $image)
                    <div class="form-group">
                        <img src="{{ $image->image_path }}" alt="" style="max-width: 240px; display: block;">
                        <label>
                            Position
                            <input type="number" min="1"
                                   name="positions[{{ $image->id }}]"
                                   value="{{ $image->position }}">
                        </label>
                    </div>
                @empty
                    <p>No images yet.</p>
                @endforelse

                @if ($car->images->isNotEmpty())
                    <button class="btn btn-primary">Save positions</button>
                @endif
            </form>

            @foreach ($car->images as $image)
                <form action="{{ route('car.images.destroy', [$car, $image]) }}" method="POST"
                      onsubmit="return confirm('Delete this image?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-default">
                        Delete image {{ $image->position }}
                    </button>
                </form>
            @endforeach

            <form action="{{ route('car.images.store', $car) }}" method="POST"
                  enctype="multipart/form-data" class="card">
                @csrf
                <div class="form-group">
                    <label>Add images</label>
                    <input type="file" name="images[]" multiple>
                    @error('images.*')
                        <div class="text-error">{{ $message }}</div>
                    @enderror
                </div>
                <button class="btn btn-primary">Add images</button>
            </form>

            <a href="{{ route('car.index') }}">Back to My Cars</a>
        </div>
    </main>
</x-app-layout>
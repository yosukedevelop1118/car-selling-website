<x-app-layout title="Profile">
    <main>
        <div class="container">
            <h1 class="car-details-page-title">Profile</h1>

            <div class="card p-medium">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="mb-medium" for="name">Name</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                        />
                        @error('name')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="mb-medium" for="email">Email</label>
                        <input
                            id="email"
                            type="email"
                            value="{{ $user->email }}"
                            readonly
                        />
                    </div>

                    <div class="form-group">
                        <label class="mb-medium" for="phone">Phone</label>
                        <input
                            id="phone"
                            type="tel"
                            name="phone"
                            value="{{ old('phone', $user->phone) }}"
                            placeholder="08012345678"
                        />
                        @error('phone')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update Profile
                    </button>
                </form>
            </div>
        </div>
    </main>
</x-app-layout>
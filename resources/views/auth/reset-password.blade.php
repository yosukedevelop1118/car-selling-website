<x-guest-layout title="Reset Password" bodyClass="page-login">
    <h1 class="auth-page-title">Reset Password</h1>

    <form action="{{ route('password.update') }}" method="post">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}" />

        <div class="form-group">
            <input
                type="email"
                name="email"
                placeholder="Your Email"
                value="{{ old('email', $email) }}"
            />
            @error('email')
                <div class="text-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <input
                type="password"
                name="password"
                placeholder="New Password"
            />
            @error('password')
                <div class="text-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <input
                type="password"
                name="password_confirmation"
                placeholder="Repeat New Password"
            />
        </div>

        <button class="btn btn-primary btn-login w-full">
            Reset Password
        </button>
    </form>

    <x-slot:footerLink>
        Remember your password? -
        <a href="{{ route('login') }}">Click here to login</a>
    </x-slot:footerLink>
</x-guest-layout>
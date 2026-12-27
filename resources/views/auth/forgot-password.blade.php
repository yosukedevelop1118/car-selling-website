<x-guest-layout title="Forgot Password" bodyClass="page-login">
    <h1 class="auth-page-title">Forgot Password</h1>

    <p>
        Enter your email address and we will send you a password reset link.
    </p>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <form action="{{ route('password.email') }}" method="post">
        @csrf

        <div class="form-group">
            <input
                type="email"
                name="email"
                placeholder="Your Email"
                value="{{ old('email') }}"
            />
            @error('email')
                <div class="text-error">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary btn-login w-full">
            Send Password Reset Link
        </button>
    </form>

    <x-slot:footerLink>
        Remember your password? -
        <a href="{{ route('login') }}">Click here to login</a>
    </x-slot:footerLink>
</x-guest-layout>
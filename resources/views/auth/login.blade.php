<x-guest-layout title="Login" bodyClass="page-login">
    <h1 class="auth-page-title">Login</h1>

<form action="{{ route('login.store') }}" method="post">
    @csrf
    <div class="form-group">
        <input type="email" name="email" placeholder="Your Email" value="{{ old('email') }}" />
        @error('email')<div class="text-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <input type="password" name="password" placeholder="Your Password" />
        @error('password')<div class="text-error">{{ $message }}</div>@enderror
    </div>
    <button class="btn btn-primary btn-login w-full">Login</button>
</form>

    <x-slot:footerLink>
        Don't have an account? -
        <a href="{{ route('signup') }}"> Click here to signup </a>
    </x-slot:footerLink>

</x-guest-layout>

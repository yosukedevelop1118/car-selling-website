<x-app-layout title="Verify Email">
    <main>
        <div class="container-small">
            <h1 class="auth-page-title">Verify Your Email</h1>

            <p>
                We have sent a verification link to your email address.
                Please open the link to complete your registration.
            </p>

            @if (session('status'))
                <p>{{ session('status') }}</p>
            @endif

            <form action="{{ route('verification.send') }}" method="post">
                @csrf
                <button class="btn btn-primary">
                    Resend Verification Email
                </button>
            </form>
        </div>
    </main>
</x-app-layout>
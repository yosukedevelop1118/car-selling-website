<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;
use Throwable;

class SocialLoginController extends Controller
{
    private const PROVIDERS = [
        'google' => 'google_id',
        'github' => 'github_id',
    ];

    public function redirect(string $provider): RedirectResponse
    {
        abort_unless(array_key_exists($provider, self::PROVIDERS), 404);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(Request $request, string $provider): RedirectResponse
    {
        abort_unless(array_key_exists($provider, self::PROVIDERS), 404);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (Throwable) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Social login failed. Please try again.',
                ]);
        }

        $column = self::PROVIDERS[$provider];
        $providerId = (string) $socialUser->getId();
        $email = $socialUser->getEmail();

        if (blank($providerId) || blank($email)) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'We could not get your email address from the provider.',
                ]);
        }

        $emailVerified = $provider === 'google'
            ? filter_var(
                $socialUser->getRaw()['email_verified'] ?? false,
                FILTER_VALIDATE_BOOL
            )
            : true;

        if (! $emailVerified) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Your email address is not verified by the provider.',
                ]);
        }

        $user = User::where($column, $providerId)->first();

        if (! $user) {
            $user = User::where('email', $email)->first();

            if ($user && filled($user->{$column}) && $user->{$column} !== $providerId) {
                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'This email address is already linked to another account.',
                    ]);
            }

            if ($user) {
                $user->forceFill([
                    $column => $providerId,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();
            } else {
                $user = User::forceCreate([
                    'name' => $socialUser->getName()
                        ?: $socialUser->getNickname()
                        ?: Str::before($email, '@'),
                    'email' => $email,
                    $column => $providerId,
                    'password' => Hash::make(Str::random(64)),
                    'email_verified_at' => now(),
                ]);
            }
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('car.index'))
            ->with('success', 'Welcome back!');
    }
}
<x-guest-layout>
    <h1 class="sanad-auth-title">{{ __('Log in') }}</h1>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="sanad-auth-form">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" dir="ltr" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" dir="ltr" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="inline-flex items-center gap-2 text-sm">
            <input id="remember_me" type="checkbox" class="rounded border-gray-300" name="remember">
            <span>{{ __('Remember me') }}</span>
        </label>

        <x-primary-button class="sanad-auth-submit">{{ __('Log in') }}</x-primary-button>

        @if (Route::has('password.request'))
            <a class="sanad-auth-link" href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
        @endif

        @if (Route::has('register'))
            <a class="sanad-auth-secondary" href="{{ route('register') }}">{{ __('Register') }}</a>
        @endif
    </form>
</x-guest-layout>

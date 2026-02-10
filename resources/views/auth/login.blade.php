<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <h4 class="fw-bold mb-4 text-center">Log In</h4>

        <div class="mb-3">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-3">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1" type="password" name="password" required
                autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mb-3">
            <div class="form-check">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                <label for="remember_me" class="form-check-label small text-muted">
                    {{ __('Remember me') }}
                </label>
            </div>
        </div>

        <div class="d-grid gap-3 mt-4">
            <x-primary-button class="py-2">
                {{ __('Log in') }}
            </x-primary-button>

            <div class="text-center">
                <span class="small text-muted">Don't have an account?</span>
                <a class="small text-primary text-decoration-none fw-semibold" href="{{ route('register') }}">
                    {{ __('Register') }}
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>
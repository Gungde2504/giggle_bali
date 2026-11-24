<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-lg font-semibold text-ink">Masuk ke Akun Anda</h1>
        <p class="mt-1 text-sm text-subtle">Gunakan email dan kata sandi yang terdaftar untuk melanjutkan.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email" :required="true" />
            <x-text-input
                id="email"
                class="mt-1"
                type="email"
                name="email"
                :value="old('email')"
                placeholder="nama@gigglebali.test"
                required
                autofocus
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Kata Sandi" :required="true" />
            <x-text-input
                id="password"
                class="mt-1"
                type="password"
                name="password"
                placeholder="••••••••"
                required
                autocomplete="current-password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="focus-ring inline-flex items-center gap-2 rounded">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-line text-brand focus:ring-brand">
                <span class="text-sm text-subtle">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="focus-ring rounded text-sm font-medium text-brand hover:text-brand/80">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <x-primary-button class="w-full">
            Masuk
        </x-primary-button>
    </form>
</x-guest-layout>

<x-guest-split-layout>
    <div class="mb-8">
        <h1 class="text-2xl font-semibold text-ink">Masuk ke Akun Anda</h1>
        <p class="mt-1.5 text-sm text-subtle">Gunakan email dan kata sandi yang terdaftar untuk melanjutkan.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ showPassword: false }">
        @csrf
        <div class="sr-only" role="status" aria-live="polite"></div>

        <div>
            <x-input-label for="email" value="Email" :required="true" />
            <div class="group relative rounded-lg">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-subtle transition-colors duration-200 group-focus-within:text-brand">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5.5h14a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-7a1 1 0 0 1 1-1Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 6 7 5 7-5" />
                    </svg>
                </span>
                <x-text-input
                    id="email"
                    class="has-icon-left"
                    type="email"
                    name="email"
                    :value="old('email')"
                    placeholder="nama@gigglebali.test"
                    required
                    autofocus
                    autocomplete="username"
                />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Kata Sandi" :required="true" />
            <div class="group relative rounded-lg">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-subtle transition-colors duration-200 group-focus-within:text-brand">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" class="h-4 w-4">
                        <rect x="4" y="9" width="12" height="8" rx="1.5" />
                        <path stroke-linecap="round" d="M6.5 9V6.5a3.5 3.5 0 0 1 7 0V9" />
                    </svg>
                </span>
                <x-text-input
                    id="password"
                    class="has-icon-left has-icon-right"
                    type="password"
                    name="password"
                    placeholder="********"
                    required
                    autocomplete="current-password"
                    x-bind:type="showPassword ? 'text' : 'password'"
                />
                <button
                    type="button"
                    class="focus-ring absolute right-0 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center text-subtle hover:text-ink"
                    x-on:click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                >
                    <svg
                        x-show="!showPassword"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-75"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-75"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" class="h-4 w-4"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M1.5 10S4.5 4.5 10 4.5 18.5 10 18.5 10 15.5 15.5 10 15.5 1.5 10 1.5 10Z" />
                        <circle cx="10" cy="10" r="2.25" />
                    </svg>
                    <svg
                        x-show="showPassword"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-75"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-75"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" class="h-4 w-4"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l14 14M8.3 8.4a2.25 2.25 0 0 0 3.2 3.2M6.3 6.4C3.9 7.8 2.2 10 2.2 10S5.2 15.5 10.7 15.5c1.1 0 2.1-.2 3-.6M14 6.2c2.4 1.3 4.3 3.8 4.3 3.8s-.8 1.4-2.3 2.8" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="focus-ring -my-3 inline-flex items-center gap-2 rounded py-3">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-line text-brand focus:ring-brand">
                <span class="text-sm text-subtle">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="focus-ring relative -my-3 inline-flex items-center rounded py-3 text-sm font-medium text-brand-strong after:absolute after:-bottom-0.5 after:left-0 after:h-px after:w-0 after:bg-brand-strong after:transition-all after:duration-200 hover:after:w-full">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <button type="submit" class="focus-ring group relative flex w-full items-center justify-center gap-2 overflow-hidden rounded-lg bg-gradient-primary px-4 py-3 text-sm font-semibold text-white shadow-glow-sm transition-all duration-200 focus-visible:duration-[0ms] hover:-translate-y-0.5 hover:shadow-glow-md active:translate-y-0 active:scale-[0.98]">
            <span class="pointer-events-none absolute inset-y-0 -left-1/2 w-1/3 bg-white/25 blur-md transition-transform duration-700 ease-out group-hover:translate-x-[420%]" aria-hidden="true"></span>
            <span class="relative">Masuk</span>
        </button>
    </form>

    <p class="mt-6 text-left text-xs text-subtle">
        Belum punya akun? Hubungi Owner/Manager untuk dibuatkan akses.
    </p>
</x-guest-split-layout>
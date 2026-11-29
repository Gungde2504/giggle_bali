<x-guest-card-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div class="sr-only" role="status" aria-live="polite"></div>

        <div>
            <x-input-label for="email" value="Email" :required="true" />
            <div class="group relative rounded-lg transition-shadow duration-200 focus-within:shadow-glow-sm">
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
                    autocomplete="email"
                />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="focus-ring group relative flex w-full items-center justify-center gap-2 overflow-hidden rounded-lg bg-gradient-primary px-4 py-3 text-sm font-semibold text-white shadow-glow-sm transition-all duration-200 focus-visible:duration-[0ms] hover:-translate-y-0.5 hover:shadow-glow-md active:translate-y-0 active:scale-[0.98]">
            <span class="pointer-events-none absolute inset-y-0 -left-1/2 w-1/3 bg-white/25 blur-md transition-transform duration-700 ease-out group-hover:translate-x-[420%]" aria-hidden="true"></span>
            <span class="relative">Kirim Tautan Reset Kata Sandi</span>
        </button>
    </form>
</x-guest-card-layout>

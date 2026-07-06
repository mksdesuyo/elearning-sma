<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="font-display font-bold text-2xl text-slate-900 dark:text-slate-100">Selamat Datang</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Silakan masuk menggunakan akun E-Learning Anda</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-xs uppercase font-bold tracking-wider text-slate-400 dark:text-slate-500 mb-1 block" />
            <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="name@elearning.test" />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-xs uppercase font-bold tracking-wider text-slate-400 dark:text-slate-500 mb-1 block" />
            <x-text-input id="password" class="block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
        </div>

        <!-- Remember Me & Lupa Sandi -->
        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 dark:border-slate-800 text-indigo-600 bg-white dark:bg-slate-950 focus:ring-indigo-500 focus:ring-offset-slate-900" name="remember">
                <span class="ms-2 text-xs text-slate-500 dark:text-slate-400 font-medium">Ingat Saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs font-semibold text-indigo-650 dark:text-indigo-400 hover:underline" href="{{ route('password.request') }}">
                    Lupa sandi?
                </a>
            @endif
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3">
                Masuk ke Portal
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

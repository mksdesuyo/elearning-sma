<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Portal Pembelajaran SMA') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 dark:text-slate-200 bg-slate-50 dark:bg-slate-950 min-h-screen relative overflow-hidden flex flex-col justify-between">

        <!-- Subtle background texture dots -->
        <div class="absolute inset-0 pointer-events-none opacity-[0.03] dark:opacity-[0.05]" style="background-image: radial-gradient(circle, #334155 1px, transparent 1px); background-size: 28px 28px;"></div>

        <!-- Soft green accent blobs (very subtle) -->
        <div class="absolute -top-32 -left-32 w-80 h-80 rounded-full bg-emerald-400/8 blur-[90px] pointer-events-none dark:bg-emerald-500/5"></div>
        <div class="absolute -bottom-32 -right-32 w-80 h-80 rounded-full bg-teal-400/8 blur-[90px] pointer-events-none dark:bg-teal-500/5"></div>

        <!-- Navigation -->
        <header class="w-full max-w-7xl mx-auto px-6 py-6 relative z-10 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5">
                <div class="p-2 bg-emerald-600/10 dark:bg-emerald-400/10 border border-emerald-200/40 dark:border-emerald-800/30 rounded-xl">
                    <x-application-logo class="w-7 h-7 text-emerald-600 dark:text-emerald-400" />
                </div>
                <span class="font-display font-extrabold text-xl tracking-tight text-slate-900 dark:text-white">E-Learning SMA</span>
            </a>

            <div>
                @if (Route::has('login'))
                    <nav class="flex items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 transition shadow-sm hover:shadow duration-150">
                                Dashboard &rarr;
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-900 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 transition duration-150">
                                Log in
                            </a>
                        @endauth
                    </nav>
                @endif
            </div>
        </header>

        <!-- Main Hero Section -->
        <main class="w-full max-w-7xl mx-auto px-6 py-12 md:py-20 relative z-10 flex flex-col items-center justify-center grow">
            <div class="text-center max-w-3xl space-y-6">

                <h1 class="font-display font-black text-4xl sm:text-5xl md:text-6xl tracking-tight text-slate-900 dark:text-white leading-[1.1]">
                    Sistem E-Learning <br><span class="text-emerald-600 dark:text-emerald-400">SMA Islam Cikuya</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-500 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
                    Akses materi ajar, evaluasi tugas, dan kuis otomatis dalam satu dashboard terintegrasi untuk semua.
                </p>

                <div class="pt-4 flex flex-wrap justify-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-7 py-3.5 rounded-xl text-base font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 transition shadow-md hover:shadow-lg duration-150">
                            Masuk ke Dashboard Anda
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-7 py-3.5 rounded-xl text-base font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 transition shadow-md hover:shadow-lg duration-150">
                            Masuk Sekarang
                        </a>
                    @endauth
                </div>
            </div>

        </main>

        <!-- Footer -->
        <footer class="w-full max-w-7xl mx-auto px-6 py-8 relative z-10 border-t border-slate-200 dark:border-slate-800 text-center text-xs text-slate-400 dark:text-slate-500 flex flex-col sm:flex-row justify-between items-center gap-4 font-medium">
            <div>
                &copy; {{ date('Y') }} Portal Pembelajaran SMA. All rights reserved.
            </div>
            <div class="flex gap-4">
                <span>Sekolah E-Learning Platform v1.2</span>
            </div>
        </footer>
    </body>
</html>

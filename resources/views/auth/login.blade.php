{{--
    Fitur: Autentikasi
    Halaman: Login — menampilkan tombol "Masuk dengan Google" (OAuth SSO)
    Controller: Auth\GoogleAuthController
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen relative flex flex-col items-center justify-center px-4 py-12 bg-slate-50">
        {{-- Dekorasi latar halus --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-32 w-[28rem] h-[28rem] rounded-full bg-indigo-100/60 blur-3xl"></div>
            <div class="absolute -bottom-40 -left-32 w-[26rem] h-[26rem] rounded-full bg-violet-100/60 blur-3xl"></div>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 relative" :status="session('status')" />

        <div class="relative w-full max-w-md">
            <!-- App Icon -->
            <div class="flex justify-center mb-8">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center shadow-lg shadow-indigo-600/30">
                    <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
            </div>

            <!-- Card -->
            <div class="bg-white rounded-2xl border border-slate-200/70 shadow-card p-8 sm:p-10">
                <!-- Title -->
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 mb-2 text-center">
                    Sistem Manajemen Tugas Terintegrasi
                </h1>

                <!-- Subtitle -->
                <p class="text-slate-500 mb-8 text-center text-sm leading-relaxed">
                    Kelola tugas kuliahmu dengan metode Eisenhower
                </p>

                <!-- Google Sign In Button -->
                <a href="{{ route('auth.google') }}" class="inline-flex items-center justify-center w-full px-6 py-3 border border-slate-200 rounded-xl bg-white text-slate-700 font-semibold text-sm hover:bg-slate-50 hover:border-slate-300 hover:shadow-soft transition-all duration-200">
                    <svg class="w-5 h-5 mr-3" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <span>Masuk dengan Akun Kampus</span>
                </a>

                <p class="mt-6 text-center text-xs text-slate-400">
                    Login menggunakan akun Google kampus (Polinema)
                </p>
            </div>

            <!-- Copyright -->
            <p class="text-slate-400 text-sm mt-8 text-center">
                © {{ date('Y') }} Polinema
            </p>
        </div>
    </div>
</body>
</html>

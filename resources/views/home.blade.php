<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>POS App</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex flex-col items-center justify-center px-4 sm:px-6">

    <main class="w-full max-w-xl mx-auto text-center py-10 px-4 sm:px-8">

        {{-- Logo / Icon --}}
        <div class="flex justify-center mb-6">
            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-blue-600 dark:bg-blue-500 rounded-2xl flex items-center justify-center shadow-lg">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
        </div>

        {{-- Heading --}}
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-800 dark:text-gray-200 mb-3 leading-tight">
            Selamat Datang di POS App
        </h1>

        {{-- Subtitle --}}
        <p class="text-base sm:text-lg text-gray-500 dark:text-gray-400 mb-8 max-w-md mx-auto leading-relaxed">
            Sistem Point of Sale sederhana untuk mengelola transaksi toko Anda dengan mudah.
        </p>

        {{-- Buttons --}}
        @auth
        <a href="{{ url('/dashboard') }}"
            class="block w-full sm:w-auto sm:inline-block px-8 py-3.5 sm:py-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-base sm:text-lg font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
            Masuk ke Dashboard
        </a>
        @else
        <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
            <a href="{{ route('login') }}"
                class="block w-full sm:w-auto sm:inline-block px-8 py-3.5 sm:py-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-base sm:text-lg font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-center">
                Login
            </a>

            @if (Route::has('register'))
            <a href="{{ route('register') }}"
                class="block w-full sm:w-auto sm:inline-block px-8 py-3.5 sm:py-4 bg-green-600 hover:bg-green-700 active:bg-green-800 text-white text-base sm:text-lg font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-center">
                Register
            </a>
            @endif
        </div>
        @endauth

    </main>

</body>

</html>
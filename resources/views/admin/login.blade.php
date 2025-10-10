<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    @vite('resources/css/app.css') <!-- Laravel Vite + Tailwind -->
</head>

<body
    class="flex items-center justify-center w-screen h-screen bg-gradient-to-br from-gray-100 via-gray-200 to-gray-300">

    <div class="grid w-full h-full grid-cols-1 md:grid-cols-2">

        <!-- Left Side -->
        <div class="hidden md:flex bg-[#1f1f1f] items-center justify-center relative overflow-hidden">
            <!-- Glow background -->
            <div class="absolute w-[500px] h-[500px] bg-white/20 rounded-full blur-3xl"></div>

            <!-- Logo + Text -->
            <a href="{{ route('home') }}"
                class="relative z-10 flex flex-col items-center text-center transition-transform duration-500 transform hover:scale-105">
                <img src="{{ asset('assets/logo.png') }}" alt="Thermodify System Inc. Logo"
                    class="h-28 mb-6 drop-shadow-[0_10px_20px_rgba(0,0,0,0.5)]">

                <div>
                    <h1 class="text-4xl font-extrabold tracking-wide text-white drop-shadow-lg">8 Dragon's Heart
                    </h1>
                    {{-- <p class="text-sm text-[#ff9800] tracking-[0.3em] drop-shadow">SYSTEM INC.</p> --}}
                </div>
            </a>
        </div>

        <!-- Right Side -->
        <div class="relative flex items-center justify-center px-6">
            <div class="w-full max-w-md p-8 bg-white shadow-2xl rounded-2xl">

                <!-- Heading -->
                <h2 class="flex items-center justify-center gap-2 mb-6 text-3xl font-bold text-gray-800">
                    <span class="border-l-4 border-[#ff9800] pl-2"></span>
                    <span class="text-2xl drop-shadow-md">Administrator Login</span>
                </h2>

                <!-- Success Message -->
                @if (session('success'))
                    <div
                        class="p-2 mb-4 text-sm font-medium text-center text-green-700 bg-green-100 rounded shadow-inner">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Error Message -->
                @if ($errors->any())
                    <div class="p-2 mb-4 text-sm font-medium text-center text-red-700 bg-red-100 rounded shadow-inner">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label class="block mb-1 font-medium text-gray-600">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#830800] focus:ring-2 focus:ring-[#830800]/50 shadow-sm"
                            placeholder="Enter your email" required autofocus>
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block mb-1 font-medium text-gray-600">Password</label>
                        <input type="password" name="password"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#830800] focus:ring-2 focus:ring-[#830800]/50 shadow-sm"
                            placeholder="Enter your password" required>
                    </div>
                    <!-- Button -->
                    <button type="submit"
                        class="w-full bg-[#830800] text-white py-3 rounded-lg font-semibold shadow-lg transform transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_10px_20px_rgba(255,152,0,0.5)] hover:bg-[#e68900]">
                        Login
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>

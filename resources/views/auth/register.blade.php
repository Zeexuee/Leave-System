<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-orange-50 dark:bg-gray-900 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden max-w-5xl w-full flex flex-col md:flex-row">
        
        <!-- Left Side: Illustration -->
        <div class="hidden md:flex md:w-1/2 bg-orange-100 dark:bg-gray-700 items-center justify-center p-8 relative">
            <div class="absolute top-6 left-6 font-bold text-2xl text-orange-500">
                Mo>fitask.
            </div>
            <!-- Illustration Placeholder -->
            <img src="https://cdni.iconscout.com/illustration/premium/thumb/sign-up-3305945-2757113.png" 
                 alt="Register Illustration" 
                 class="max-w-full h-auto object-contain transform hover:scale-105 transition duration-500">
        </div>

        <!-- Right Side: Form -->
        <div class="w-full md:w-1/2 p-8 md:p-14 relative">
             <a href="/" class="absolute top-6 right-6 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>

            <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-2 text-center md:text-left">Create Account</h2>
            <p class="mb-8 text-gray-500 dark:text-gray-400 text-center md:text-left">Get started with your free account today.</p>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Name -->
                <div>
                     <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Full Name</label>
                     <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                        class="px-4 py-2.5 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-red-400 focus:ring focus:ring-red-200 transition duration-200 outline-none" placeholder="John Doe">
                     <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email -->
                <div>
                     <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Email</label>
                     <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                        class="px-4 py-2.5 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-red-400 focus:ring focus:ring-red-200 transition duration-200 outline-none" placeholder="you@example.com">
                     <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                     <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Password</label>
                     <input id="password" type="password" name="password" required autocomplete="new-password"
                        class="px-4 py-2.5 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-red-400 focus:ring focus:ring-red-200 transition duration-200 outline-none" placeholder="********">
                     <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div>
                     <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                     <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        class="px-4 py-2.5 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-red-400 focus:ring focus:ring-red-200 transition duration-200 outline-none" placeholder="********">
                     <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <button type="submit" class="w-full bg-red-400 hover:bg-red-500 text-white font-bold py-3 rounded-lg shadow-lg hover:shadow-xl transition duration-200 transform hover:-translate-y-0.5">
                    {{ __('Sign Up') }}
                </button>
            </form>

             <p class="mt-8 text-sm text-gray-600 dark:text-gray-400 text-center">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="font-bold text-gray-800 dark:text-white hover:underline">
                        Log In
                    </a>
            </p>
        </div>
    </div>
</body>
</html>

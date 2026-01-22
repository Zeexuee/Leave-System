<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Cuti - Verifikasi Nama</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-teal-50 to-blue-50 min-h-screen">
    <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">
        <div class="w-full max-w-md">
            <!-- Card -->
            <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
                <!-- Logo -->
                <div class="mb-8 text-center">
                    <h1 class="text-4xl font-bold text-teal-600 mb-1">HR System</h1>
                    <p class="text-gray-600 text-sm">Sistem Manajemen Cuti Joudah</p>
                </div>

                <h2 class="text-3xl font-bold text-gray-900 mb-2">Pengajuan Cuti</h2>
                <p class="text-gray-600 text-sm mb-8">Silakan masukkan nama Anda untuk melanjutkan pengajuan cuti.</p>

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-300">
                        <div class="flex gap-3">
                            <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-sm font-medium text-red-800">
                                {{ $errors->first('name') ?? $errors->first('message') }}
                            </p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('submit_leave.verify_post') }}" class="space-y-6">
                    @csrf

                    <!-- Name Input -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">
                            Nama Lengkap
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap Anda"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-colors {{ $errors->has('name') ? 'border-red-500' : '' }}"
                            required
                            autocomplete="off"
                        >
                        @if ($errors->has('name'))
                            <p class="text-xs text-red-600 mt-2">{{ $errors->first('name') }}</p>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200 flex items-center justify-center gap-2"
                    >
                        Lanjutkan
                    </button>
                </form>

                <!-- Divider -->
                <div class="my-6 relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="p-4 bg-teal-50 rounded-lg">
                    <p class="text-xs text-teal-900">
                        <span class="font-semibold">Info:</span> Masukkan nama lengkap Anda sesuai data yang terdaftar di sistem.
                    </p>
                </div>

                <!-- Footer Link -->
                <p class="text-xs text-gray-600 text-center mt-6">
                    Sudah login? <a href="{{ route('dashboard') }}" class="text-teal-600 font-semibold hover:underline">Kembali ke dashboard</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>

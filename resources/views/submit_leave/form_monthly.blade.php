<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Cuti Bulanan</title>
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
                    <p class="text-gray-600 text-sm">Cuti Bulanan</p>
                </div>

                <!-- Employee Info -->
                <div class="mb-8 p-4 bg-teal-50 rounded-lg border border-teal-200">
                    <p class="text-xs text-teal-700 font-semibold uppercase mb-2">Nama Karyawan</p>
                    <p class="text-lg font-bold text-teal-900">{{ $user->name }}</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-300">
                        <div class="flex gap-3 mb-3">
                            <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-sm font-medium text-red-800">Terdapat kesalahan:</p>
                        </div>
                        <ul class="list-disc list-inside space-y-1 ml-2">
                            @foreach ($errors->all() as $error)
                                <li class="text-sm text-red-700">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('submit_leave.monthly_store') }}" class="space-y-6">
                    @csrf

                    <!-- Quota Info -->
                    <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                        <p class="text-xs text-green-700 font-semibold uppercase mb-2">Hak Cuti Bulanan</p>
                        @php
                            $remaining = $user->leave_quota_current_month - $user->leave_quota_used_this_month;
                        @endphp
                        @if($remaining > 0)
                            <p class="text-2xl font-bold text-green-900">{{ $remaining }} Hari</p>
                            <p class="text-xs text-green-700 mt-1">Sisa cuti bulanan Anda bulan ini</p>
                        @else
                            <p class="text-2xl font-bold text-red-900">0 Hari</p>
                            <p class="text-xs text-red-700 mt-1">Kuota cuti bulanan Anda sudah habis</p>
                        @endif
                    </div>

                    <!-- Date Selection -->
                    <div>
                        <label for="leave_date" class="block text-sm font-semibold text-gray-900 mb-2">
                            Tanggal Cuti
                        </label>
                        <input 
                            type="date" 
                            id="leave_date" 
                            name="leave_date" 
                            value="{{ old('leave_date') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-colors {{ $errors->has('leave_date') ? 'border-red-500' : '' }}"
                            required
                        >
                        <p class="text-xs text-gray-500 mt-1">Pilih tanggal yang Anda inginkan untuk mengambil cuti</p>
                        @if ($errors->has('leave_date'))
                            <p class="text-xs text-red-600 mt-1">{{ $errors->first('leave_date') }}</p>
                        @endif
                    </div>

                    <!-- Info -->
                    <div class="p-4 bg-amber-50 rounded-lg border border-amber-200">
                        <div class="flex gap-2">
                            <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-xs text-amber-900">
                                Pengajuan akan langsung diproses dan biasanya disetujui dalam hitungan jam.
                            </p>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-3 pt-4">
                        <button 
                            type="submit" 
                            class="flex-1 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200"
                        >
                            Ajukan Cuti
                        </button>

                        <a 
                            href="{{ route('submit_leave.type_selection') }}"
                            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold py-3 px-4 rounded-lg transition-colors text-center"
                        >
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

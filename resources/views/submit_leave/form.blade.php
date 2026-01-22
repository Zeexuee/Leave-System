<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Cuti - Form</title>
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
                    <p class="text-gray-600 text-sm">Pengajuan Cuti Khusus</p>
                </div>

                <!-- Employee Info -->
                <div class="mb-8 p-4 bg-teal-50 rounded-lg border border-teal-200">
                    <p class="text-xs text-teal-700 font-semibold uppercase mb-2">Nama Karyawan</p>
                    <p class="text-lg font-bold text-teal-900">{{ $user->name }}</p>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mb-2 text-center">Pengajuan Cuti Khusus</h2>
                <p class="text-gray-600 text-sm mb-8 text-center">Isi formulir dengan lengkap dan akurat. Pengajuan Anda akan ditinjau oleh admin dalam waktu 1-2 hari kerja.</p>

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

                <form method="POST" action="{{ route('submit_leave.store') }}" class="space-y-6">
                    @csrf

                    <!-- Hidden field for leave type -->
                    <input type="hidden" name="leave_type" value="additional">

                    <!-- Date Range -->
                    <div class="space-y-4">
                        <div>
                            <label for="start_date" class="block text-sm font-semibold text-gray-900 mb-2">
                                Tanggal Mulai Cuti
                            </label>
                            <input 
                                type="date" 
                                id="start_date" 
                                name="start_date" 
                                value="{{ old('start_date') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-colors {{ $errors->has('start_date') ? 'border-red-500' : '' }}"
                                required
                                onchange="calculateDays()"
                            >
                            @if ($errors->has('start_date'))
                                <p class="text-xs text-red-600 mt-1">{{ $errors->first('start_date') }}</p>
                            @endif
                        </div>

                        <div>
                            <label for="end_date" class="block text-sm font-semibold text-gray-900 mb-2">
                                Tanggal Selesai Cuti
                            </label>
                            <input 
                                type="date" 
                                id="end_date" 
                                name="end_date" 
                                value="{{ old('end_date') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-colors {{ $errors->has('end_date') ? 'border-red-500' : '' }}"
                                required
                                onchange="calculateDays()"
                            >
                            @if ($errors->has('end_date'))
                                <p class="text-xs text-red-600 mt-1">{{ $errors->first('end_date') }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Days Count -->
                    <div class="p-4 bg-teal-50 rounded-lg border border-teal-200">
                        <p class="text-xs text-teal-700 font-semibold uppercase mb-1">Jumlah Hari Cuti</p>
                        <p class="text-3xl font-bold text-teal-900">
                            <span id="days-count">0</span> <span class="text-lg">Hari</span>
                        </p>
                    </div>

                    <!-- Reason -->
                    <div>
                        <label for="reason" class="block text-sm font-semibold text-gray-900 mb-2">
                            Alasan Cuti
                        </label>
                        <textarea 
                            id="reason" 
                            name="reason" 
                            rows="4"
                            placeholder="Jelaskan alasan pengajuan cuti Anda..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-colors resize-none {{ $errors->has('reason') ? 'border-red-500' : '' }}"
                            required
                        >{{ old('reason') }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Maksimal 500 karakter</p>
                        @if ($errors->has('reason'))
                            <p class="text-xs text-red-600 mt-1">{{ $errors->first('reason') }}</p>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-3 pt-4">
                        <button 
                            type="submit" 
                            class="flex-1 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200"
                        >
                            Kirim Pengajuan
                        </button>

                        <a 
                            href="{{ route('submit_leave.type_selection') }}"
                            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold py-3 px-4 rounded-lg transition-colors flex items-center justify-center"
                        >
                            Kembali
                        </a>
                    </div>
                </form>

                <!-- Info -->
                <div class="mt-6 p-4 bg-amber-50 rounded-lg border border-amber-200">
                    <p class="text-xs text-amber-900">
                        <span class="font-semibold">Catatan:</span> Pengajuan cuti akan dikirim untuk disetujui oleh admin. Anda akan menerima notifikasi perubahan status.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function calculateDays() {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;

            if (startDate && endDate) {
                const start = new Date(startDate);
                const end = new Date(endDate);
                const diffTime = Math.abs(end - start);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                document.getElementById('days-count').textContent = diffDays > 0 ? diffDays : 0;
            } else {
                document.getElementById('days-count').textContent = '0';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            calculateDays();
        });
    </script>
</body>
</html>

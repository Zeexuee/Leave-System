<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Jenis Cuti</title>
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
                    <p class="text-gray-600 text-sm">Pilih Jenis Cuti</p>
                </div>

                <!-- Employee Info -->
                <div class="mb-6 p-4 bg-teal-50 rounded-lg border border-teal-200">
                    <p class="text-xs text-teal-700 font-semibold uppercase mb-2">Nama Karyawan</p>
                    <p class="text-lg font-bold text-teal-900">{{ $user->name }}</p>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mb-1 text-center">Jenis Pengajuan Cuti</h2>
                <p class="text-gray-600 text-sm mb-7 text-center">Pilih jenis cuti yang Anda inginkan untuk melanjutkan pengajuan.</p>

                <!-- Options -->
                <div class="space-y-6">
                    <!-- Monthly Leave Option -->
                    <a href="{{ route('submit_leave.monthly') }}" class="group">
                        <div class="p-6 border-2 border-gray-200 rounded-lg hover:border-teal-500 hover:bg-teal-50 transition-all duration-200 cursor-pointer">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center group-hover:bg-teal-200 transition-colors">
                                    <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Cuti Bulanan</h3>
                                    <p class="text-sm text-gray-600 mb-3">1 hari per bulan</p>
                                    <div class="space-y-2">
                                       
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </a>

                    <!-- Additional Leave Option -->
                    <a href="{{ route('submit_leave.form') }}" class="group">
                        <div class="p-6 border-2 border-gray-200 rounded-lg hover:border-orange-500 hover:bg-orange-50 transition-all duration-200 cursor-pointer">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center group-hover:bg-orange-200 transition-colors">
                                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Cuti Pengajuan Khusus</h3>
                                    <p class="text-sm text-gray-600 mb-3">Cuti tambahan dengan alasan</p>
                                    
                                    </div>
                                </div>
                               
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Info Section -->
                <div class="mt-7 p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <p class="text-xs text-blue-900">
                        <span class="font-semibold">Info:</span> Cuti bulanan adalah hak setiap karyawan. Untuk cuti tambahan, silakan jelaskan alasan Anda dengan detail.
                    </p>
                </div>

                <!-- Back Link -->
                <div class="mt-6 text-center">
                    <a href="{{ route('submit_leave.verify') }}" class="text-xs text-teal-600 hover:underline font-semibold">
                        ← Kembali ke verifikasi nama
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

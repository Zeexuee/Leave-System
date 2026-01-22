<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Cuti - Berhasil</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-teal-50 to-blue-50 min-h-screen">
    <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">
        <div class="w-full max-w-md">
            <!-- Card -->
            <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
                <!-- Success Icon -->
                <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mb-1 text-center">Pengajuan Berhasil</h2>
                <p class="text-gray-600 text-sm mb-7 text-center">
                    Pengajuan cuti Anda telah berhasil dikirim dan menunggu persetujuan dari admin.
                </p>

                <!-- Status Card -->
                <div class="p-4 bg-teal-50 rounded-lg border border-teal-200 mb-6">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-teal-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-teal-900 text-sm">Status: Menunggu Persetujuan</p>
                            <p class="text-xs text-teal-700 mt-1">Admin akan meninjau pengajuan Anda dalam 1-2 hari kerja.</p>
                        </div>
                    </div>
                </div>

                <!-- What Happens Next -->
                <div class="p-4 bg-blue-50 rounded-lg border border-blue-200 mb-7">
                    <p class="text-sm font-semibold text-blue-900 mb-3">Apa yang terjadi selanjutnya?</p>
                    <ul class="space-y-2 text-xs text-blue-800">
                        <li class="flex gap-2">
                            <span class="font-bold">1.</span>
                            <span>Admin meninjau pengajuan Anda</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold">2.</span>
                            <span>Anda akan menerima notifikasi status melalui WhatsApp anda</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold">3.</span>
                            <span>Cuti Anda dapat dilihat di dashboard</span>
                        </li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3 mb-6">
                    <a 
                        href="{{ route('submit_leave.verify') }}" 
                        class="block w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200 text-center"
                    >
                        Kembali
                    </a>
                </div>

                <!-- Help Section -->
                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <p class="text-xs text-gray-700">
                        <span class="font-semibold text-gray-900">Butuh bantuan?</span> Hubungi admin untuk informasi lebih lanjut tentang pengajuan cuti Anda.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

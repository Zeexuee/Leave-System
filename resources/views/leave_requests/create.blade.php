<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Ajukan Cuti') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Leave Quota Information -->
                    <div class="mb-6 p-4 rounded-lg bg-blue-50 border border-blue-200">
                        <p class="text-sm text-blue-900 font-medium">📋 Informasi Kuota Cuti Bulanan</p>
                        <div class="mt-3 space-y-2">
                            <p class="text-sm text-blue-800">
                                <span class="font-semibold">Kuota Bulan Ini:</span> 
                                <span class="text-lg font-bold text-blue-600">1 hari</span>
                            </p>
                            @php
                                $remaining = auth()->user()->getMonthlyLeaveRemaining();
                            @endphp
                            <p class="text-sm text-blue-800">
                                <span class="font-semibold">Sisa Kuota:</span> 
                                <span class="text-lg font-bold" :class="remaining > 0 ? 'text-green-600' : 'text-red-600'">
                                    {{ $remaining }} hari
                                </span>
                            </p>
                            <p class="text-xs text-blue-700 mt-2">
                                💡 Sistem cuti bulanan: Setiap bulan Anda mendapatkan 1 hari cuti yang tidak dapat ditabung atau digabung. Jika tidak diambil, kuota akan otomatis direset bulan depan.
                            </p>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">Ada kesalahan!</strong>
                            <span class="block sm:inline">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </span>
                        </div>
                    @endif

                    @if (!auth()->user()->canTakeLeaveThisMonth())
                        <div class="mb-4 bg-amber-100 border border-amber-400 text-amber-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">⚠️ Perhatian!</strong>
                            <p class="mt-2">Anda sudah menggunakan kuota cuti (1 hari) di bulan ini. Silakan coba lagi bulan depan.</p>
                        </div>
                    @endif

                    <form action="{{ route('leave_requests.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Start Date -->
                            <div>
                                <x-input-label for="start_date" :value="__('Tanggal Cuti')" />
                                <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date')" required />
                                <p class="text-sm text-gray-500 mt-1">Minimal H-3 dari hari ini. Cuti hanya untuk 1 hari.</p>
                                <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
                            </div>

                            <!-- End Date -->
                            <div>
                                <x-input-label for="end_date" :value="__('Akhir Cuti (Sama dengan tanggal mulai)')" />
                                <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date')" required />
                                <p class="text-sm text-gray-500 mt-1">Harus sama dengan tanggal mulai cuti.</p>
                                <x-input-error class="mt-2" :messages="$errors->get('end_date')" />
                            </div>
                        </div>

                        <!-- Reason -->
                        <div>
                            <x-input-label for="reason" :value="__('Alasan Cuti')" />
                            <textarea id="reason" name="reason" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>{{ old('reason') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('reason')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button :disabled="!auth()->user()->canTakeLeaveThisMonth()">{{ __('Kirim Pengajuan') }}</x-primary-button>
                            <a href="{{ route('leave_requests.index') }}" class="text-gray-600 dark:text-gray-400 hover:underline">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

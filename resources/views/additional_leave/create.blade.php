<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajukan Cuti Tambahan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Information Box -->
                    <div class="mb-6 p-4 rounded-lg bg-blue-50 border border-blue-200">
                        <p class="text-sm text-blue-900 font-medium">📋 Informasi Cuti Tambahan</p>
                        <p class="text-sm text-blue-800 mt-2">
                            Ajukan cuti tambahan di luar kuota bulanan Anda. Permintaan ini akan ditinjau oleh admin dan dapat diterima atau ditolak.
                        </p>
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

                    <form action="{{ route('additional_leave.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Start Date -->
                            <div>
                                <x-input-label for="start_date" :value="__('Tanggal Mulai')" />
                                <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date')" required />
                                <p class="text-sm text-gray-500 mt-1">Minimal H-3 dari hari ini.</p>
                                <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
                            </div>

                            <!-- End Date -->
                            <div>
                                <x-input-label for="end_date" :value="__('Tanggal Selesai')" />
                                <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('end_date')" />
                            </div>
                        </div>

                        <!-- Days Count Display -->
                        <div>
                            <x-input-label for="days_count" :value="__('Jumlah Hari Cuti')" />
                            <div class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-50 text-gray-600 font-semibold">
                                <span id="days-display">0</span> hari
                            </div>
                            <p class="text-sm text-gray-500 mt-1">Otomatis dihitung dari tanggal mulai dan selesai.</p>
                        </div>

                        <!-- Leave Type -->
                        <div>
                            <x-input-label for="leave_type" :value="__('Jenis Cuti')" />
                            <select id="leave_type" name="leave_type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">-- Pilih Jenis Cuti --</option>
                                <option value="annual" {{ old('leave_type') === 'annual' ? 'selected' : '' }}>Cuti Tahunan</option>
                                <option value="sick" {{ old('leave_type') === 'sick' ? 'selected' : '' }}>Cuti Sakit</option>
                                <option value="personal" {{ old('leave_type') === 'personal' ? 'selected' : '' }}>Cuti Pribadi</option>
                                <option value="other" {{ old('leave_type') === 'other' ? 'selected' : '' }}>Cuti Lainnya</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('leave_type')" />
                        </div>

                        <!-- Reason -->
                        <div>
                            <x-input-label for="reason" :value="__('Alasan Cuti')" />
                            <textarea id="reason" name="reason" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('reason') }}</textarea>
                            <p class="text-sm text-gray-500 mt-1">Jelaskan alasan permintaan cuti Anda secara detail.</p>
                            <x-input-error class="mt-2" :messages="$errors->get('reason')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Kirim Pengajuan') }}</x-primary-button>
                            <a href="{{ route('leave_requests.index') }}" class="text-gray-600 hover:underline">Batal</a>
                        </div>
                    </form>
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
                const daysCount = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;
                document.getElementById('days-display').textContent = Math.max(0, daysCount);
            }
        }

        document.getElementById('start_date').addEventListener('change', calculateDays);
        document.getElementById('end_date').addEventListener('change', calculateDays);
    </script>
</x-app-layout>

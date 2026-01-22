<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Data Karyawan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('employees.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror" required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror" required>
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                            <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number') }}" placeholder="+62812345678" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <p class="text-sm text-blue-900">
                                <span class="font-semibold">Sistem Cuti Bulanan:</span>
                            </p>
                            <p class="text-sm text-blue-800 mt-2">
                                Setiap karyawan baru mendapatkan kuota <strong>1 hari cuti per bulan</strong>. Cuti tidak dapat ditabung atau digabung. Jika tidak diambil di bulan tersebut, kuota otomatis akan direset di bulan berikutnya.
                            </p>
                        </div>

                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Departemen/Role</label>
                            <select name="role" id="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('role') border-red-500 @enderror" required onchange="togglePasswordField()">
                                <option value="">-- Pilih Departemen --</option>
                                <option value="produksi">Produksi</option>
                                <option value="manajemen">Manajemen</option>
                                <option value="hrd">HRD</option>
                                <option value="divisi_it">Divisi IT</option>
                                <option value="warehouse">Warehouse</option>
                                <option value="stin">STIN</option>
                                <option value="bod">BOD</option>
                                <option value="sales">Sales</option>
                                <option value="admin">Admin (Super User)</option>
                            </select>
                            @error('role')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div id="passwordDiv" style="display: none;">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password" id="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror">
                            <p class="text-xs text-gray-500 mt-1">Password diperlukan untuk akun Super User (Admin)</p>
                            @error('password')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-500 text-white font-medium hover:bg-blue-600">
                                Tambah Karyawan
                            </button>
                            <a href="{{ route('employees.index') }}" class="px-4 py-2 rounded-lg bg-gray-300 text-gray-800 font-medium hover:bg-gray-400">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordField() {
            const roleSelect = document.getElementById('role');
            const passwordDiv = document.getElementById('passwordDiv');
            const passwordInput = document.getElementById('password');
            
            if (roleSelect.value === 'admin') {
                passwordDiv.style.display = 'block';
                passwordInput.required = true;
            } else {
                passwordDiv.style.display = 'none';
                passwordInput.required = false;
                passwordInput.value = '';
            }
        }
        
        // Initialize on page load
        window.addEventListener('DOMContentLoaded', togglePasswordField);
    </script>
</x-app-layout>

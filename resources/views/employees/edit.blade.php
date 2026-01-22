<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Data Karyawan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('employees.update', $employee->id) }}" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $employee->name) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $employee->email) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                            <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', $employee->phone_number) }}" placeholder="+62812345678" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <p class="text-sm text-green-900">
                                <span class="font-semibold">ℹ️ Status Cuti Bulanan Karyawan:</span>
                            </p>
                            <p class="text-sm text-green-800 mt-2">
                                <strong>Kuota Bulan Ini:</strong> 1 hari<br>
                                <strong>Sudah Digunakan:</strong> {{ $employee->leave_quota_used_this_month === 1 ? 'Ya (1 hari)' : 'Belum' }}
                            </p>
                            <p class="text-xs text-green-700 mt-2">
                                Sistem cuti bulanan tidak dapat diubah manual. Kuota otomatis akan direset di awal bulan berikutnya.
                            </p>
                        </div>

                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Departemen/Role</label>
                            <select name="role" id="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="">-- Pilih Departemen --</option>
                                <option value="produksi" {{ $employee->role === 'produksi' ? 'selected' : '' }}>Produksi</option>
                                <option value="manajemen" {{ $employee->role === 'manajemen' ? 'selected' : '' }}>Manajemen</option>
                                <option value="hrd" {{ $employee->role === 'hrd' ? 'selected' : '' }}>HRD</option>
                                <option value="divisi_it" {{ $employee->role === 'divisi_it' ? 'selected' : '' }}>Divisi IT</option>
                                <option value="warehouse" {{ $employee->role === 'warehouse' ? 'selected' : '' }}>Warehouse</option>
                                <option value="stin" {{ $employee->role === 'stin' ? 'selected' : '' }}>STIN</option>
                                <option value="bod" {{ $employee->role === 'bod' ? 'selected' : '' }}>BOD</option>
                                <option value="sales" {{ $employee->role === 'sales' ? 'selected' : '' }}>Sales</option>
                                <option value="admin" {{ $employee->role === 'admin' ? 'selected' : '' }}>Admin (Super User)</option>
                            </select>
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-500 text-white font-medium hover:bg-blue-600">
                                Simpan Perubahan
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
</x-app-layout>

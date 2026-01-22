<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Karyawan
            </h2>
            <button class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500 text-white text-sm font-medium shadow-md hover:bg-blue-600">
                <a href="{{ route('employees.create') }}" class="text-white flex items-center gap-2">
                    + Tambah Karyawan
                </a>
            </button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full border-collapse border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border border-gray-200 px-4 py-2 text-left">Nama</th>
                                <th class="border border-gray-200 px-4 py-2 text-left">Telepon</th>
                                <th class="border border-gray-200 px-4 py-2 text-left">Status Cuti Bulan Ini</th>
                                <th class="border border-gray-200 px-4 py-2 text-left">Cuti Setahun</th>
                                <th class="border border-gray-200 px-4 py-2 text-left">Role</th>
                                <th class="border border-gray-200 px-4 py-2 text-left text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employees as $employee)
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-200 px-4 py-2">{{ $employee->name }}</td>
                                    <td class="border border-gray-200 px-4 py-2">
                                        @if($employee->phone_number)
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $employee->phone_number) }}" target="_blank" class="text-blue-600 hover:underline">
                                                {{ $employee->phone_number }}
                                            </a>
                                        @else
                                            <span class="text-gray-400 text-sm">-</span>
                                        @endif
                                    </td>
                                    <td class="border border-gray-200 px-4 py-2">
                                        @php
                                            $remaining = 1 - $employee->leave_quota_used_this_month;
                                        @endphp
                                        @if($remaining <= 0)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-amber-100 text-amber-800">
                                                Sudah digunakan
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                {{ $remaining }} hari tersedia
                                            </span>
                                        @endif
                                    </td>
                                    <td class="border border-gray-200 px-4 py-2">
                                        @php
                                            $currentYear = now()->year;
                                            $totalLeaveYearly = \App\Models\LeaveRequest::where('user_id', $employee->id)
                                                ->where('status', 'terjadwal')
                                                ->whereYear('start_date', $currentYear)
                                                ->sum('days_count');
                                        @endphp
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                            {{ floor($totalLeaveYearly) }} hari
                                        </span>
                                    </td>
                                    <td class="border border-gray-200 px-4 py-2">
                                        @php
                                            $roleColors = [
                                                'admin' => 'bg-red-100 text-red-800',
                                                'produksi' => 'bg-blue-100 text-blue-800',
                                                'manajemen' => 'bg-purple-100 text-purple-800',
                                                'hrd' => 'bg-green-100 text-green-800',
                                                'divisi_it' => 'bg-indigo-100 text-indigo-800',
                                                'warehouse' => 'bg-yellow-100 text-yellow-800',
                                                'stin' => 'bg-orange-100 text-orange-800',
                                                'bod' => 'bg-pink-100 text-pink-800',
                                                'sales' => 'bg-cyan-100 text-cyan-800',
                                            ];
                                            $roleDisplay = [
                                                'admin' => 'Admin',
                                                'produksi' => 'Produksi',
                                                'manajemen' => 'Manajemen',
                                                'hrd' => 'HRD',
                                                'divisi_it' => 'Divisi IT',
                                                'warehouse' => 'Warehouse',
                                                'stin' => 'STIN',
                                                'bod' => 'BOD',
                                                'sales' => 'Sales',
                                            ];
                                            $badgeClass = $roleColors[$employee->role] ?? 'bg-gray-100 text-gray-800';
                                            $displayName = $roleDisplay[$employee->role] ?? ucfirst($employee->role);
                                        @endphp
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $badgeClass }}">
                                            {{ $displayName }}
                                        </span>
                                    </td>
                                    <td class="border border-gray-200 px-4 py-2 text-center">
                                        <div class="flex items-center justify-center gap-2 flex-wrap">
                                            @if($employee->phone_number)
                                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $employee->phone_number) }}" target="_blank" class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-700 hover:bg-green-200">
                                                    Hubungi
                                                </a>
                                            @endif
                                            
                                            <!-- History Button -->
                                            <a href="#" onclick="openHistoryModal({{ $employee->id }}, '{{ $employee->name }}', {{ 1 - $employee->leave_quota_used_this_month }})" class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-purple-100 text-purple-700 hover:bg-purple-200">
                                                History
                                            </a>
                                            
                                            <a href="{{ route('employees.edit', $employee->id) }}" class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-700 hover:bg-blue-200">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('employees.destroy', $employee->id) }}" onsubmit="return confirm('Yakin ingin menghapus karyawan ini?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-700 hover:bg-red-200">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal History Leave Requests (with Quota Info) -->
    <div id="historyModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Data Karyawan - <span id="historyEmployeeName"></span></h3>
                <button onclick="closeHistoryModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            
            <!-- Quota Info Section -->
            <div class="mb-6 p-4 bg-green-50 rounded-lg border-2 border-green-200">
                <p class="text-sm font-semibold text-green-700 mb-3">Status Jatah Cuti</p>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-green-600 mb-1">Cuti Bulanan Tersisa</p>
                        <div class="text-2xl font-bold text-green-700" id="monthlyQuotaRemain"></div>
                        <p class="text-xs text-green-600">dari 1 hari</p>
                    </div>
                    <div>
                        <p class="text-xs text-blue-600 mb-1">Total Cuti Setahun</p>
                        <div class="text-2xl font-bold text-blue-700" id="yearlyQuotaUsed"></div>
                    </div>
                </div>
            </div>
            
            <!-- History Section -->
            <div>
                <h4 class="font-semibold text-gray-900 mb-3">Riwayat Pengajuan Cuti</h4>
                <div id="historyContent" class="space-y-3">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Status Jatah -->
    <div id="quotaModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Status Jatah Cuti</h3>
                <button onclick="closeQuotaModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-600 mb-2">Nama Karyawan</p>
                    <p class="text-lg font-semibold text-gray-900" id="quotaEmployeeName"></p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-600 mb-2">Cuti Bulanan Tersisa</p>
                    <div class="p-4 bg-green-50 rounded-lg border-2 border-green-200">
                        <p class="text-3xl font-bold text-green-700" id="monthlyQuotaRemain"></p>
                        <p class="text-sm text-green-600 mt-1">dari 1 hari</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openHistoryModal(employeeId, employeeName, monthlyRemain) {
            document.getElementById('historyEmployeeName').textContent = employeeName;
            document.getElementById('monthlyQuotaRemain').textContent = monthlyRemain + ' hari';
            
            // Fetch leave requests for this employee
            fetch(`/api/employees/${employeeId}/leave-requests`)
                .then(response => response.json())
                .then(data => {
                    const historyContent = document.getElementById('historyContent');
                    
                    // Calculate yearly leave used (all terjadwal leaves in current year)
                    const currentYear = new Date().getFullYear();
                    const yearlyUsed = data
                        .filter(item => item.status === 'terjadwal')
                        .reduce((sum, item) => sum + item.days_count, 0);
                    
                    document.getElementById('yearlyQuotaUsed').textContent = yearlyUsed + ' hari';
                    
                    if (data.length === 0) {
                        historyContent.innerHTML = '<p class="text-gray-500 text-center py-8">Tidak ada riwayat pengajuan cuti.</p>';
                    } else {
                        historyContent.innerHTML = data.map(item => `
                            <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <p class="font-medium text-gray-900">${item.start_date} s/d ${item.end_date}</p>
                                        <p class="text-sm text-gray-600">${item.days_count} hari</p>
                                    </div>
                                    <span class="px-2 py-1 rounded text-xs font-medium ${
                                        item.status === 'terjadwal' ? 'bg-green-100 text-green-800' :
                                        item.status === 'rejected' ? 'bg-red-100 text-red-800' :
                                        'bg-yellow-100 text-yellow-800'
                                    }">
                                        ${item.status.toUpperCase()}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-600">Tipe: ${item.type || 'cuti'}</p>
                            </div>
                        `).join('');
                    }
                })
                .catch(error => {
                    document.getElementById('historyContent').innerHTML = '<p class="text-red-500 text-center">Error loading history</p>';
                    console.error('Error:', error);
                });
            
            document.getElementById('historyModal').classList.remove('hidden');
        }

        function closeHistoryModal() {
            document.getElementById('historyModal').classList.add('hidden');
        }

        function openQuotaModal(employeeName, monthlyRemain) {
            document.getElementById('quotaEmployeeName').textContent = employeeName;
            document.getElementById('monthlyQuotaRemain').textContent = monthlyRemain + ' hari';
            
            document.getElementById('quotaModal').classList.remove('hidden');
        }

        function closeQuotaModal() {
            document.getElementById('quotaModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('historyModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeHistoryModal();
        });
        
        document.getElementById('quotaModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeQuotaModal();
        });
    </script>
</x-app-layout>

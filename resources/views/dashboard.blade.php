<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium uppercase tracking-[0.2em] text-gray-400">Dashboard</p>
                <h2 class="mt-1 text-2xl font-semibold text-gray-900">Selamat datang, {{ Auth::user()->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">Ringkasan aktivitas cuti dan karyawan hari ini.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('export.report') }}" class="hidden sm:inline-flex items-center px-4 py-2 rounded-full border border-gray-200 bg-white text-sm font-medium text-gray-600 hover:bg-gray-50 shadow-sm transition-colors">
                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h3.28a1 1 0 01.948.684l.894 2.684A1 1 0 0110.053 7H19a1 1 0 01.96 1.28l-2 7A1 1 0 0117 16H8a1 1 0 01-.948-.684L5.16 6H4a1 1 0 01-1-1z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 18a2 2 0 11-4 0 2 2 0 014 0zM9 18a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Export report
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-6 mb-6">
        <!-- Card 1 -->
        <div class="bg-white rounded-2xl p-4 lg:p-5 shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500">Total Karyawan</p>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-blue-50 text-[11px] font-medium text-blue-600">Aktif</span>
            </div>
            <div class="mt-4 flex items-end justify-between">
                <div>
                    <p class="text-2xl font-semibold text-gray-900">{{ $totalEmployees }}</p>
                    <p class="text-[11px] text-gray-400 mt-1">Total terdaftar di sistem</p>
                </div>
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-50 text-blue-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
        </div>
        
        <!-- Card 2 -->
        <div class="bg-white rounded-2xl p-4 lg:p-5 shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500">Menunggu Approval</p>
                @if($pendingRequestsCount > 0)
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-amber-50 text-[11px] font-medium text-amber-600">Perlu tindakan</span>
                @else
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 text-[11px] font-medium text-emerald-600">Semua selesai</span>
                @endif
            </div>
            <div class="mt-4 flex items-end justify-between">
                <div>
                    <p class="text-2xl font-semibold text-gray-900">{{ $pendingRequestsCount }}</p>
                    <p class="text-[11px] text-gray-400 mt-1">Pengajuan cuti menunggu persetujuan HR</p>
                </div>
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-50 text-amber-500 relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    @if($pendingRequestsCount > 0)
                        <span class="absolute -top-1 -right-1 w-3 h-3 rounded-full bg-red-500 border-2 border-white"></span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-2xl p-4 lg:p-5 shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500">Sedang Cuti Hari Ini</p>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-sky-50 text-[11px] font-medium text-sky-600">Realtime</span>
            </div>
            <div class="mt-4 flex items-end justify-between">
                <div>
                    <p class="text-2xl font-semibold text-gray-900">{{ $onLeaveToday }}</p>
                    <p class="text-[11px] text-gray-400 mt-1">Jumlah karyawan yang sedang cuti</p>
                </div>
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-sky-50 text-sky-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
        
        <!-- Left Column: Employee Monitoring -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 h-96 flex flex-col">
                <div class="flex justify-between items-center mb-5">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Monitoring Karyawan</h3>
                        <p class="text-xs text-gray-400 mt-1">Pantau sisa cuti dan status karyawan.</p>
                    </div>
                    <a href="{{ route('employees.index') }}" class="inline-flex items-center text-xs font-medium text-gray-500 hover:text-gray-700 transition-colors">
                        Lihat semua
                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                
                <div class="overflow-y-auto flex-1 rounded-2xl border border-gray-100">
                    <table class="w-full text-left text-sm">
                        <thead class="sticky top-0 z-10">
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="py-3 pl-4 pr-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Anggota tim</th>
                                <th class="py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nomor Telepon</th>
                                <th class="py-3 pr-4 pl-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Status Cuti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($employees as $emp)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-3 pl-4 pr-3">
                                    <div class="flex items-center">
                                        <!-- <div class="w-9 h-9 rounded-full bg-gray-100 flex-shrink-0 flex items-center justify-center text-gray-500 font-semibold text-xs">
                                            {{ substr($emp->name, 0, 2) }}
                                        </div> -->
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900">{{ $emp->name }}</p>
                                            <p class="text-xs text-gray-400">{{ $emp->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="text-sm text-gray-600">
                                        @if($emp->phone_number)
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $emp->phone_number) }}" target="_blank" class="text-blue-600 hover:underline">
                                                {{ $emp->phone_number }}
                                            </a>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 pr-4 pl-3 text-right">
                                    @php
                                        $remaining = 1 - $emp->leave_quota_used_this_month;
                                    @endphp
                                    @if($remaining <= 0)
                                        <div class="flex items-center justify-end gap-2 text-amber-600 font-semibold">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Sudah digunakan
                                        </div>
                                    @else
                                        <span class="text-sm font-semibold text-green-600">{{ $remaining }} Hari</span>
                                        <p class="text-xs text-green-500 font-medium">Tersedia</p>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="py-4 text-center text-gray-400 text-sm">Tidak ada data karyawan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Calendar Section -->
            <x-calendar :calendarData="$calendarData" />
        </div>

        <!-- Right Column: Recent Activity (Approvals) -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 h-96 flex flex-col overflow-hidden">
                <h3 class="text-base font-semibold text-gray-900 mb-5">Aktivitas Terbaru</h3>
                
                <div class="space-y-5 overflow-y-auto flex-1 pr-2">
                    @forelse($recentActivity as $activity)
                    <div class="pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                        <p class="text-sm font-semibold text-gray-900">{{ $activity->user->name }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $activity->start_date->format('d M Y') }} - {{ $activity->end_date->format('d M Y') }} ({{ $activity->days_count }} hari)</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                    @empty
                        <p class="text-sm text-gray-400 text-center py-4">Belum ada aktivitas.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</x-app-layout>

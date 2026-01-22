<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Review Pengajuan Cuti') }}
            </h2>
            <div class="flex gap-3">
                <a href="{{ route('admin.leave_requests', ['status' => 'pending']) }}" 
                   class="px-4 py-2 rounded-full text-sm font-medium {{ request('status') === 'pending' || !request('status') ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-800' }}">
                    Menunggu ({{ $pendingCount }})
                </a>
                <a href="{{ route('admin.leave_requests', ['status' => 'approved']) }}" 
                   class="px-4 py-2 rounded-full text-sm font-medium {{ request('status') === 'approved' ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-800' }}">
                    Diterima ({{ $approvedCount }})
                </a>
                <a href="{{ route('admin.leave_requests', ['status' => 'rejected']) }}" 
                   class="px-4 py-2 rounded-full text-sm font-medium {{ request('status') === 'rejected' ? 'bg-red-500 text-white' : 'bg-gray-200 text-gray-800' }}">
                    Ditolak ({{ $rejectedCount }})
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @forelse($leaveRequests as $request)
                        <div class="mb-6 p-4 border border-gray-200 rounded-lg hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $request->user->name }}</h3>
                                    <p class="text-sm text-gray-500">{{ $request->user->email }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <!-- Request Type Badge -->
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                        {{ $request->status === 'pending' || $request->status === 'pending_admin' ? 'bg-yellow-100 text-yellow-800' :
                                           ($request->status === 'terjadwal' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $request->status === 'pending_admin' || $request->status === 'pending' ? '⏳ Menunggu' : 
                                           ($request->status === 'terjadwal' ? '✓ Terjadwal' : '✕ Ditolak') }}
                                    </span>
                                    
                                    <!-- Leave Request Type Badge (Monthly vs Additional) -->
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                        {{ $request->status === 'pending' ? 'bg-indigo-100 text-indigo-800' : 'bg-orange-100 text-orange-800' }}">
                                        {{ $request->status === 'pending' ? '📆 Bulanan' : '📝 Tambahan' }}
                                    </span>
                                    
                                    <!-- Leave Type Badge -->
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $request->type === 'annual' ? '📅 Tahunan' : 
                                           ($request->type === 'sick' ? '🏥 Sakit' :
                                           ($request->type === 'personal' ? '👤 Pribadi' : '📋 Lainnya')) }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-4 py-3 border-y border-gray-200">
                                <div>
                                    <p class="text-xs text-gray-500">Tanggal Mulai</p>
                                    <p class="font-semibold text-gray-900">{{ $request->start_date->format('d M Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Tanggal Selesai</p>
                                    <p class="font-semibold text-gray-900">{{ $request->end_date->format('d M Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Jumlah Hari</p>
                                    <p class="font-semibold text-gray-900">{{ $request->days_count }} hari</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Diajukan</p>
                                    <p class="font-semibold text-gray-900">{{ $request->created_at->diffForHumans() }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">ID Ajuan</p>
                                    <p class="font-semibold text-gray-900 text-sm">#{{ $request->id }}</p>
                                </div>
                            </div>



                            <div class="mb-4">
                                <p class="text-xs text-gray-500 font-semibold">Alasan</p>
                                <p class="text-sm text-gray-700 mt-1">{{ $request->reason }}</p>
                            </div>

                            @if($request->rejection_reason)
                                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded">
                                    <p class="text-xs text-red-600 font-semibold">Alasan Penolakan</p>
                                    <p class="text-sm text-red-700 mt-1">{{ $request->rejection_reason }}</p>
                                </div>
                            @endif

                            @if($request->status === 'pending' || $request->status === 'pending_admin')
                                <div class="flex gap-3">
                                    <form method="POST" action="{{ route('admin.leave_requests.approve', $request->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 rounded-lg bg-green-500 text-white text-sm font-medium hover:bg-green-600 transition-colors">
                                            ✓ Terima
                                        </button>
                                    </form>
                                    
                                    <button type="button" onclick="showRejectForm({{ $request->id }})" class="px-4 py-2 rounded-lg bg-red-500 text-white text-sm font-medium hover:bg-red-600 transition-colors">
                                        ✕ Tolak
                                    </button>
                                </div>

                                <div id="reject-form-{{ $request->id }}" class="mt-3 hidden p-3 bg-gray-50 border border-gray-200 rounded">
                                    <form method="POST" action="{{ route('admin.leave_requests.reject', $request->id) }}" class="space-y-2">
                                        @csrf
                                        <div>
                                            <label class="text-sm font-medium text-gray-700">Alasan Penolakan</label>
                                            <textarea name="rejection_reason" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required></textarea>
                                        </div>
                                        <div class="flex gap-2">
                                            <button type="submit" class="px-3 py-1 rounded bg-red-500 text-white text-sm font-medium hover:bg-red-600">
                                                Tolak
                                            </button>
                                            <button type="button" onclick="hideRejectForm({{ $request->id }})" class="px-3 py-1 rounded bg-gray-300 text-gray-800 text-sm font-medium">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada pengajuan</h3>
                            <p class="mt-1 text-sm text-gray-500">Tidak ada pengajuan cuti untuk ditampilkan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        function showRejectForm(id) {
            document.getElementById(`reject-form-${id}`).classList.remove('hidden');
        }

        function hideRejectForm(id) {
            document.getElementById(`reject-form-${id}`).classList.add('hidden');
        }
    </script>
</x-app-layout>

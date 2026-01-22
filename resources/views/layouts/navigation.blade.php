<aside class="hidden md:fixed md:flex flex-col w-64 h-screen bg-white text-gray-900 border-r border-gray-200 shrink-0 top-0 left-0">
    <!-- Brand -->
    <div class="px-4 py-4 border-b border-gray-200">
        <h1 class="text-lg font-bold text-gray-900">HR<span class="text-indigo-600">system</span></h1>
        <p class="text-xs text-gray-600 font-semibold">Joudah Leave Management</p>
    </div>

    <!-- Main Content -->
    <div class="flex flex-col justify-between flex-1 overflow-y-auto">
        <nav class="px-2 py-4 space-y-1">
            <!-- Menu Utama -->
            <div class="border-t border-gray-200 pt-4">
                <p class="px-3 py-2 text-xs font-bold text-gray-900 uppercase">Menu</p>
                <a href="{{ route('dashboard') }}" class="block w-full px-3 py-2 rounded text-sm font-medium text-gray-900 hover:shadow-md hover:bg-white hover:font-bold transition">
                    Dashboard
                </a>

                <a href="{{ route('employees.index') }}" class="block w-full px-3 py-2 rounded text-sm font-medium text-gray-900 hover:shadow-md hover:bg-white hover:font-bold transition">
                    Data Karyawan
                </a>

                @if(auth()->user()->is_admin || auth()->user()->role === 'admin')
                    <a href="{{ route('admin.leave_requests') }}" class="block w-full px-3 py-2 rounded text-sm font-medium text-gray-900 hover:shadow-md hover:bg-white hover:font-bold transition">
                        Review Ajuan Cuti
                    </a>
                @endif

            </div>

            <!-- Pengaturan -->
            <div class="border-t border-gray-200 pt-4">
                <p class="px-3 py-2 text-xs font-bold text-gray-900 uppercase">Pengaturan</p>
                <a href="{{ route('profile.edit') }}" class="block w-full px-3 py-2 rounded text-sm font-medium text-gray-900 hover:shadow-md hover:bg-white hover:font-bold transition">
                    Profile
                </a>

                <!--@if(auth()->user()->is_admin)
                    <a href="{{ route('admin.login') }}" class="block w-full px-3 py-2 rounded text-sm font-medium text-gray-900 hover:shadow-md hover:bg-white hover:font-bold transition mt-2 text-blue-600 font-semibold">
                        🔗 Panel Admin
                    </a>
                @endif -->
            </div>
        </nav>

        <!-- User Profile & Logout -->
        <div class="px-3 py-4 border-t border-gray-200 space-y-3">
            <div class="flex items-center gap-2 mb-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-600 text-white text-xs font-bold flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full px-3 py-2 bg-red-600 text-gray-900 text-sm font-semibold rounded hover:shadow-md hover:bg-white hover:font-bold transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</aside>

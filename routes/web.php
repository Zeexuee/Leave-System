<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('submit_leave.verify');
});

// Admin panel login redirect
Route::get('/admin', function () {
    if (auth()->check() && auth()->user()->is_admin) {
        return redirect()->route('admin.leave_requests');
    }
    return redirect()->route('login');
})->name('admin.login');

// Leave submission form with name verification (accessible to public)
Route::get('/submit-leave', function () {
    return view('submit_leave.verify_name');
})->name('submit_leave.verify');

Route::post('/submit-leave/verify', function (\Illuminate\Http\Request $request) {
    $request->validate(['name' => 'required|string']);
    
    $user = \App\Models\User::where('name', $request->name)->first();
    
    if (!$user) {
        return back()->withErrors(['name' => 'Nama tidak terdaftar dalam sistem.'])->withInput();
    }
    
    // Store user ID in session for the next step
    session(['submit_leave_user_id' => $user->id]);
    
    return redirect()->route('submit_leave.type_selection')->with('success', 'Nama ditemukan. Pilih jenis cuti yang diinginkan.');
})->name('submit_leave.verify_post');

// Leave type selection (monthly vs additional)
Route::get('/submit-leave/type-selection', function () {
    $userId = session('submit_leave_user_id');
    
    if (!$userId) {
        return redirect()->route('submit_leave.verify')->withErrors(['message' => 'Silakan verifikasi nama terlebih dahulu.']);
    }
    
    $user = \App\Models\User::findOrFail($userId);
    
    return view('submit_leave.type_selection', compact('user'));
})->name('submit_leave.type_selection');

// Monthly leave form
Route::get('/submit-leave/monthly', function () {
    $userId = session('submit_leave_user_id');
    
    if (!$userId) {
        return redirect()->route('submit_leave.verify')->withErrors(['message' => 'Silakan verifikasi nama terlebih dahulu.']);
    }
    
    $user = \App\Models\User::findOrFail($userId);
    
    return view('submit_leave.form_monthly', compact('user'));
})->name('submit_leave.monthly');

// Additional leave form (existing form)
Route::get('/submit-leave/form', function () {
    $userId = session('submit_leave_user_id');
    
    if (!$userId) {
        return redirect()->route('submit_leave.verify')->withErrors(['message' => 'Silakan verifikasi nama terlebih dahulu.']);
    }
    
    $user = \App\Models\User::findOrFail($userId);
    
    return view('submit_leave.form', compact('user'));
})->name('submit_leave.form');

// Store monthly leave
Route::post('/submit-leave/monthly/store', function (\Illuminate\Http\Request $request) {
    $userId = session('submit_leave_user_id');
    
    if (!$userId) {
        return redirect()->route('submit_leave.verify')->withErrors(['message' => 'Sesi berakhir. Silakan verifikasi nama kembali.']);
    }
    
    $request->validate([
        'leave_date' => 'required|date|after_or_equal:' . now()->format('Y-m-d'),
    ]);

    $leaveDate = \Carbon\Carbon::parse($request->leave_date);
    $user = \App\Models\User::findOrFail($userId);
    
    // Check if remaining monthly quota available
    $remaining = $user->leave_quota_current_month - $user->leave_quota_used_this_month;
    if ($remaining <= 0) {
        return redirect()->route('submit_leave.monthly')
            ->with('error', 'Kuota cuti bulanan Anda sudah habis. Tidak bisa mengajukan cuti bulanan lagi di bulan ini.');
    }
    
    // Check for duplicate monthly leave in same month (pending or approved)
    $duplicateMonthly = \App\Models\LeaveRequest::where('user_id', $user->id)
        ->where('type', 'monthly')
        ->whereIn('status', ['pending', 'terjadwal'])
        ->whereYear('start_date', $leaveDate->year)
        ->whereMonth('start_date', $leaveDate->month)
        ->first();
    
    if ($duplicateMonthly) {
        return redirect()->route('submit_leave.monthly')
            ->with('error', 'Anda sudah memiliki pengajuan cuti bulanan lain di bulan ini yang masih menunggu persetujuan atau sudah disetujui. Hanya 1 cuti bulanan per bulan yang diperbolehkan.');
    }
    
    $user->leaveRequests()->create([
        'start_date' => $leaveDate,
        'end_date' => $leaveDate,
        'days_count' => 1,
        'reason' => 'Cuti bulanan',
        'type' => 'monthly',
        'status' => 'pending',
    ]);

    session()->forget('submit_leave_user_id');

    return redirect()->route('submit_leave.success')->with('success', 'Pengajuan cuti bulanan berhasil dikirim. Menunggu persetujuan admin.');
})->name('submit_leave.monthly_store');

// Store additional leave
Route::post('/submit-leave/store', function (\Illuminate\Http\Request $request) {
    $userId = session('submit_leave_user_id');
    
    if (!$userId) {
        return redirect()->route('submit_leave.verify')->withErrors(['message' => 'Sesi berakhir. Silakan verifikasi nama kembali.']);
    }
    
    $request->validate([
        'start_date' => 'required|date|after_or_equal:' . now()->addDays(3)->format('Y-m-d'),
        'end_date' => 'required|date|after_or_equal:start_date',
        'reason' => 'required|string|max:500',
    ]);

    $startDate = \Carbon\Carbon::parse($request->start_date);
    $endDate = \Carbon\Carbon::parse($request->end_date);
    $daysCount = $startDate->diffInDays($endDate) + 1;

    $user = \App\Models\User::findOrFail($userId);
    
    $user->leaveRequests()->create([
        'start_date' => $startDate,
        'end_date' => $endDate,
        'days_count' => $daysCount,
        'reason' => $request->reason,
        'type' => $request->leave_type,
        'status' => 'pending_admin',
    ]);

    session()->forget('submit_leave_user_id');

    return redirect()->route('submit_leave.success')->with('success', 'Pengajuan cuti berhasil dikirim. Menunggu persetujuan admin.');
})->name('submit_leave.store');

Route::get('/submit-leave/success', function () {
    return view('submit_leave.success');
})->name('submit_leave.success');

Route::get('/dashboard', function () {
    // Admin / HRD Data Fetching
    $totalEmployees = \App\Models\User::count();
    $pendingRequestsCount = \App\Models\LeaveRequest::where('status', 'pending')->count();
    $onLeaveToday = \App\Models\LeaveRequest::where('status', 'approved_hr')
                    ->whereDate('start_date', '<=', now())
                    ->whereDate('end_date', '>=', now())
                    ->count();

    // Data for Employee Monitoring Table
    $employees = \App\Models\User::select('id', 'name', 'email', 'phone_number', 'join_date', 'role', 'leave_quota_used_this_month')
                 ->orderBy('name')
                 ->get();
    
    // Data for Recent Activity / Approvals (unique per user, latest only)
    $recentActivityRaw = \App\Models\LeaveRequest::with('user')
                      ->latest()
                      ->take(50) // Take more to ensure we have 10 unique users
                      ->get();
    
    // Filter to keep only latest per user
    $seenUsers = [];
    $recentActivity = $recentActivityRaw->filter(function($activity) use (&$seenUsers) {
        if (!in_array($activity->user_id, $seenUsers)) {
            $seenUsers[] = $activity->user_id;
            return true;
        }
        return false;
    })->take(10); // Take top 10 unique users

    // Calendar data - Get approved leaves for current month
    $currentMonth = now()->month;
    $currentYear = now()->year;
    
    // Clear session calendar data when visiting main dashboard
    session()->forget(['calendar_month', 'calendar_year']);
    
    $approvedLeaves = \App\Models\LeaveRequest::where('status', 'terjadwal')
                      ->whereYear('start_date', $currentYear)
                      ->whereMonth('start_date', $currentMonth)
                      ->orWhere(function ($query) use ($currentYear, $currentMonth) {
                          $query->where('status', 'terjadwal')
                                ->whereYear('end_date', $currentYear)
                                ->whereMonth('end_date', $currentMonth);
                      })
                      ->with('user')
                      ->get();

    // Build calendar data array - store full leave details
    $calendarData = [];
    foreach ($approvedLeaves as $leave) {
        $startDate = \Carbon\Carbon::parse($leave->start_date);
        $endDate = \Carbon\Carbon::parse($leave->end_date);
        
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            if ($date->month == $currentMonth && $date->year == $currentYear) {
                $day = $date->day;
                if (!isset($calendarData[$day])) {
                    $calendarData[$day] = [];
                }
                $calendarData[$day][] = [
                    'name' => $leave->user->name,
                    'email' => $leave->user->email,
                    'phone' => $leave->user->phone_number ?? '-',
                    'type' => $leave->type,
                    'reason' => $leave->reason ?? '-',
                ];
            }
        }
    }

    return view('dashboard', compact('totalEmployees', 'pendingRequestsCount', 'onLeaveToday', 'employees', 'recentActivity', 'calendarData'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard/calendar', function (\Illuminate\Http\Request $request) {
    $month = $request->query('month');
    $year = $request->query('year');
    
    // Validate month and year
    if (!$month || !$year || !is_numeric($month) || !is_numeric($year)) {
        return redirect()->route('dashboard');
    }
    
    $month = (int)$month;
    $year = (int)$year;
    
    // Validate range (2 years back to 2 years forward)
    $minDate = now()->subYears(2)->startOfYear();
    $maxDate = now()->addYears(2)->endOfYear();
    $requestedDate = \Carbon\Carbon::create($year, $month, 1);
    
    if ($requestedDate->lt($minDate) || $requestedDate->gt($maxDate)) {
        return redirect()->route('dashboard');
    }
    
    // Store in session
    session(['calendar_month' => $month, 'calendar_year' => $year]);
    
    // Admin / HRD Data Fetching
    $totalEmployees = \App\Models\User::count();
    $pendingRequestsCount = \App\Models\LeaveRequest::where('status', 'pending')->count();
    $onLeaveToday = \App\Models\LeaveRequest::where('status', 'approved_hr')
                    ->whereDate('start_date', '<=', now())
                    ->whereDate('end_date', '>=', now())
                    ->count();

    // Data for Employee Monitoring Table
    $employees = \App\Models\User::select('id', 'name', 'email', 'phone_number', 'join_date', 'role', 'leave_quota_used_this_month')
                 ->orderBy('name')
                 ->get();
    
    // Data for Recent Activity / Approvals (unique per user, latest only)
    $recentActivityRaw = \App\Models\LeaveRequest::with('user')
                      ->latest()
                      ->take(50) // Take more to ensure we have 10 unique users
                      ->get();
    
    // Filter to keep only latest per user
    $seenUsers = [];
    $recentActivity = $recentActivityRaw->filter(function($activity) use (&$seenUsers) {
        if (!in_array($activity->user_id, $seenUsers)) {
            $seenUsers[] = $activity->user_id;
            return true;
        }
        return false;
    })->take(10); // Take top 10 unique users

    // Calendar data - Get approved leaves for selected month
    $approvedLeaves = \App\Models\LeaveRequest::where('status', 'terjadwal')
                      ->whereYear('start_date', $year)
                      ->whereMonth('start_date', $month)
                      ->orWhere(function ($query) use ($year, $month) {
                          $query->where('status', 'terjadwal')
                                ->whereYear('end_date', $year)
                                ->whereMonth('end_date', $month);
                      })
                      ->with('user')
                      ->get();

    // Build calendar data array - store full leave details
    $calendarData = [];
    foreach ($approvedLeaves as $leave) {
        $startDate = \Carbon\Carbon::parse($leave->start_date);
        $endDate = \Carbon\Carbon::parse($leave->end_date);
        
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            if ($date->month == $month && $date->year == $year) {
                $day = $date->day;
                if (!isset($calendarData[$day])) {
                    $calendarData[$day] = [];
                }
                $calendarData[$day][] = [
                    'name' => $leave->user->name,
                    'email' => $leave->user->email,
                    'phone' => $leave->user->phone_number ?? '-',
                    'type' => $leave->type,
                ];
            }
        }
    }

    return view('dashboard', compact('totalEmployees', 'pendingRequestsCount', 'onLeaveToday', 'employees', 'recentActivity', 'calendarData'));
})->middleware(['auth', 'verified'])->name('dashboard.calendar');

Route::get('/dashboard/calendar-content', function (\Illuminate\Http\Request $request) {
    $month = (int)$request->query('month');
    $year = (int)$request->query('year');
    
    // Validate range (2 years back to 2 years forward)
    $minDate = now()->subYears(2)->startOfYear();
    $maxDate = now()->addYears(2)->endOfYear();
    $requestedDate = \Carbon\Carbon::create($year, $month, 1);
    
    if ($requestedDate->lt($minDate) || $requestedDate->gt($maxDate)) {
        return response()->json(['error' => 'Invalid date range'], 400);
    }
    
    // Get approved leaves for selected month
    $approvedLeaves = \App\Models\LeaveRequest::where('status', 'terjadwal')
                      ->whereYear('start_date', $year)
                      ->whereMonth('start_date', $month)
                      ->orWhere(function ($query) use ($year, $month) {
                          $query->where('status', 'terjadwal')
                                ->whereYear('end_date', $year)
                                ->whereMonth('end_date', $month);
                      })
                      ->with('user')
                      ->get();

    // Build calendar data array - store full leave details
    $calendarData = [];
    foreach ($approvedLeaves as $leave) {
        $startDate = \Carbon\Carbon::parse($leave->start_date);
        $endDate = \Carbon\Carbon::parse($leave->end_date);
        
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            if ($date->month == $month && $date->year == $year) {
                $day = $date->day;
                if (!isset($calendarData[$day])) {
                    $calendarData[$day] = [];
                }
                $calendarData[$day][] = [
                    'name' => $leave->user->name,
                    'email' => $leave->user->email,
                    'phone' => $leave->user->phone_number ?? '-',
                    'type' => $leave->type,
                ];
            }
        }
    }

    // Generate calendar HTML
    $displayDate = \Carbon\Carbon::create($year, $month, 1);
    $prevMonth = $displayDate->copy()->subMonth();
    $nextMonth = $displayDate->copy()->addMonth();
    $firstDay = $displayDate->copy()->startOfMonth();
    $lastDay = $displayDate->copy()->endOfMonth();
    $daysInMonth = $lastDay->day;
    $startWeekday = $firstDay->dayOfWeek;
    
    $html = '';
    
    // Empty cells for days before month starts
    for ($i = 0; $i < $startWeekday; $i++) {
        $html .= '<div class="h-24 bg-gray-50 rounded-lg border border-gray-100"></div>';
    }
    
    // Days of month
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $checkDate = \Carbon\Carbon::create($year, $month, $day);
        $isToday = now()->format('Y-m-d') === $checkDate->format('Y-m-d');
        $hasLeave = isset($calendarData[$day]) && count($calendarData[$day]) > 0;
        $leaveEmployees = $calendarData[$day] ?? [];
        
        $borderClass = $isToday ? 'border-blue-400 bg-blue-50' : ($hasLeave ? 'border-amber-300 bg-amber-50' : 'border-gray-200 bg-white');
        $dayNumberClass = $isToday ? 'text-blue-600' : ($hasLeave ? 'text-amber-600' : 'text-gray-900');
        
        $html .= '<div class="h-24 rounded-lg border-2 ' . $borderClass . ' p-2 flex flex-col hover:shadow-md transition-shadow cursor-pointer relative group">';
        $html .= '<div class="text-sm font-semibold ' . $dayNumberClass . '">' . $day . '</div>';
        
        if ($hasLeave) {
            $html .= '<div class="mt-1 flex-1 min-h-0"><div class="flex flex-wrap gap-1">';
            foreach (array_slice($leaveEmployees, 0, 2) as $employee) {
                $html .= '<span class="text-[10px] bg-amber-200 text-amber-800 px-1.5 py-0.5 rounded font-medium truncate">' . \Illuminate\Support\Str::limit($employee['name'], 8, '') . '</span>';
            }
            if (count($leaveEmployees) > 2) {
                $html .= '<span class="text-[10px] bg-amber-200 text-amber-800 px-1.5 py-0.5 rounded font-medium">+' . (count($leaveEmployees) - 2) . '</span>';
            }
            $html .= '</div></div>';
            
            // Tooltip with employee details
            $html .= '<div class="hidden group-hover:block absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 z-50 pointer-events-none">';
            $html .= '<div class="bg-gray-900 text-white text-xs rounded py-3 px-4 min-w-max">';
            $html .= '<div class="font-semibold mb-2 border-b border-gray-700 pb-2">Data Karyawan Cuti:</div>';
            foreach ($leaveEmployees as $idx => $employee) {
                $html .= '<div class="mb-2">';
                $html .= '<div class="font-semibold">' . $employee['name'] . '</div>';
                $html .= '<div class="text-gray-400 text-[11px]">' . $employee['email'] . '</div>';
                $html .= '<div class="text-gray-400 text-[11px]">📞 ' . $employee['phone'] . '</div>';
                
                // Show leave type label
                $typeLabel = $employee['type'] === 'monthly' ? 'Cuti Bulanan' : 'Cuti Tambahan';
                $html .= '<div class="text-yellow-300 text-[11px] font-medium mt-1">📅 ' . $typeLabel . '</div>';
                
                // Show reason if additional leave
                if ($employee['type'] === 'additional' && isset($employee['reason']) && $employee['reason'] !== '-') {
                    $html .= '<div class="text-blue-300 text-[11px] italic mt-1">"' . htmlspecialchars($employee['reason']) . '"</div>';
                }
                
                $html .= '</div>';
                if ($idx < count($leaveEmployees) - 1) {
                    $html .= '<div class="border-t border-gray-700 my-2"></div>';
                }
            }
            $html .= '</div>';
            $html .= '<div class="absolute top-full left-1/2 transform -translate-x-1/2 border-4 border-transparent border-t-gray-900"></div></div>';
        }
        
        $html .= '</div>';
    }
    
    return response()->json([
        'html' => $html,
        'monthYear' => $displayDate->locale('id')->translatedFormat('F Y'),
        'prevMonth' => $prevMonth->month,
        'prevYear' => $prevMonth->year,
        'nextMonth' => $nextMonth->month,
        'nextYear' => $nextMonth->year,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard.calendar-content');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Export Routes
    Route::get('/export/report', [\App\Http\Controllers\ExportController::class, 'exportReport'])->name('export.report');

    // Leave Request Routes
    Route::resource('leave_requests', \App\Http\Controllers\LeaveRequestController::class)->only(['index', 'create', 'store']);
    
    // Employees Routes
    Route::get('/employees', function () {
        $employees = \App\Models\User::select('id', 'name', 'email', 'phone_number', 'join_date', 'role', 'leave_quota_used_this_month')
                     ->orderBy('name')
                     ->get();
        return view('employees.index', compact('employees'));
    })->name('employees.index');
    
    Route::get('/employees/create', function () {
        return view('employees.create');
    })->name('employees.create');
    
    Route::post('/employees', function () {
        $rules = [
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'phone_number' => 'nullable|string',
            'role' => 'required|in:admin,produksi,manajemen,hrd,divisi_it,warehouse,stin,bod,sales'
        ];
        
        // Password required only for admin role
        if (request()->role === 'admin') {
            $rules['password'] = 'required|string|min:6';
        } else {
            $rules['password'] = 'nullable|string|min:6';
        }
        
        $validated = request()->validate($rules);
        
        // Generate default password if not provided
        $validated['password'] = $validated['password'] ? bcrypt($validated['password']) : bcrypt('password123');
        $validated['leave_quota_current_month'] = 1;
        $validated['leave_quota_used_this_month'] = 0;
        
        \App\Models\User::create($validated);
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil ditambahkan');
    })->name('employees.store');
    
    Route::get('/employees/{id}/edit', function ($id) {
        $employee = \App\Models\User::findOrFail($id);
        return view('employees.edit', compact('employee'));
    })->name('employees.edit');
    
    Route::patch('/employees/{id}', function ($id) {
        $employee = \App\Models\User::findOrFail($id);
        $employee->update(request()->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone_number' => 'nullable|string',
            'role' => 'required|in:admin,produksi,manajemen,hrd,divisi_it,warehouse,stin,bod,sales'
        ]));
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil diperbarui');
    })->name('employees.update');
    
    Route::delete('/employees/{id}', function ($id) {
        $employee = \App\Models\User::findOrFail($id);
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil dihapus');
    })->name('employees.destroy');

    // Additional Leave Requests
    Route::get('/additional-leave/create', function () {
        return view('additional_leave.create');
    })->name('additional_leave.create');
    
    Route::post('/additional-leave', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'start_date' => 'required|date|after_or_equal:' . now()->addDays(3)->format('Y-m-d'),
            'end_date' => 'required|date|after_or_equal:start_date',
            'leave_type' => 'required|in:annual,sick,personal,other',
            'reason' => 'required|string|max:500',
        ]);

        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate = \Carbon\Carbon::parse($request->end_date);
        $daysCount = $startDate->diffInDays($endDate) + 1;

        auth()->user()->leaveRequests()->create([
            'start_date' => $startDate,
            'end_date' => $endDate,
            'days_count' => $daysCount,
            'reason' => $request->reason,
            'type' => $request->leave_type,
            'status' => 'pending_admin',
        ]);

        return redirect()->route('leave_requests.index')->with('success', 'Pengajuan cuti tambahan berhasil dikirim. Menunggu persetujuan admin.');
    })->name('additional_leave.store');

    // Admin Leave Request Management
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin/leave-requests', [\App\Http\Controllers\AdminLeaveRequestController::class, 'index'])->name('admin.leave_requests');
        
        Route::post('/admin/leave-requests/{id}/approve', [\App\Http\Controllers\AdminLeaveRequestController::class, 'approve'])->name('admin.leave_requests.approve');
        
        Route::post('/admin/leave-requests/{id}/reject', [\App\Http\Controllers\AdminLeaveRequestController::class, 'reject'])->name('admin.leave_requests.reject');
    });
});

// API Routes for employees
Route::middleware('auth')->group(function () {
    Route::get('/api/employees/{employeeId}/leave-requests', function ($employeeId) {
        $leaveRequests = \App\Models\LeaveRequest::where('user_id', $employeeId)
            ->latest()
            ->get(['start_date', 'end_date', 'days_count', 'status', 'type']);
        
        return response()->json($leaveRequests->map(function($leave) {
            return [
                'start_date' => $leave->start_date->format('d M Y'),
                'end_date' => $leave->end_date->format('d M Y'),
                'days_count' => $leave->days_count,
                'status' => $leave->status,
                'type' => $leave->type,
            ];
        }));
    });
});

require __DIR__.'/auth.php';

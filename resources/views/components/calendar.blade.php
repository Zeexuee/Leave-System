<!-- Calendar Component -->
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100" id="calendar-container">
    <!-- DEBUG: Calendar Data Info -->
    @php
        $debugCalendarCount = isset($calendarData) ? count($calendarData) : 0;
        // Echo as HTML comment for debugging
    @endphp
    <!-- DEBUG: calendarData has {{ $debugCalendarCount }} days -->
    
    @php
        $displayMonth = session('calendar_month') ?? now()->month;
        $displayYear = session('calendar_year') ?? now()->year;
        $displayDate = \Carbon\Carbon::create($displayYear, $displayMonth, 1);
        $prevMonth = $displayDate->copy()->subMonth();
        $nextMonth = $displayDate->copy()->addMonth();
    @endphp
    
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-base font-semibold text-gray-900">Kalender Cuti</h3>
            <p class="text-xs text-gray-400 mt-1">Lihat histori cuti karyawan.</p>
        </div>
        <div class="flex items-center gap-4">
            <!-- Month/Year Display with Navigation -->
            <div class="flex items-center gap-3">
                <button type="button" 
                        data-prev-month="{{ $prevMonth->month }}" 
                        data-prev-year="{{ $prevMonth->year }}"
                        onclick="changeCalendarMonth(this.dataset.prevMonth, this.dataset.prevYear)"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg hover:bg-gray-100 transition-colors text-gray-600 hover:text-gray-900">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <span class="text-sm font-medium text-gray-600 min-w-[120px] text-center" id="calendar-month-year">
                    {{ $displayDate->locale('id')->translatedFormat('F Y') }}
                </span>
                <button type="button" 
                        data-next-month="{{ $nextMonth->month }}" 
                        data-next-year="{{ $nextMonth->year }}"
                        onclick="changeCalendarMonth(this.dataset.nextMonth, this.dataset.nextYear)"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg hover:bg-gray-100 transition-colors text-gray-600 hover:text-gray-900">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Calendar -->
    <div class="space-y-4" id="calendar-content">
        <!-- Days of week header -->
        <div class="grid grid-cols-7 gap-2 mb-2">
            @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $day)
                <div class="text-center text-xs font-semibold text-gray-500 py-2">{{ $day }}</div>
            @endforeach
        </div>

        <!-- Calendar days -->
        <div class="grid grid-cols-7 gap-2" id="calendar-days">
            @php
                $firstDay = $displayDate->copy()->startOfMonth();
                $lastDay = $displayDate->copy()->endOfMonth();
                $daysInMonth = $lastDay->day;
                $startWeekday = $firstDay->dayOfWeek; // 0 = Sunday
            @endphp

            <!-- Empty cells for days before month starts -->
            @for ($i = 0; $i < $startWeekday; $i++)
                <div class="h-24 bg-gray-50 rounded-lg border border-gray-100"></div>
            @endfor

            <!-- Days of month -->
            @for ($day = 1; $day <= $daysInMonth; $day++)
                @php
                    $checkDate = \Carbon\Carbon::create($displayYear, $displayMonth, $day);
                    $isToday = now()->format('Y-m-d') === $checkDate->format('Y-m-d');
                    $hasLeave = isset($calendarData[$day]) && count($calendarData[$day]) > 0;
                    $leaveEmployees = $calendarData[$day] ?? [];
                @endphp
                <div class="h-24 rounded-lg border-2 {{ $isToday ? 'border-blue-400 bg-blue-50' : ($hasLeave ? 'border-amber-300 bg-amber-50' : 'border-gray-200 bg-white') }} p-2 flex flex-col hover:shadow-md transition-shadow cursor-pointer relative group">
                    <!-- Day number -->
                    <div class="text-sm font-semibold {{ $isToday ? 'text-blue-600' : ($hasLeave ? 'text-amber-600' : 'text-gray-900') }}">
                        {{ $day }}
                    </div>

                    <!-- Leave indicator badge -->
                    @if ($hasLeave)
                        <div class="mt-1 flex-1 min-h-0">
                            <div class="flex flex-wrap gap-1">
                                @foreach (array_slice($leaveEmployees, 0, 2) as $employee)
                                    <span class="text-[10px] bg-amber-200 text-amber-800 px-1.5 py-0.5 rounded font-medium truncate">
                                        {{ Str::limit(is_array($employee) ? $employee['name'] : $employee, 8, '') }}
                                    </span>
                                @endforeach
                                @if (count($leaveEmployees) > 2)
                                    <span class="text-[10px] bg-amber-200 text-amber-800 px-1.5 py-0.5 rounded font-medium">
                                        +{{ count($leaveEmployees) - 2 }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Tooltip showing all employees with details -->
                        <div class="hidden group-hover:block absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 z-50 pointer-events-none">
                            <div class="bg-gray-900 text-white text-xs rounded py-3 px-4 min-w-max">
                                <div class="font-semibold mb-2 border-b border-gray-700 pb-2">Data Karyawan Cuti:</div>
                                @foreach ($leaveEmployees as $idx => $employee)
                                    <div class="mb-2">
                                        <div class="font-semibold">{{ is_array($employee) ? $employee['name'] : $employee }}</div>
                                        @if(is_array($employee))
                                            <div class="text-gray-400 text-[11px]">{{ $employee['email'] }}</div>
                                            <div class="text-gray-400 text-[11px]">📞 {{ $employee['phone'] }}</div>
                                            <div class="text-yellow-300 text-[11px] font-medium mt-1">📅 {{ $employee['type'] === 'monthly' ? 'Cuti Bulanan' : 'Cuti Tambahan' }}</div>
                                            @if($employee['type'] === 'additional' && isset($employee['reason']) && $employee['reason'] !== '-')
                                                <div class="text-blue-300 text-[11px] italic mt-1">"{{ $employee['reason'] }}"</div>
                                            @endif
                                        @endif
                                    </div>
                                    @if ($idx < count($leaveEmployees) - 1)
                                        <div class="border-t border-gray-700 my-2"></div>
                                    @endif
                                @endforeach
                            </div>
                            <div class="absolute top-full left-1/2 transform -translate-x-1/2 border-4 border-transparent border-t-gray-900"></div>
                        </div>
                    @endif
                </div>
            @endfor
        </div>
    </div>

    <!-- Legend -->
    <div class="mt-6 pt-6 border-t border-gray-200 flex flex-wrap gap-6">
        <div class="flex items-center gap-2">
            <div class="w-4 h-4 rounded border-2 border-blue-400 bg-blue-50"></div>
            <span class="text-sm text-gray-600">Hari Ini</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-4 h-4 rounded border-2 border-amber-300 bg-amber-50"></div>
            <span class="text-sm text-gray-600">Ada Cuti</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-4 h-4 rounded border-2 border-gray-200 bg-white"></div>
            <span class="text-sm text-gray-600">Tidak Ada Cuti</span>
        </div>
    </div>
</div>

<script>
function changeCalendarMonth(month, year) {
    fetch(`/dashboard/calendar-content?month=${month}&year=${year}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('calendar-month-year').textContent = data.monthYear;
            document.getElementById('calendar-days').innerHTML = data.html;
            
            // Update navigation buttons
            const prevBtn = document.querySelector('[data-prev-month]');
            const nextBtn = document.querySelector('[data-next-month]');
            prevBtn.dataset.prevMonth = data.prevMonth;
            prevBtn.dataset.prevYear = data.prevYear;
            nextBtn.dataset.nextMonth = data.nextMonth;
            nextBtn.dataset.nextYear = data.nextYear;
        })
        .catch(error => console.error('Error:', error));
}
</script>

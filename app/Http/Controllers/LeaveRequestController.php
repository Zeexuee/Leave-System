<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $leaves = auth()->user()->leaveRequests()->orderBy('created_at', 'desc')->get();
        return view('leave_requests.index', compact('leaves'));
    }

    public function create()
    {
        return view('leave_requests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:255',
        ]);

        $user = auth()->user();
        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate = \Carbon\Carbon::parse($request->end_date);
        
        // Calculate days count
        $daysCount = $startDate->diffInDays($endDate) + 1;

        // Check: Only 1 day per month allowed
        if ($daysCount > 1) {
            return back()->withErrors(['end_date' => 'Cuti hanya boleh 1 hari per bulan. Silakan pilih tanggal yang sama untuk start_date dan end_date.'])->withInput();
        }

        // Check: Can take leave this month?
        if (!$user->canTakeLeaveThisMonth()) {
            return back()->withErrors(['start_date' => 'Anda sudah menggunakan kuota cuti (1 hari) di bulan ini. Silakan coba lagi bulan depan.'])->withInput();
        }

        // Create leave request
        $user->leaveRequests()->create([
            'start_date' => $startDate,
            'end_date' => $endDate,
            'days_count' => $daysCount,
            'reason' => $request->reason,
            'type' => 'annual',
            'status' => 'pending',
        ]);

        // Mark monthly leave as used
        $user->useMonthlyLeave();

        return redirect()->route('leave_requests.index')->with('success', 'Pengajuan cuti berhasil dikirim. Kuota cuti bulan ini telah terpakai.');
    }
}

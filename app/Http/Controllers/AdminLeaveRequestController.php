<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class AdminLeaveRequestController extends Controller
{
    /**
     * Display leave requests for admin approval
     */
    public function index(Request $request)
    {
        $status = $request->query('status') ?? 'pending';
        
        $query = LeaveRequest::with('user');
        
        if ($status === 'pending') {
            // Show both pending monthly and pending additional leave
            $query->whereIn('status', ['pending', 'pending_admin']);
        } elseif ($status === 'approved') {
            // Show scheduled/approved leave
            $query->where('status', 'terjadwal');
        } elseif ($status === 'rejected') {
            $query->where('status', 'rejected');
        }
        
        $leaveRequests = $query->latest()->get();
        
        // Count all statuses (both monthly and additional)
        $pendingCount = LeaveRequest::whereIn('status', ['pending', 'pending_admin'])->count();
        $approvedCount = LeaveRequest::where('status', 'terjadwal')->count();
        $rejectedCount = LeaveRequest::where('status', 'rejected')->count();
        
        return view('admin.leave_requests', compact('leaveRequests', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }

    /**
     * Approve a leave request and update user data
     */
    public function approve($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);
        $user = $leaveRequest->user;
        
        // Only allow approval for pending requests
        if (!in_array($leaveRequest->status, ['pending', 'pending_admin'])) {
            return back()->with('error', 'Hanya permohonan yang pending yang dapat disetujui.');
        }
        
        // Check for duplicate monthly leave in same month
        if ($leaveRequest->status === 'pending') {
            $duplicateMonthlyLeave = LeaveRequest::where('user_id', $user->id)
                ->where('id', '!=', $leaveRequest->id)
                ->where('status', 'terjadwal')  // Check approved leaves
                ->whereMonth('start_date', $leaveRequest->start_date->month)
                ->whereYear('start_date', $leaveRequest->start_date->year)
                ->first();
            
            if ($duplicateMonthlyLeave) {
                // Auto-reject this leave request
                $leaveRequest->update([
                    'status' => 'rejected',
                    'rejection_reason' => 'AUTO-REJECT: Sudah ada pengajuan cuti bulanan lain yang disetujui di bulan ini. Hanya 1 cuti bulanan per bulan yang diperbolehkan.'
                ]);
                
                return back()->with('error', 'Pengajuan cuti DITOLAK OTOMATIS! Karyawan sudah memiliki cuti bulanan lain yang disetujui di bulan ini. Hanya 1 cuti bulanan per bulan yang diperbolehkan.');
            }
        }
        
        // SAVE the original status BEFORE updating
        $originalStatus = $leaveRequest->status;
        
        // Update leave request status to "terjadwal" (scheduled)
        $leaveRequest->update(['status' => 'terjadwal']);
        
        // Update user data when leave is approved based on ORIGINAL status
        if ($originalStatus === 'pending') {
            // Monthly leave - deduct from monthly quota
            $remainingQuota = $user->leave_quota_current_month - $user->leave_quota_used_this_month;
            if ($remainingQuota >= $leaveRequest->days_count) {
                $user->update([
                    'leave_quota_used_this_month' => $user->leave_quota_used_this_month + $leaveRequest->days_count,
                    'last_leave_date' => now()->startOfDay(),
                ]);
            } else {
                return back()->with('warning', 'Kuota bulanan tidak cukup. Status diupdate tapi quota tidak berkurang.');
            }
        } elseif ($originalStatus === 'pending_admin') {
            // Additional leave - just update last_leave_date
            $user->update([
                'last_leave_date' => now()->startOfDay(),
            ]);
        }
        
        // Send WhatsApp notification to employee
        WhatsAppService::sendApprovalNotification($user, $leaveRequest);
        
        return back()->with('success', 'Pengajuan cuti disetujui. Status diperbarui ke terjadwal dan data karyawan diupdate.');
    }

    /**
     * Reject a leave request
     */
    public function reject(Request $request, $id)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);
        
        $leaveRequest = LeaveRequest::findOrFail($id);
        $user = $leaveRequest->user;
        
        $leaveRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);
        
        // Send WhatsApp rejection notification to employee
        WhatsAppService::sendRejectionNotification($user, $leaveRequest, $request->rejection_reason);
        
        return back()->with('success', 'Pengajuan cuti ditolak.');
    }

    /**
     * Check if employee already has monthly leave this month
     */
    private function hasMonthlyLeaveThisMonth($userId, $excludeLeaveId = null)
    {
        $query = LeaveRequest::where('user_id', $userId)
            ->where('status', 'pending')
            ->whereMonth('start_date', now()->month)
            ->whereYear('start_date', now()->year);
        
        if ($excludeLeaveId) {
            $query->where('id', '!=', $excludeLeaveId);
        }
        
        return $query->exists();
    }
}

<?php

/**
 * Test WhatsApp Integration
 * 
 * Usage:
 * php artisan tinker < tests/whatsapp_test.php
 * OR manually in artisan tinker:
 * >>> $employee = App\Models\User::find(1);
 * >>> $leave = App\Models\LeaveRequest::find(1);
 * >>> App\Services\WhatsAppService::sendApprovalNotification($employee, $leave);
 */

use App\Models\User;
use App\Models\LeaveRequest;
use App\Services\WhatsAppService;

// Get employee with leave request
$employee = User::whereNotNull('phone_number')->first();
$leave = LeaveRequest::where('status', 'terjadwal')->first();

if (!$employee || !$leave) {
    echo "❌ Please create a user with phone number and a terjadwal leave request first.\n";
    exit;
}

echo "=== WhatsApp Service Test ===\n";
echo "Employee: {$employee->name}\n";
echo "Phone: {$employee->phone_number}\n";
echo "Leave Period: {$leave->start_date->format('d-m-Y')} s/d {$leave->end_date->format('d-m-Y')}\n";
echo "Days: {$leave->days_count}\n";
echo "\n";

// Test approval notification
echo "📱 Testing Approval Notification...\n";
$result = WhatsAppService::sendApprovalNotification($employee, $leave);
echo $result ? "✅ Success!\n" : "❌ Failed!\n";

// Test rejection notification
echo "\n📱 Testing Rejection Notification...\n";
$result = WhatsAppService::sendRejectionNotification($employee, $leave, "Sudah ada cuti di periode yang sama");
echo $result ? "✅ Success!\n" : "❌ Failed!\n";

echo "\n💾 Check logs/laravel.log for detailed output\n";

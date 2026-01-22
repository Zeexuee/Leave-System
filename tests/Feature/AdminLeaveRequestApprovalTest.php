<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\LeaveRequest;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminLeaveRequestApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $employee;

    public function setUp(): void
    {
        parent::setUp();

        // Create admin user
        $this->admin = User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'is_admin' => true,
            'leave_quota_current_month' => 1,
            'leave_quota_used_this_month' => 0,
            'leave_balance' => 12,
        ]);

        // Create employee user
        $this->employee = User::factory()->create([
            'name' => 'Employee Test',
            'email' => 'employee@test.com',
            'is_admin' => false,
            'leave_quota_current_month' => 1,
            'leave_quota_used_this_month' => 0,
            'leave_balance' => 12,
        ]);
    }

    /** @test */
    public function admin_can_approve_monthly_leave_and_update_user_quota()
    {
        // Create monthly leave request
        $leaveRequest = LeaveRequest::create([
            'user_id' => $this->employee->id,
            'start_date' => now(),
            'end_date' => now(),
            'days_count' => 1,
            'reason' => 'Cuti bulanan test',
            'type' => 'annual',
            'status' => 'pending',
        ]);

        // Store original status to verify it was properly detected
        $this->assertEquals('pending', $leaveRequest->status);

        // Approve the leave request
        $response = $this->actingAs($this->admin)
            ->post(route('admin.leave_requests.approve', $leaveRequest->id));

        // Verify response
        $response->assertSessionHas('success');

        // Verify leave request status updated
        $this->assertEquals('terjadwal', $leaveRequest->fresh()->status);

        // Verify employee quota updated
        $employee = $this->employee->fresh();
        $this->assertEquals(1, $employee->leave_quota_used_this_month);
        $this->assertNotNull($employee->last_leave_date);
    }

    /** @test */
    public function admin_can_approve_additional_leave_and_reduce_annual_balance()
    {
        // Create additional leave request
        $leaveRequest = LeaveRequest::create([
            'user_id' => $this->employee->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(7),
            'days_count' => 3,
            'reason' => 'Cuti tambahan test',
            'type' => 'personal',
            'status' => 'pending_admin',
        ]);

        // Approve the leave request
        $response = $this->actingAs($this->admin)
            ->post(route('admin.leave_requests.approve', $leaveRequest->id));

        // Verify response
        $response->assertSessionHas('success');

        // Verify leave request status updated
        $this->assertEquals('terjadwal', $leaveRequest->fresh()->status);

        // Verify employee annual balance reduced
        $employee = $this->employee->fresh();
        $this->assertEquals(9, $employee->leave_balance); // 12 - 3
        $this->assertNotNull($employee->last_leave_date);
    }

    /** @test */
    public function admin_can_reject_leave_request_with_reason()
    {
        $leaveRequest = LeaveRequest::create([
            'user_id' => $this->employee->id,
            'start_date' => now(),
            'end_date' => now(),
            'days_count' => 1,
            'reason' => 'Cuti test',
            'type' => 'annual',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.leave_requests.reject', $leaveRequest->id), [
                'rejection_reason' => 'Ada kebutuhan urgent'
            ]);

        $response->assertSessionHas('success');

        $leaveRequest = $leaveRequest->fresh();
        $this->assertEquals('rejected', $leaveRequest->status);
        $this->assertEquals('Ada kebutuhan urgent', $leaveRequest->rejection_reason);
    }

    /** @test */
    public function user_quota_not_updated_if_insufficient_quota()
    {
        // Employee dengan kuota bulanan habis
        $this->employee->update(['leave_quota_used_this_month' => 1]);

        $leaveRequest = LeaveRequest::create([
            'user_id' => $this->employee->id,
            'start_date' => now(),
            'end_date' => now(),
            'days_count' => 1,
            'reason' => 'Cuti tambahan',
            'type' => 'annual',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.leave_requests.approve', $leaveRequest->id));

        $response->assertSessionHas('success');

        // Status tetap diupdate tapi quota tidak berubah
        $this->assertEquals('terjadwal', $leaveRequest->fresh()->status);
        $this->assertEquals(1, $this->employee->fresh()->leave_quota_used_this_month);
    }
}

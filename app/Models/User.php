<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'join_date',
        'manager_id',
        'phone_number',
        'leave_quota_current_month',
        'leave_quota_used_this_month',
        'last_leave_date',
        'leave_balance',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'join_date' => 'date',
            'last_leave_date' => 'date',
        ];
    }

    /**
     * Get remaining leave quota for current month
     */
    public function getMonthlyLeaveRemaining()
    {
        $this->resetMonthlyQuotaIfNeeded();
        return $this->leave_quota_current_month - $this->leave_quota_used_this_month;
    }

    /**
     * Reset monthly quota if it's a new month
     */
    public function resetMonthlyQuotaIfNeeded()
    {
        // Check if last leave date is in a different month
        if ($this->last_leave_date) {
            $lastMonth = \Carbon\Carbon::parse($this->last_leave_date)->month;
            $currentMonth = now()->month;
            $lastYear = \Carbon\Carbon::parse($this->last_leave_date)->year;
            $currentYear = now()->year;

            if ($lastMonth !== $currentMonth || $lastYear !== $currentYear) {
                // Different month/year, reset the quota
                $this->leave_quota_used_this_month = 0;
                $this->save();
            }
        }
    }

    /**
     * Check if user can take leave this month
     */
    public function canTakeLeaveThisMonth()
    {
        $this->resetMonthlyQuotaIfNeeded();
        return $this->getMonthlyLeaveRemaining() > 0;
    }

    /**
     * Mark leave as used (1 day per month only)
     */
    public function useMonthlyLeave()
    {
        if ($this->canTakeLeaveThisMonth()) {
            $this->leave_quota_used_this_month = 1;
            $this->last_leave_date = now()->startOfDay();
            $this->save();
            return true;
        }
        return false;
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function subordinates()
    {
        return $this->hasMany(User::class, 'manager_id');
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }
}

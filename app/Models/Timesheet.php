<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Timesheet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'check_in',
        'check_out',
        'break_start',
        'break_end',
        'total_hours',
        'break_duration',
        'notes',
        'status',        // 'present', 'absent', 'half_day', 'late', 'on_leave'
        'is_late',
        'overtime_hours',
        'location_check_in',
        'location_check_out',
        'ip_address',
    ];

    protected $casts = [
        'date'           => 'date',
        'check_in'       => 'datetime',
        'check_out'      => 'datetime',
        'break_start'    => 'datetime',
        'break_end'      => 'datetime',
        'total_hours'    => 'float',
        'break_duration' => 'float',
        'overtime_hours' => 'float',
        'is_late'        => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeToday($query)
    {
        return $query->whereDate('date', today());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('date', now()->month)
                     ->whereYear('date', now()->year);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers / Business Logic
    |--------------------------------------------------------------------------
    */

    /**
     * Standard work hours per day (configurable).
     */
    const STANDARD_HOURS = 8.0;
    const STANDARD_CHECK_IN  = '09:00:00';
    const LATE_THRESHOLD_MINS = 15;

    /**
     * Calculate and persist total_hours when checking out.
     */
    public function calculateTotalHours(): void
    {
        if (!$this->check_in || !$this->check_out) {
            return;
        }

        $workMinutes = $this->check_in->diffInMinutes($this->check_out);

        // Subtract break time if recorded
        $breakMinutes = 0;
        if ($this->break_start && $this->break_end) {
            $breakMinutes        = $this->break_start->diffInMinutes($this->break_end);
            $this->break_duration = round($breakMinutes / 60, 2);
        }

        $netMinutes        = $workMinutes - $breakMinutes;
        $this->total_hours = round($netMinutes / 60, 2);

        // Overtime = anything beyond standard hours
        $this->overtime_hours = max(0, round($this->total_hours - self::STANDARD_HOURS, 2));
    }

    /**
     * Determine whether the employee checked in late.
     */
    public function checkIfLate(): void
    {
        if (!$this->check_in) {
            return;
        }

        $standard  = Carbon::parse($this->date->format('Y-m-d') . ' ' . self::STANDARD_CHECK_IN);
        $threshold = $standard->copy()->addMinutes(self::LATE_THRESHOLD_MINS);

        $this->is_late = $this->check_in->gt($threshold);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getCheckInTimeAttribute(): ?string
    {
        return $this->check_in ? $this->check_in->format('h:i A') : null;
    }

    public function getCheckOutTimeAttribute(): ?string
    {
        return $this->check_out ? $this->check_out->format('h:i A') : null;
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'present'  => ['label' => 'Present',  'class' => 'badge-success'],
            'late'     => ['label' => 'Late',      'class' => 'badge-warning'],
            'absent'   => ['label' => 'Absent',    'class' => 'badge-danger'],
            'half_day' => ['label' => 'Half Day',  'class' => 'badge-info'],
            'on_leave' => ['label' => 'On Leave',  'class' => 'badge-secondary'],
            default    => ['label' => 'Unknown',   'class' => 'badge-secondary'],
        };
    }
}

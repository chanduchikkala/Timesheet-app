<?php

namespace App\Http\Controllers;

use App\Models\Timesheet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TimesheetController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Employee Actions
    |--------------------------------------------------------------------------
    */

    /**
     * Check In for the day.
     */
    public function checkIn(Request $request)
    {
        $user  = Auth::user();
        $today = today();

        // Prevent duplicate check-in
        $existing = $user->timesheets()->whereDate('date', $today)->first();
        if ($existing && $existing->check_in) {
            return back()->with('error', 'You have already checked in today.');
        }

        $now = now();

        // Determine late status
        $standard  = Carbon::parse($today->format('Y-m-d') . ' ' . Timesheet::STANDARD_CHECK_IN);
        $threshold = $standard->copy()->addMinutes(Timesheet::LATE_THRESHOLD_MINS);
        $isLate    = $now->gt($threshold);
        $status    = $isLate ? 'late' : 'present';

        $timesheet = Timesheet::create([
            'user_id'    => $user->id,
            'date'       => $today,
            'check_in'   => $now,
            'status'     => $status,
            'is_late'    => $isLate,
            'ip_address' => $request->ip(),
            'location_check_in' => $request->input('location'),
        ]);

        $message = $isLate
            ? 'Checked in at ' . $now->format('h:i A') . ' (Late by ' . $standard->diffInMinutes($now) . ' mins)'
            : 'Checked in successfully at ' . $now->format('h:i A');

        return back()->with('success', $message);
    }

    /**
     * Check Out for the day.
     */
    public function checkOut(Request $request)
    {
        $user  = Auth::user();
        $today = today();

        $timesheet = $user->timesheets()->whereDate('date', $today)->first();

        if (!$timesheet || !$timesheet->check_in) {
            return back()->with('error', 'You have not checked in today.');
        }

        if ($timesheet->check_out) {
            return back()->with('error', 'You have already checked out today.');
        }

        $timesheet->check_out          = now();
        $timesheet->location_check_out = $request->input('location');
        $timesheet->notes              = $request->input('notes');
        $timesheet->calculateTotalHours();

        // Update status to half-day if worked < 4 hours
        if ($timesheet->total_hours < 4 && $timesheet->status !== 'on_leave') {
            $timesheet->status = 'half_day';
        }

        $timesheet->save();

        return back()->with('success',
            'Checked out at ' . now()->format('h:i A') .
            '. Total: ' . number_format($timesheet->total_hours, 1) . ' hrs'
        );
    }

    /**
     * Start break.
     */
    public function startBreak(Request $request)
    {
        $user      = Auth::user();
        $timesheet = $user->timesheets()->whereDate('date', today())->first();

        if (!$timesheet || !$timesheet->check_in || $timesheet->check_out) {
            return back()->with('error', 'Cannot start break at this time.');
        }

        if ($timesheet->break_start) {
            return back()->with('error', 'Break already started.');
        }

        $timesheet->update(['break_start' => now()]);
        return back()->with('success', 'Break started at ' . now()->format('h:i A'));
    }

    /**
     * End break.
     */
    public function endBreak(Request $request)
    {
        $user      = Auth::user();
        $timesheet = $user->timesheets()->whereDate('date', today())->first();

        if (!$timesheet || !$timesheet->break_start || $timesheet->break_end) {
            return back()->with('error', 'No active break to end.');
        }

        $timesheet->update(['break_end' => now()]);
        $duration = $timesheet->break_start->diffInMinutes(now());
        return back()->with('success', 'Break ended. Duration: ' . $duration . ' mins');
    }

    /*
    |--------------------------------------------------------------------------
    | Timesheet Listing & Detail
    |--------------------------------------------------------------------------
    */

    /**
     * Employee's own timesheet history.
     */
    public function index(Request $request)
    {
        $user  = Auth::user();
        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        $timesheets = $user->timesheets()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date', 'desc')
            ->get();

        $summary = [
            'total_days'     => $timesheets->count(),
            'present'        => $timesheets->whereIn('status', ['present', 'late'])->count(),
            'absent'         => $timesheets->where('status', 'absent')->count(),
            'late'           => $timesheets->where('is_late', true)->count(),
            'total_hours'    => round($timesheets->sum('total_hours'), 1),
            'overtime_hours' => round($timesheets->sum('overtime_hours'), 1),
        ];

        $months = collect(range(1, 12))->map(fn($m) => [
            'value' => $m,
            'label' => Carbon::create(null, $m)->format('F'),
        ]);

        return view('timesheets.index', compact('timesheets', 'summary', 'month', 'year', 'months'));
    }

    /**
     * View a single timesheet.
     */
    public function show(Timesheet $timesheet)
    {
        $this->authorize('view', $timesheet);
        return view('timesheets.show', compact('timesheet'));
    }

    /**
     * Edit notes on own timesheet (employee).
     */
    public function edit(Timesheet $timesheet)
    {
        $this->authorize('update', $timesheet);
        return view('timesheets.edit', compact('timesheet'));
    }

    public function update(Request $request, Timesheet $timesheet)
    {
        $this->authorize('update', $timesheet);

        $data = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $timesheet->update($data);

        return redirect()->route('timesheets.index')
                         ->with('success', 'Timesheet notes updated.');
    }

    /*
    |--------------------------------------------------------------------------
    | Admin: All Employees
    |--------------------------------------------------------------------------
    */

    /**
     * Admin view of all timesheets.
     */
    public function adminIndex(Request $request)
    {
        $query = Timesheet::with('user');

        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        $timesheets = $query->orderBy('date', 'desc')
                            ->orderBy('check_in', 'desc')
                            ->paginate(25)
                            ->withQueryString();

        $employees = User::where('role', 'employee')
                         ->where('is_active', true)
                         ->orderBy('name')
                         ->get();

        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        return view('timesheets.admin-index', compact('timesheets', 'employees', 'month', 'year'));
    }

    /**
     * Admin manual edit of a timesheet.
     */
    public function adminEdit(Timesheet $timesheet)
    {
        return view('timesheets.admin-edit', compact('timesheet'));
    }

    public function adminUpdate(Request $request, Timesheet $timesheet)
    {
        $data = $request->validate([
            'check_in'  => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i'],
            'status'    => ['required', 'in:present,absent,late,half_day,on_leave'],
            'notes'     => ['nullable', 'string', 'max:1000'],
        ]);

        // Convert time inputs to full datetime
        if (!empty($data['check_in'])) {
            $timesheet->check_in = Carbon::parse($timesheet->date->format('Y-m-d') . ' ' . $data['check_in']);
        }
        if (!empty($data['check_out'])) {
            $timesheet->check_out = Carbon::parse($timesheet->date->format('Y-m-d') . ' ' . $data['check_out']);
        }

        $timesheet->status = $data['status'];
        $timesheet->notes  = $data['notes'] ?? $timesheet->notes;

        $timesheet->calculateTotalHours();
        $timesheet->checkIfLate();
        $timesheet->save();

        return redirect()->route('admin.timesheets.index')
                         ->with('success', 'Timesheet updated successfully.');
    }
}

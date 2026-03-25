<?php

namespace App\Http\Controllers;

use App\Models\Timesheet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Employee dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        // Today's timesheet
        $today = $user->timesheets()->whereDate('date', today())->first();

        // Current month stats
        $monthlyTimesheets = $user->timesheets()
            ->thisMonth()
            ->orderBy('date', 'desc')
            ->get();

        $stats = [
            'total_days'      => $monthlyTimesheets->count(),
            'present_days'    => $monthlyTimesheets->whereIn('status', ['present', 'late'])->count(),
            'late_days'       => $monthlyTimesheets->where('is_late', true)->count(),
            'total_hours'     => round($monthlyTimesheets->sum('total_hours'), 1),
            'overtime_hours'  => round($monthlyTimesheets->sum('overtime_hours'), 1),
            'absent_days'     => $monthlyTimesheets->where('status', 'absent')->count(),
        ];

        // Last 7 days for chart
        $last7Days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date      = now()->subDays($i);
            $timesheet = $user->timesheets()->whereDate('date', $date)->first();
            $last7Days->push([
                'day'   => $date->format('D'),
                'date'  => $date->format('M d'),
                'hours' => $timesheet?->total_hours ?? 0,
            ]);
        }

        // Recent timesheets
        $recentTimesheets = $user->timesheets()
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'user', 'today', 'stats', 'last7Days', 'recentTimesheets'
        ));
    }

    /**
     * Admin dashboard.
     */
    public function adminDashboard()
    {
        $today = today();

        // Today's overview
        $totalEmployees    = User::where('role', 'employee')->where('is_active', true)->count();
        $checkedInToday    = Timesheet::whereDate('date', $today)->whereNotNull('check_in')->count();
        $checkedOutToday   = Timesheet::whereDate('date', $today)->whereNotNull('check_out')->count();
        $lateToday         = Timesheet::whereDate('date', $today)->where('is_late', true)->count();

        // Recent activity - all employees today
        $todayTimesheets = Timesheet::with('user')
            ->whereDate('date', $today)
            ->orderBy('check_in', 'desc')
            ->get();

        // Monthly summary
        $monthlyStats = Timesheet::thisMonth()
            ->selectRaw('
                COUNT(*) as total_records,
                SUM(total_hours) as total_hours,
                SUM(overtime_hours) as total_overtime,
                AVG(total_hours) as avg_hours,
                SUM(CASE WHEN is_late = 1 THEN 1 ELSE 0 END) as late_count
            ')
            ->first();

        // Department breakdown
        $deptBreakdown = User::where('role', 'employee')
            ->where('is_active', true)
            ->selectRaw('department, COUNT(*) as count')
            ->groupBy('department')
            ->get();

        return view('dashboard.admin', compact(
            'totalEmployees', 'checkedInToday', 'checkedOutToday',
            'lateToday', 'todayTimesheets', 'monthlyStats', 'deptBreakdown'
        ));
    }
}

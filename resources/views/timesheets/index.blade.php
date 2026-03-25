@extends('layouts.app')

@section('title', 'My Timesheets')
@section('page-title', 'My Timesheets')

@section('content')

<!-- Month filter -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 22px;">
        <form method="GET" action="{{ route('timesheets.index') }}" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
            <select name="month" class="form-control" style="width:auto;">
                @foreach($months as $m)
                    <option value="{{ $m['value'] }}" {{ $month == $m['value'] ? 'selected' : '' }}>
                        {{ $m['label'] }}
                    </option>
                @endforeach
            </select>
            <select name="year" class="form-control" style="width:auto;">
                @foreach(range(date('Y'), date('Y') - 2) as $y)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
        </form>
    </div>
</div>

<!-- Summary stats -->
<div class="stat-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-label">Total Days</div>
        <div class="stat-value" style="font-size:1.5rem;">{{ $summary['total_days'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Present</div>
        <div class="stat-value" style="font-size:1.5rem;color:var(--success);">{{ $summary['present'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Absent</div>
        <div class="stat-value" style="font-size:1.5rem;color:var(--danger);">{{ $summary['absent'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Late</div>
        <div class="stat-value" style="font-size:1.5rem;color:var(--warning);">{{ $summary['late'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Hours</div>
        <div class="stat-value" style="font-size:1.5rem;color:var(--primary);">{{ $summary['total_hours'] }}h</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Overtime</div>
        <div class="stat-value" style="font-size:1.5rem;color:var(--warning);">{{ $summary['overtime_hours'] }}h</div>
    </div>
</div>

<!-- Timesheets table -->
<div class="card">
    <div class="card-header">
        <h3>Attendance Records — {{ \Carbon\Carbon::create(null, $month)->format('F') }} {{ $year }}</h3>
        <span style="font-size:.8rem;color:var(--gray-500);">{{ $timesheets->count() }} records</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Day</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Break</th>
                    <th>Total Hours</th>
                    <th>Overtime</th>
                    <th>Status</th>
                    <th>Notes</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($timesheets as $ts)
                    @php $badge = $ts->status_badge; @endphp
                    <tr>
                        <td style="font-weight:600;">{{ $ts->date->format('M d, Y') }}</td>
                        <td style="color:var(--gray-500);">{{ $ts->date->format('D') }}</td>
                        <td>
                            {{ $ts->check_in_time ?? '—' }}
                            @if($ts->is_late)
                                <span class="badge badge-warning" style="font-size:.65rem;margin-left:4px;">Late</span>
                            @endif
                        </td>
                        <td>{{ $ts->check_out_time ?? '—' }}</td>
                        <td>
                            @if($ts->break_duration > 0)
                                {{ number_format($ts->break_duration * 60, 0) }} min
                            @else
                                —
                            @endif
                        </td>
                        <td style="font-weight:600;">
                            {{ $ts->total_hours > 0 ? number_format($ts->total_hours, 1).'h' : '—' }}
                        </td>
                        <td>
                            @if($ts->overtime_hours > 0)
                                <span style="color:var(--warning);font-weight:600;">+{{ number_format($ts->overtime_hours,1) }}h</span>
                            @else
                                —
                            @endif
                        </td>
                        <td><span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span></td>
                        <td style="max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--gray-500);font-size:.8rem;">
                            {{ $ts->notes ?? '—' }}
                        </td>
                        <td>
                            <a href="{{ route('timesheets.edit', $ts) }}" class="btn btn-outline btn-sm">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align:center;padding:40px;color:var(--gray-400);">
                            <i class="fa-regular fa-calendar-xmark" style="font-size:2rem;display:block;margin-bottom:8px;"></i>
                            No records for this period.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@push('styles')
<style>
    .today-feed { display: flex; flex-direction: column; gap: 0; }
    .feed-item {
        display: flex; align-items: center; gap: 14px;
        padding: 13px 22px; border-bottom: 1px solid var(--gray-100);
    }
    .feed-item:last-child { border-bottom: none; }
    .feed-avatar { width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0; }
    .feed-name  { font-size: .875rem; font-weight: 600; color: var(--gray-800); }
    .feed-dept  { font-size: .75rem; color: var(--gray-500); }
    .feed-times { margin-left: auto; text-align: right; font-size: .78rem; color: var(--gray-600); }
    .feed-times span { display: block; }

    .dept-bar-wrap { display: flex; flex-direction: column; gap: 10px; }
    .dept-bar-item { }
    .dept-bar-label { display: flex; justify-content: space-between; font-size: .8rem; color: var(--gray-700); margin-bottom: 4px; }
    .dept-bar-track { background: var(--gray-100); border-radius: 4px; height: 8px; }
    .dept-bar-fill  { background: var(--primary); border-radius: 4px; height: 8px; transition: width .4s; }
</style>
@endpush

@section('content')

<!-- Stats row -->
<div class="stat-grid" style="grid-template-columns: repeat(4, 1fr);">
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-label">Total Employees</div>
            <div class="stat-icon icon-primary"><i class="fa-solid fa-users"></i></div>
        </div>
        <div class="stat-value">{{ $totalEmployees }}</div>
        <div class="stat-meta">Active headcount</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-label">Checked In Today</div>
            <div class="stat-icon icon-success"><i class="fa-solid fa-arrow-right-to-bracket"></i></div>
        </div>
        <div class="stat-value">{{ $checkedInToday }}</div>
        <div class="stat-meta">of {{ $totalEmployees }} employees</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-label">Late Today</div>
            <div class="stat-icon icon-warning"><i class="fa-solid fa-triangle-exclamation"></i></div>
        </div>
        <div class="stat-value">{{ $lateToday }}</div>
        <div class="stat-meta">Checked in late</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-label">Avg Hours / Day</div>
            <div class="stat-icon icon-info"><i class="fa-solid fa-chart-line"></i></div>
        </div>
        <div class="stat-value">{{ number_format($monthlyStats->avg_hours ?? 0, 1) }}</div>
        <div class="stat-meta">This month</div>
    </div>
</div>

<!-- Monthly summary row -->
<div class="stat-grid" style="grid-template-columns: repeat(3,1fr); margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-label">Total Hours Logged</div>
        <div class="stat-value" style="font-size:1.5rem;">{{ number_format($monthlyStats->total_hours ?? 0, 0) }}h</div>
        <div class="stat-meta">{{ now()->format('F Y') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Overtime</div>
        <div class="stat-value" style="font-size:1.5rem;color:var(--warning);">{{ number_format($monthlyStats->total_overtime ?? 0, 0) }}h</div>
        <div class="stat-meta">{{ now()->format('F Y') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Late Arrivals</div>
        <div class="stat-value" style="font-size:1.5rem;color:var(--danger);">{{ $monthlyStats->late_count ?? 0 }}</div>
        <div class="stat-meta">{{ now()->format('F Y') }}</div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1.6fr 1fr; gap:20px;">

    <!-- Today's Activity -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-bolt" style="color:var(--warning);"></i> Today's Activity</h3>
            <a href="{{ route('admin.timesheets.index', ['date' => today()->format('Y-m-d')]) }}"
               style="font-size:.8rem;color:var(--primary);text-decoration:none;">Full log</a>
        </div>
        @if($todayTimesheets->isEmpty())
            <div class="card-body" style="text-align:center;color:var(--gray-400);padding:40px;">
                <i class="fa-regular fa-clock" style="font-size:2rem;margin-bottom:10px;display:block;"></i>
                No check-ins yet today
            </div>
        @else
            <div class="today-feed">
                @foreach($todayTimesheets->take(10) as $ts)
                    <div class="feed-item">
                        <img class="feed-avatar" src="{{ $ts->user->avatar_url }}" alt="">
                        <div>
                            <div class="feed-name">{{ $ts->user->name }}</div>
                            <div class="feed-dept">{{ $ts->user->department }}</div>
                        </div>
                        @php $badge = $ts->status_badge; @endphp
                        <span class="badge {{ $badge['class'] }}" style="margin-left:8px;">{{ $badge['label'] }}</span>
                        <div class="feed-times">
                            @if($ts->check_in)
                                <span>In: {{ $ts->check_in_time }}</span>
                            @endif
                            @if($ts->check_out)
                                <span>Out: {{ $ts->check_out_time }}</span>
                            @endif
                            @if($ts->total_hours > 0)
                                <span style="color:var(--primary);font-weight:600;">{{ number_format($ts->total_hours,1) }}h</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Department Breakdown -->
    <div class="card">
        <div class="card-header">
            <h3>By Department</h3>
        </div>
        <div class="card-body">
            @php $maxDept = $deptBreakdown->max('count') ?: 1; @endphp
            <div class="dept-bar-wrap">
                @forelse($deptBreakdown as $dept)
                    <div class="dept-bar-item">
                        <div class="dept-bar-label">
                            <span>{{ $dept->department ?: 'Unassigned' }}</span>
                            <span>{{ $dept->count }}</span>
                        </div>
                        <div class="dept-bar-track">
                            <div class="dept-bar-fill" style="width:{{ ($dept->count / $maxDept) * 100 }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p style="color:var(--gray-400);font-size:.875rem;">No data</p>
                @endforelse
            </div>

            <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--gray-100);">
                <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-plus"></i> Add Employee
                    </a>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-users"></i> All Employees
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

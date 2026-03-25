@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'My Dashboard')

@push('styles')
<style>
    .checkin-panel {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        border-radius: 12px; padding: 28px; color: #fff; margin-bottom: 24px;
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px;
    }
    .time-display { font-size: 2.8rem; font-weight: 800; letter-spacing: -.03em; line-height: 1; }
    .date-display { font-size: .9rem; opacity: .75; margin-top: 4px; }
    .status-pill {
        display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px;
        border-radius: 20px; font-size: .8rem; font-weight: 600; margin-top: 10px;
    }
    .status-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    .status-checked-in  { background: rgba(22,163,74,.25);  color: #4ade80; }
    .status-checked-out { background: rgba(100,116,139,.25); color: #94a3b8; }
    .status-not-in      { background: rgba(249,115,22,.25);  color: #fb923c; }
    .status-on-break    { background: rgba(234,179,8,.25);   color: #facc15; }

    .action-btn {
        padding: 12px 24px; border-radius: 8px; font-size: .9rem; font-weight: 600;
        cursor: pointer; border: none; font-family: inherit; transition: all .15s;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .action-btn-in    { background: #fff; color: #4f46e5; }
    .action-btn-in:hover    { background: #e0e7ff; }
    .action-btn-out   { background: rgba(255,255,255,.2); color: #fff; border: 1px solid rgba(255,255,255,.4); }
    .action-btn-out:hover   { background: rgba(255,255,255,.3); }
    .action-btn-break { background: rgba(234,179,8,.2); color: #fde68a; border: 1px solid rgba(234,179,8,.3); }
    .action-btn-break:hover { background: rgba(234,179,8,.3); }

    .time-info { display: flex; gap: 20px; margin-top: 10px; flex-wrap: wrap; }
    .time-info-item { }
    .time-info-item .til { font-size: .72rem; opacity: .65; text-transform: uppercase; letter-spacing: .04em; }
    .time-info-item .tiv { font-size: 1rem; font-weight: 700; margin-top: 2px; }

    .bar-chart { display: flex; align-items: flex-end; gap: 8px; height: 100px; }
    .bar-wrap { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 4px; }
    .bar { width: 100%; background: var(--primary-light); border-radius: 4px 4px 0 0; min-height: 4px; transition: height .3s; position: relative; }
    .bar.today { background: var(--primary); }
    .bar-label { font-size: .7rem; color: var(--gray-500); }
    .bar-value { font-size: .68rem; color: var(--gray-600); font-weight: 600; }
</style>
@endpush

@section('content')

<!-- Check In Panel -->
<div class="checkin-panel">
    <div>
        <div class="time-display" id="live-clock">--:-- --</div>
        <div class="date-display">{{ now()->format('l, F j, Y') }}</div>

        @if($today)
            <div class="time-info">
                @if($today->check_in)
                    <div class="time-info-item">
                        <div class="til">Check In</div>
                        <div class="tiv">{{ $today->check_in_time }}</div>
                    </div>
                @endif
                @if($today->check_out)
                    <div class="time-info-item">
                        <div class="til">Check Out</div>
                        <div class="tiv">{{ $today->check_out_time }}</div>
                    </div>
                @endif
                @if($today->total_hours > 0)
                    <div class="time-info-item">
                        <div class="til">Total Hours</div>
                        <div class="tiv">{{ number_format($today->total_hours, 1) }}h</div>
                    </div>
                @endif
            </div>

            @if($today->is_late)
                <div class="status-pill" style="margin-top:8px;background:rgba(239,68,68,.2);color:#fca5a5;">
                    <span class="status-dot"></span> Checked in late today
                </div>
            @endif
        @endif
    </div>

    <div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            @if(!$today || !$today->check_in)
                {{-- Not yet checked in --}}
                <form action="{{ route('timesheet.check-in') }}" method="POST">
                    @csrf
                    <button type="submit" class="action-btn action-btn-in">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i> Check In
                    </button>
                </form>
            @elseif(!$today->check_out)
                {{-- Checked in, not out --}}
                @if(!$today->break_start)
                    <form action="{{ route('timesheet.break-start') }}" method="POST">
                        @csrf
                        <button type="submit" class="action-btn action-btn-break">
                            <i class="fa-solid fa-mug-hot"></i> Start Break
                        </button>
                    </form>
                @elseif($today->break_start && !$today->break_end)
                    <form action="{{ route('timesheet.break-end') }}" method="POST">
                        @csrf
                        <button type="submit" class="action-btn action-btn-break">
                            <i class="fa-solid fa-play"></i> End Break
                        </button>
                    </form>
                @endif

                <form action="{{ route('timesheet.check-out') }}" method="POST" id="checkout-form">
                    @csrf
                    <button type="submit" class="action-btn action-btn-out">
                        <i class="fa-solid fa-right-from-bracket"></i> Check Out
                    </button>
                </form>
            @else
                {{-- Done for the day --}}
                <div class="status-pill status-checked-out" style="font-size:.9rem; padding:10px 18px;">
                    <span class="status-dot"></span> Completed for today
                </div>
            @endif
        </div>

        @if($today && $today->check_in && !$today->check_out)
            <div class="status-pill status-checked-in" style="margin-top:10px;">
                <span class="status-dot"></span> Currently working
            </div>
        @elseif(!$today || !$today->check_in)
            <div class="status-pill status-not-in" style="margin-top:10px;">
                <span class="status-dot"></span> Not checked in
            </div>
        @endif
    </div>
</div>

<!-- Stats -->
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-label">Days Present</div>
            <div class="stat-icon icon-success"><i class="fa-solid fa-calendar-check"></i></div>
        </div>
        <div class="stat-value">{{ $stats['present_days'] }}</div>
        <div class="stat-meta">This month</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-label">Total Hours</div>
            <div class="stat-icon icon-primary"><i class="fa-solid fa-clock"></i></div>
        </div>
        <div class="stat-value">{{ $stats['total_hours'] }}</div>
        <div class="stat-meta">hrs this month</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-label">Overtime</div>
            <div class="stat-icon icon-warning"><i class="fa-solid fa-hourglass-half"></i></div>
        </div>
        <div class="stat-value">{{ $stats['overtime_hours'] }}</div>
        <div class="stat-meta">hrs this month</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-label">Late Days</div>
            <div class="stat-icon icon-danger"><i class="fa-solid fa-triangle-exclamation"></i></div>
        </div>
        <div class="stat-value">{{ $stats['late_days'] }}</div>
        <div class="stat-meta">This month</div>
    </div>
</div>

<!-- Charts + Recent -->
<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

    <!-- Last 7 days bar chart -->
    <div class="card">
        <div class="card-header">
            <h3>Last 7 Days</h3>
            <span style="font-size:.78rem;color:var(--gray-500);">Hours worked</span>
        </div>
        <div class="card-body">
            <div class="bar-chart">
                @foreach($last7Days as $day)
                    @php $pct = $day['hours'] > 0 ? min(100, ($day['hours'] / 10) * 100) : 0; @endphp
                    <div class="bar-wrap">
                        <div class="bar-value">{{ $day['hours'] > 0 ? number_format($day['hours'],1) : '' }}</div>
                        <div class="bar {{ $loop->last ? 'today' : '' }}" style="height:{{ $pct }}px;"></div>
                        <div class="bar-label">{{ $day['day'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent timesheets -->
    <div class="card">
        <div class="card-header">
            <h3>Recent Records</h3>
            <a href="{{ route('timesheets.index') }}" style="font-size:.8rem;color:var(--primary);text-decoration:none;">View all</a>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>In</th>
                            <th>Out</th>
                            <th>Hours</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTimesheets->take(6) as $ts)
                            @php $badge = $ts->status_badge; @endphp
                            <tr>
                                <td>{{ $ts->date->format('M d') }}</td>
                                <td>{{ $ts->check_in_time ?? '—' }}</td>
                                <td>{{ $ts->check_out_time ?? '—' }}</td>
                                <td>{{ $ts->total_hours > 0 ? number_format($ts->total_hours,1).'h' : '—' }}</td>
                                <td><span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center;color:var(--gray-400);padding:24px;">No records yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    function updateClock() {
        const now = new Date();
        let h = now.getHours(), m = now.getMinutes(), s = now.getSeconds();
        const ampm = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        document.getElementById('live-clock').textContent =
            String(h).padStart(2,'0') + ':' + String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0') + ' ' + ampm;
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>
@endpush

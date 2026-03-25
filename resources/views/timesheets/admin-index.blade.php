@extends('layouts.app')

@section('title', 'All Timesheets')
@section('page-title', 'All Timesheets')

@section('content')

<!-- Filters -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 22px;">
        <form method="GET" action="{{ route('admin.timesheets.index') }}"
              style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">

            <input type="date" name="date" class="form-control" style="width:auto;"
                   value="{{ request('date') }}" placeholder="Filter by date">

            <select name="month" class="form-control" style="width:auto;">
                <option value="">— Month —</option>
                @foreach(range(1,12) as $m)
                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create(null,$m)->format('F') }}
                    </option>
                @endforeach
            </select>

            <select name="year" class="form-control" style="width:auto;">
                @foreach(range(date('Y'), date('Y')-2) as $y)
                    <option value="{{ $y }}" {{ request('year', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>

            <select name="user_id" class="form-control" style="width:auto;">
                <option value="">— All Employees —</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('user_id') == $emp->id ? 'selected' : '' }}>
                        {{ $emp->name }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="form-control" style="width:auto;">
                <option value="">— Status —</option>
                @foreach(['present','late','absent','half_day','on_leave'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_',' ',$s)) }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
            <a href="{{ route('admin.timesheets.index') }}" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-xmark"></i> Clear
            </a>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header">
        <h3>Timesheet Records</h3>
        <span style="font-size:.8rem;color:var(--gray-500);">{{ $timesheets->total() }} total records</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Date</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Break</th>
                    <th>Hours</th>
                    <th>Overtime</th>
                    <th>Status</th>
                    <th>IP Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($timesheets as $ts)
                    @php $badge = $ts->status_badge; @endphp
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <img src="{{ $ts->user->avatar_url }}" alt=""
                                     style="width:30px;height:30px;border-radius:50%;">
                                <div>
                                    <div style="font-weight:600;font-size:.875rem;">{{ $ts->user->name }}</div>
                                    <div style="font-size:.75rem;color:var(--gray-500);">{{ $ts->user->employee_id }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-weight:600;">
                            {{ $ts->date->format('M d, Y') }}
                            <div style="font-size:.72rem;color:var(--gray-500);">{{ $ts->date->format('D') }}</div>
                        </td>
                        <td>
                            {{ $ts->check_in_time ?? '—' }}
                            @if($ts->is_late)
                                <span class="badge badge-warning" style="font-size:.65rem;margin-left:3px;">Late</span>
                            @endif
                        </td>
                        <td>{{ $ts->check_out_time ?? '—' }}</td>
                        <td>{{ $ts->break_duration > 0 ? number_format($ts->break_duration*60,0).'m' : '—' }}</td>
                        <td style="font-weight:600;">{{ $ts->total_hours > 0 ? number_format($ts->total_hours,1).'h' : '—' }}</td>
                        <td>
                            @if($ts->overtime_hours > 0)
                                <span style="color:var(--warning);font-weight:600;">+{{ number_format($ts->overtime_hours,1) }}h</span>
                            @else —
                            @endif
                        </td>
                        <td><span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span></td>
                        <td style="font-size:.78rem;color:var(--gray-500);">{{ $ts->ip_address ?? '—' }}</td>
                        <td>
                            <a href="{{ route('admin.timesheets.edit', $ts) }}" class="btn btn-outline btn-sm">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align:center;padding:40px;color:var(--gray-400);">
                            No records found matching your filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($timesheets->hasPages())
        <div style="padding:16px 22px;border-top:1px solid var(--gray-100);">
            {{ $timesheets->links('vendor.pagination.simple-bootstrap-4') }}
        </div>
    @endif
</div>

@endsection

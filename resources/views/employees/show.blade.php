@extends('layouts.app')

@section('title', $employee->name)
@section('page-title', 'Employee Profile')

@section('content')

<div style="display:grid;grid-template-columns:1fr 2fr;gap:20px;align-items:start;">

    <!-- Left: Profile card -->
    <div class="card">
        <div style="background:linear-gradient(135deg,#4f46e5,#7c3aed);height:80px;border-radius:10px 10px 0 0;"></div>
        <div style="padding:0 22px 22px;position:relative;">
            <img src="{{ $employee->avatar_url }}" alt="{{ $employee->name }}"
                 style="width:72px;height:72px;border-radius:50%;border:4px solid #fff;
                        position:relative;top:-36px;margin-bottom:-24px;">
            <div style="padding-top:10px;">
                <div style="font-size:1.1rem;font-weight:700;">{{ $employee->name }}</div>
                <div style="font-size:.85rem;color:var(--gray-500);margin-top:2px;">{{ $employee->position ?? 'N/A' }}</div>
                <div style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap;">
                    <span class="badge badge-primary">{{ $employee->role }}</span>
                    <span class="badge {{ $employee->is_active ? 'badge-success' : 'badge-danger' }}">
                        {{ $employee->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>
            <div style="margin-top:18px;display:flex;flex-direction:column;gap:10px;">
                @foreach([
                    ['fa-id-badge','Employee ID', $employee->employee_id],
                    ['fa-envelope','Email', $employee->email],
                    ['fa-building','Department', $employee->department ?? '—'],
                    ['fa-phone','Phone', $employee->phone ?? '—'],
                    ['fa-calendar','Joined', $employee->created_at->format('M d, Y')],
                ] as [$icon,$label,$value])
                    <div style="display:flex;align-items:center;gap:10px;font-size:.85rem;">
                        <i class="fa-solid {{ $icon }}" style="color:var(--gray-400);width:16px;"></i>
                        <div>
                            <div style="font-size:.7rem;color:var(--gray-500);">{{ $label }}</div>
                            <div style="font-weight:500;color:var(--gray-800);">{{ $value }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div style="margin-top:18px;display:flex;flex-direction:column;gap:8px;">
                <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;">
                    <i class="fa-solid fa-pen"></i> Edit Employee
                </a>
                <form action="{{ route('admin.employees.toggle-status', $employee) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn {{ $employee->is_active ? 'btn-warning' : 'btn-success' }} btn-sm"
                            style="width:100%;justify-content:center;">
                        <i class="fa-solid {{ $employee->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                        {{ $employee->is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right: Stats + Timesheets -->
    <div style="display:flex;flex-direction:column;gap:20px;">

        <!-- Monthly stats -->
        <div class="stat-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:0;">
            <div class="stat-card">
                <div class="stat-label">Hours This Month</div>
                <div class="stat-value" style="font-size:1.4rem;">{{ $stats['total_hours_month'] }}h</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Days Present</div>
                <div class="stat-value" style="font-size:1.4rem;color:var(--success);">{{ $stats['days_present_month'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Late Arrivals</div>
                <div class="stat-value" style="font-size:1.4rem;color:var(--warning);">{{ $stats['late_count_month'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Overtime</div>
                <div class="stat-value" style="font-size:1.4rem;color:var(--info);">{{ $stats['overtime_month'] }}h</div>
            </div>
        </div>

        <!-- Recent timesheets -->
        <div class="card">
            <div class="card-header">
                <h3>Recent Attendance</h3>
                <a href="{{ route('admin.timesheets.index', ['user_id' => $employee->id]) }}"
                   style="font-size:.8rem;color:var(--primary);text-decoration:none;">View all</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Hours</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTimesheets as $ts)
                            @php $badge = $ts->status_badge; @endphp
                            <tr>
                                <td>{{ $ts->date->format('M d, Y') }}</td>
                                <td>
                                    {{ $ts->check_in_time ?? '—' }}
                                    @if($ts->is_late)<span class="badge badge-warning" style="font-size:.65rem;margin-left:3px;">Late</span>@endif
                                </td>
                                <td>{{ $ts->check_out_time ?? '—' }}</td>
                                <td>{{ $ts->total_hours > 0 ? number_format($ts->total_hours,1).'h' : '—' }}</td>
                                <td><span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center;padding:24px;color:var(--gray-400);">No records yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection

@extends('layouts.app')

@section('title', 'Edit Timesheet')
@section('page-title', 'Edit Timesheet (Admin)')

@section('content')

<div style="max-width:600px;">
    <div class="card">
        <div class="card-header">
            <h3>
                Edit: {{ $timesheet->user->name }} —
                {{ $timesheet->date->format('l, F j, Y') }}
            </h3>
        </div>
        <div class="card-body">

            <!-- Employee info bar -->
            <div style="display:flex;align-items:center;gap:14px;padding:14px;background:var(--gray-50);border-radius:8px;margin-bottom:24px;">
                <img src="{{ $timesheet->user->avatar_url }}" alt=""
                     style="width:44px;height:44px;border-radius:50%;">
                <div>
                    <div style="font-weight:700;">{{ $timesheet->user->name }}</div>
                    <div style="font-size:.8rem;color:var(--gray-500);">
                        {{ $timesheet->user->employee_id }} • {{ $timesheet->user->department }}
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.timesheets.update', $timesheet) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Check In Time</label>
                        <input type="time" name="check_in" class="form-control"
                               value="{{ $timesheet->check_in?->format('H:i') }}">
                        @error('check_in')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Check Out Time</label>
                        <input type="time" name="check_out" class="form-control"
                               value="{{ $timesheet->check_out?->format('H:i') }}">
                        @error('check_out')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Attendance Status</label>
                    <select name="status" class="form-control">
                        @foreach(['present' => 'Present', 'late' => 'Late', 'absent' => 'Absent', 'half_day' => 'Half Day', 'on_leave' => 'On Leave'] as $val => $label)
                            <option value="{{ $val }}" {{ $timesheet->status === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Admin Notes</label>
                    <textarea name="notes" class="form-control" rows="4"
                              placeholder="HR adjustment reason or notes...">{{ old('notes', $timesheet->notes) }}</textarea>
                    @error('notes')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div style="background:var(--warning-light);border:1px solid #fde68a;border-radius:8px;padding:12px;font-size:.8rem;color:var(--warning);margin-bottom:20px;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Changing check-in/check-out times will automatically recalculate total hours and overtime.
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                    </button>
                    <a href="{{ route('admin.timesheets.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection

@extends('layouts.app')

@section('title', 'Edit Timesheet')
@section('page-title', 'Edit Timesheet')

@section('content')

<div style="max-width:600px;">
    <div class="card">
        <div class="card-header">
            <h3>Edit Notes — {{ $timesheet->date->format('l, F j, Y') }}</h3>
        </div>
        <div class="card-body">

            <!-- Summary -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;padding:16px;background:var(--gray-50);border-radius:8px;">
                <div>
                    <div style="font-size:.75rem;color:var(--gray-500);text-transform:uppercase;font-weight:600;">Check In</div>
                    <div style="font-size:1rem;font-weight:700;margin-top:4px;">{{ $timesheet->check_in_time ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size:.75rem;color:var(--gray-500);text-transform:uppercase;font-weight:600;">Check Out</div>
                    <div style="font-size:1rem;font-weight:700;margin-top:4px;">{{ $timesheet->check_out_time ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size:.75rem;color:var(--gray-500);text-transform:uppercase;font-weight:600;">Total Hours</div>
                    <div style="font-size:1rem;font-weight:700;margin-top:4px;">{{ $timesheet->total_hours > 0 ? number_format($timesheet->total_hours, 1).'h' : '—' }}</div>
                </div>
                <div>
                    <div style="font-size:.75rem;color:var(--gray-500);text-transform:uppercase;font-weight:600;">Status</div>
                    @php $badge = $timesheet->status_badge; @endphp
                    <div style="margin-top:4px;"><span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span></div>
                </div>
            </div>

            <form action="{{ route('timesheets.update', $timesheet) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="notes">Work Notes / Comments</label>
                    <textarea id="notes" name="notes" class="form-control" rows="5"
                        placeholder="Describe what you worked on today...">{{ old('notes', $timesheet->notes) }}</textarea>
                    @error('notes')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Save Notes
                    </button>
                    <a href="{{ route('timesheets.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection

@extends('layouts.app')

@section('title', 'Edit Employee')
@section('page-title', 'Edit Employee')

@section('content')

<div style="max-width:680px;">
    <div class="card">
        <div class="card-header">
            <h3>Edit: {{ $employee->name }}</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.employees.update', $employee) }}" method="POST">
                @csrf @method('PUT')

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $employee->name) }}" required>
                        @error('name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Employee ID *</label>
                        <input type="text" name="employee_id" class="form-control"
                               value="{{ old('employee_id', $employee->employee_id) }}" required>
                        @error('employee_id')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group" style="grid-column:span 2;">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $employee->email) }}" required>
                        @error('email')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Department *</label>
                        <input type="text" name="department" class="form-control"
                               value="{{ old('department', $employee->department) }}" required>
                        @error('department')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Position</label>
                        <input type="text" name="position" class="form-control"
                               value="{{ old('position', $employee->position) }}">
                        @error('position')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone', $employee->phone) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Role *</label>
                        <select name="role" class="form-control">
                            <option value="employee" {{ old('role',$employee->role) == 'employee' ? 'selected' : '' }}>Employee</option>
                            <option value="admin"    {{ old('role',$employee->role) == 'admin'    ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Active Status</label>
                        <select name="is_active" class="form-control">
                            <option value="1" {{ $employee->is_active ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$employee->is_active ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">New Password <span style="color:var(--gray-400);font-weight:400;">(leave blank to keep)</span></label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                        @error('password')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                    </button>
                    <a href="{{ route('admin.employees.show', $employee) }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

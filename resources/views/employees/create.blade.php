@extends('layouts.app')

@section('title', 'Add Employee')
@section('page-title', 'Add New Employee')

@section('content')

<div style="max-width:680px;">
    <div class="card">
        <div class="card-header">
            <h3>New Employee Details</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.employees.store') }}" method="POST">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Full Name <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') }}" placeholder="John Doe" required>
                        @error('name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Employee ID <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="employee_id" class="form-control"
                               value="{{ old('employee_id') }}" placeholder="EMP-XXX" required>
                        @error('employee_id')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group" style="grid-column:span 2;">
                        <label class="form-label">Email Address <span style="color:var(--danger)">*</span></label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}" placeholder="john@company.com" required>
                        @error('email')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Department <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="department" class="form-control"
                               value="{{ old('department') }}" placeholder="Engineering" required>
                        @error('department')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Position / Job Title</label>
                        <input type="text" name="position" class="form-control"
                               value="{{ old('position') }}" placeholder="Software Engineer">
                        @error('position')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone') }}" placeholder="+1 555 0100">
                        @error('phone')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Role <span style="color:var(--danger)">*</span></label>
                        <select name="role" class="form-control" required>
                            <option value="employee" {{ old('role') == 'employee' ? 'selected' : '' }}>Employee</option>
                            <option value="admin"    {{ old('role') == 'admin'    ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password <span style="color:var(--danger)">*</span></label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Min. 8 characters" required>
                        @error('password')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control"
                               placeholder="Repeat password" required>
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-user-plus"></i> Create Employee
                    </button>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

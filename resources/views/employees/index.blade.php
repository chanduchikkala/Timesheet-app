@extends('layouts.app')

@section('title', 'Employees')
@section('page-title', 'Manage Employees')

@section('content')

<!-- Filters + Add button -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 22px;display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
        <form method="GET" action="{{ route('admin.employees.index') }}"
              style="display:flex;gap:10px;align-items:center;flex:1;flex-wrap:wrap;">
            <input type="text" name="search" class="form-control" style="flex:1;min-width:200px;"
                   placeholder="Search by name, email, or ID..." value="{{ request('search') }}">

            <select name="department" class="form-control" style="width:auto;">
                <option value="">— All Departments —</option>
                @foreach($departments as $d)
                    <option value="{{ $d }}" {{ request('department') == $d ? 'selected' : '' }}>{{ $d }}</option>
                @endforeach
            </select>

            <select name="status" class="form-control" style="width:auto;">
                <option value="">— All Status —</option>
                <option value="active"   {{ request('status') == 'active'   ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>

            <button type="submit" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-magnifying-glass"></i> Search
            </button>
            <a href="{{ route('admin.employees.index') }}" class="btn btn-outline btn-sm">Clear</a>
        </form>

        <a href="{{ route('admin.employees.create') }}" class="btn btn-success btn-sm">
            <i class="fa-solid fa-user-plus"></i> Add Employee
        </a>
    </div>
</div>

<!-- Employees Table -->
<div class="card">
    <div class="card-header">
        <h3>All Employees</h3>
        <span style="font-size:.8rem;color:var(--gray-500);">{{ $employees->total() }} employees</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>ID</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <img src="{{ $emp->avatar_url }}" alt=""
                                     style="width:34px;height:34px;border-radius:50%;">
                                <div>
                                    <div style="font-weight:600;font-size:.875rem;">{{ $emp->name }}</div>
                                    <div style="font-size:.75rem;color:var(--gray-500);">{{ $emp->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-family:monospace;font-size:.85rem;">{{ $emp->employee_id }}</td>
                        <td>{{ $emp->department ?? '—' }}</td>
                        <td style="font-size:.85rem;color:var(--gray-600);">{{ $emp->position ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $emp->role === 'admin' ? 'badge-primary' : 'badge-secondary' }}">
                                {{ ucfirst($emp->role) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $emp->is_active ? 'badge-success' : 'badge-danger' }}">
                                {{ $emp->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="font-size:.8rem;color:var(--gray-500);">{{ $emp->created_at->format('M d, Y') }}</td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.employees.show', $emp) }}" class="btn btn-outline btn-sm"
                                   title="View"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('admin.employees.edit', $emp) }}" class="btn btn-outline btn-sm"
                                   title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('admin.employees.toggle-status', $emp) }}" method="POST"
                                      style="display:inline;">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $emp->is_active ? 'btn-warning' : 'btn-success' }}"
                                            title="{{ $emp->is_active ? 'Deactivate' : 'Activate' }}">
                                        <i class="fa-solid {{ $emp->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:40px;color:var(--gray-400);">
                            No employees found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($employees->hasPages())
        <div style="padding:16px 22px;border-top:1px solid var(--gray-100);">
            {{ $employees->links() }}
        </div>
    @endif
</div>

@endsection

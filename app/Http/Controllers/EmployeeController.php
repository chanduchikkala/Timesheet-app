<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Timesheet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class EmployeeController extends Controller
{
    /**
     * List all employees (admin).
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'employee');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('employee_id', 'like', '%' . $request->search . '%')
                  ->orWhere('department', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $employees = $query->orderBy('name')->paginate(15)->withQueryString();

        $departments = User::where('role', 'employee')
            ->distinct()
            ->pluck('department')
            ->filter()
            ->sort()
            ->values();

        return view('employees.index', compact('employees', 'departments'));
    }

    /**
     * Show create employee form.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store new employee.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'unique:users,email'],
            'employee_id' => ['required', 'string', 'unique:users,employee_id'],
            'password'    => ['required', Password::defaults()],
            'department'  => ['required', 'string', 'max:100'],
            'position'    => ['nullable', 'string', 'max:100'],
            'phone'       => ['nullable', 'string', 'max:20'],
            'role'        => ['required', 'in:employee,admin'],
        ]);

        $data['password']  = Hash::make($data['password']);
        $data['is_active'] = true;

        $user = User::create($data);

        return redirect()->route('admin.employees.index')
                         ->with('success', "Employee {$user->name} created successfully.");
    }

    /**
     * Show employee details.
     */
    public function show(User $employee)
    {
        $recentTimesheets = $employee->timesheets()
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        $stats = [
            'total_hours_month'   => round($employee->total_hours_this_month, 1),
            'days_present_month'  => $employee->timesheets()->thisMonth()->whereIn('status', ['present','late'])->count(),
            'late_count_month'    => $employee->timesheets()->thisMonth()->where('is_late', true)->count(),
            'overtime_month'      => round($employee->timesheets()->thisMonth()->sum('overtime_hours'), 1),
        ];

        return view('employees.show', compact('employee', 'recentTimesheets', 'stats'));
    }

    /**
     * Show edit form.
     */
    public function edit(User $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    /**
     * Update employee details.
     */
    public function update(Request $request, User $employee)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', "unique:users,email,{$employee->id}"],
            'employee_id' => ['required', 'string', "unique:users,employee_id,{$employee->id}"],
            'department'  => ['required', 'string', 'max:100'],
            'position'    => ['nullable', 'string', 'max:100'],
            'phone'       => ['nullable', 'string', 'max:20'],
            'role'        => ['required', 'in:employee,admin'],
            'is_active'   => ['boolean'],
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => [Password::defaults()]]);
            $data['password'] = Hash::make($request->password);
        }

        $employee->update($data);

        return redirect()->route('admin.employees.show', $employee)
                         ->with('success', 'Employee details updated.');
    }

    /**
     * Toggle active status.
     */
    public function toggleStatus(User $employee)
    {
        $employee->update(['is_active' => !$employee->is_active]);

        $msg = $employee->is_active ? 'Employee activated.' : 'Employee deactivated.';
        return back()->with('success', $msg);
    }
}

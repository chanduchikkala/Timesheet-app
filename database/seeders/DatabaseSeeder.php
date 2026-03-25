<?php

namespace Database\Seeders;

use App\Models\Timesheet;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin
        $admin = User::create([
            'name'        => 'HR Admin',
            'email'       => 'admin@company.com',
            'password'    => Hash::make('password'),
            'employee_id' => 'EMP-001',
            'department'  => 'Human Resources',
            'position'    => 'HR Manager',
            'role'        => 'admin',
            'is_active'   => true,
        ]);

        // Create demo employees
        $employees = [
            ['name' => 'srinivas',  'email' => 'srinivas@company.com',  'emp_id' => 'EMP-101', 'dept' => 'Engineering',  'pos' => 'Senior Developer'],
            ['name' => 'Bob Williams',   'email' => 'bob@company.com',    'emp_id' => 'EMP-102', 'dept' => 'Engineering',  'pos' => 'Junior Developer'],
            ['name' => 'Carol Davis',    'email' => 'carol@company.com',  'emp_id' => 'EMP-103', 'dept' => 'Marketing',    'pos' => 'Marketing Manager'],
            ['name' => 'David Martinez', 'email' => 'david@company.com',  'emp_id' => 'EMP-104', 'dept' => 'Finance',      'pos' => 'Accountant'],
            ['name' => 'Eva Brown',      'email' => 'eva@company.com',    'emp_id' => 'EMP-105', 'dept' => 'Engineering',  'pos' => 'QA Engineer'],
        ];

        $users = [];
        foreach ($employees as $e) {
            $users[] = User::create([
                'name'        => $e['name'],
                'email'       => $e['email'],
                'password'    => Hash::make('password'),
                'employee_id' => $e['emp_id'],
                'department'  => $e['dept'],
                'position'    => $e['pos'],
                'role'        => 'employee',
                'is_active'   => true,
            ]);
        }

        // Seed last 30 days of timesheet data
        $this->seedTimesheets($users);

        $this->command->info('✅ Seeded admin + ' . count($users) . ' employees with 30 days of timesheets.');
        $this->command->info('   Admin:    admin@company.com / password');
        $this->command->info('   Employee: srinivascompany.com / password');
    }

    private function seedTimesheets(array $users): void
    {
        foreach ($users as $user) {
            for ($i = 29; $i >= 0; $i--) {
                $date = now()->subDays($i)->toDateString();

                // Skip weekends
                if (now()->subDays($i)->isWeekend()) {
                    continue;
                }

                // 10% chance of absence
                if (rand(1, 10) === 1) {
                    Timesheet::create([
                        'user_id' => $user->id,
                        'date'    => $date,
                        'status'  => 'absent',
                        'is_late' => false,
                    ]);
                    continue;
                }

                $isLate    = rand(1, 5) === 1; // 20% late
                $checkIn   = Carbon::parse($date . ' ' . ($isLate ? '09:' . rand(20, 45) : '08:' . rand(45, 59)));
                $checkOut  = $checkIn->copy()->addHours(rand(7, 9))->addMinutes(rand(0, 59));

                $timesheet = new Timesheet([
                    'user_id'    => $user->id,
                    'date'       => $date,
                    'check_in'   => $checkIn,
                    'check_out'  => $checkOut,
                    'status'     => $isLate ? 'late' : 'present',
                    'is_late'    => $isLate,
                    'ip_address' => '192.168.1.' . rand(10, 50),
                ]);

                $timesheet->calculateTotalHours();
                $timesheet->save();
            }
        }
    }
}

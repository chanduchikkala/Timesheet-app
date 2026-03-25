<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timesheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->dateTime('check_in')->nullable();
            $table->dateTime('check_out')->nullable();
            $table->dateTime('break_start')->nullable();
            $table->dateTime('break_end')->nullable();
            $table->decimal('total_hours', 5, 2)->default(0);
            $table->decimal('break_duration', 4, 2)->default(0);
            $table->decimal('overtime_hours', 5, 2)->default(0);
            $table->enum('status', ['present', 'absent', 'late', 'half_day', 'on_leave'])
                  ->default('present');
            $table->boolean('is_late')->default(false);
            $table->text('notes')->nullable();
            $table->string('location_check_in')->nullable();
            $table->string('location_check_out')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            // A user can only have one timesheet per day
            $table->unique(['user_id', 'date']);
            $table->index(['date', 'status']);
            $table->index(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timesheets');
    }
};

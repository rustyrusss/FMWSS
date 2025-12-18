<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Departments table
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->integer('max_hours_per_faculty')->default(21);
            $table->integer('min_hours_per_faculty')->default(12);
            $table->timestamps();
        });

        // Faculty profiles table (extends users)
        Schema::create('faculty_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->string('employee_id')->unique();
            $table->string('position')->default('Instructor');
            $table->enum('employment_type', ['full-time', 'part-time', 'contractual'])->default('full-time');
            $table->string('phone')->nullable();
            $table->text('specializations')->nullable();
            $table->date('hire_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Academic years table
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "2024-2025"
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false);
            $table->timestamps();
        });

        // Semesters table
        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "First Semester", "Second Semester", "Summer"
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false);
            $table->timestamps();
        });

        // Subjects table
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('lecture_hours')->default(3);
            $table->integer('lab_hours')->default(0);
            $table->integer('units')->default(3);
            $table->enum('type', ['lecture', 'laboratory', 'lecture-lab'])->default('lecture');
            $table->string('color')->default('#3B82F6'); // For visual identification
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Sections table
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "BSIT-3A"
            $table->string('year_level');
            $table->string('program'); // e.g., "BSIT", "BSCS"
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('max_students')->default(40);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Rooms table
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('building')->nullable();
            $table->string('floor')->nullable();
            $table->enum('type', ['lecture', 'laboratory', 'both'])->default('lecture');
            $table->integer('capacity')->default(40);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        // Time slots table
        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->time('start_time');
            $table->time('end_time');
            $table->string('label')->nullable(); // e.g., "7:00 AM - 8:00 AM"
            $table->timestamps();
        });

        // Teaching assignments (main workload tracking)
        Schema::create('teaching_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Faculty
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('section_id')->constrained()->onDelete('cascade');
            $table->foreignId('semester_id')->constrained()->onDelete('cascade');
            $table->foreignId('room_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('hours_per_week');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Schedule details for teaching assignments
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teaching_assignment_id')->constrained()->onDelete('cascade');
            $table->foreignId('room_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('day', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']);
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();
        });

        // Workload adjustments / requests
        Schema::create('workload_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Requesting faculty
            $table->foreignId('semester_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['increase', 'decrease', 'reassign', 'leave', 'other']);
            $table->text('reason');
            $table->integer('requested_hours')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        // Workload history for tracking changes over time
        Schema::create('workload_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('semester_id')->constrained()->onDelete('cascade');
            $table->integer('total_hours');
            $table->integer('lecture_hours');
            $table->integer('lab_hours');
            $table->integer('subjects_count');
            $table->integer('sections_count');
            $table->enum('status', ['underload', 'optimal', 'overload']);
            $table->date('recorded_at');
            $table->timestamps();
        });

        // Notifications table
        Schema::create('notifications_custom', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('message');
            $table->string('type')->default('info'); // info, success, warning, error
            $table->string('link')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // Add role column to users table
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'faculty', 'dean', 'chair'])->default('faculty')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
        
        Schema::dropIfExists('notifications_custom');
        Schema::dropIfExists('workload_histories');
        Schema::dropIfExists('workload_adjustments');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('teaching_assignments');
        Schema::dropIfExists('time_slots');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('sections');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('semesters');
        Schema::dropIfExists('academic_years');
        Schema::dropIfExists('faculty_profiles');
        Schema::dropIfExists('departments');
    }
};

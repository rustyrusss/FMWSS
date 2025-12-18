<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Department;
use App\Models\FacultyProfile;
use App\Models\NotificationCustom;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Section;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Models\WorkloadAdjustment;
use App\Models\WorkloadHistory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FacultyWorkloadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // =============================================
        // 1. CREATE DEPARTMENTS
        // =============================================
        $departments = [
            [
                'name' => 'College of Computer Studies',
                'code' => 'CCS',
                'description' => 'Department of Computer Science, Information Technology, and Information Systems',
                'min_hours_per_faculty' => 12,
                'max_hours_per_faculty' => 21,
            ],
            [
                'name' => 'College of Engineering',
                'code' => 'COE',
                'description' => 'Department of Civil, Mechanical, and Electrical Engineering',
                'min_hours_per_faculty' => 15,
                'max_hours_per_faculty' => 24,
            ],
            [
                'name' => 'College of Business Administration',
                'code' => 'CBA',
                'description' => 'Department of Business, Accounting, and Management',
                'min_hours_per_faculty' => 12,
                'max_hours_per_faculty' => 21,
            ],
            [
                'name' => 'College of Arts and Sciences',
                'code' => 'CAS',
                'description' => 'Department of Natural Sciences, Mathematics, and Humanities',
                'min_hours_per_faculty' => 12,
                'max_hours_per_faculty' => 18,
            ],
            [
                'name' => 'College of Education',
                'code' => 'CED',
                'description' => 'Department of Teacher Education and Educational Management',
                'min_hours_per_faculty' => 12,
                'max_hours_per_faculty' => 21,
            ],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        $ccsDept = Department::where('code', 'CCS')->first();
        $coeDept = Department::where('code', 'COE')->first();
        $cbaDept = Department::where('code', 'CBA')->first();
        $casDept = Department::where('code', 'CAS')->first();
        $cedDept = Department::where('code', 'CED')->first();

        // =============================================
        // 2. CREATE ACADEMIC YEARS AND SEMESTERS
        // =============================================
        $academicYear2024 = AcademicYear::create([
            'name' => '2024-2025',
            'start_date' => '2024-08-01',
            'end_date' => '2025-05-31',
            'is_current' => true,
        ]);

        $academicYear2023 = AcademicYear::create([
            'name' => '2023-2024',
            'start_date' => '2023-08-01',
            'end_date' => '2024-05-31',
            'is_current' => false,
        ]);

        // Semesters for 2024-2025
        $firstSem2024 = Semester::create([
            'academic_year_id' => $academicYear2024->id,
            'name' => 'First Semester',
            'start_date' => '2024-08-01',
            'end_date' => '2024-12-20',
            'is_current' => true,
        ]);

        $secondSem2024 = Semester::create([
            'academic_year_id' => $academicYear2024->id,
            'name' => 'Second Semester',
            'start_date' => '2025-01-06',
            'end_date' => '2025-05-31',
            'is_current' => false,
        ]);

        // Semesters for 2023-2024
        Semester::create([
            'academic_year_id' => $academicYear2023->id,
            'name' => 'First Semester',
            'start_date' => '2023-08-01',
            'end_date' => '2023-12-20',
            'is_current' => false,
        ]);

        Semester::create([
            'academic_year_id' => $academicYear2023->id,
            'name' => 'Second Semester',
            'start_date' => '2024-01-06',
            'end_date' => '2024-05-31',
            'is_current' => false,
        ]);

        // =============================================
        // 3. CREATE ROOMS
        // =============================================
        $rooms = [
            // Lecture Rooms
            ['name' => 'Room 101', 'building' => 'Main Building', 'floor' => '1st Floor', 'type' => 'lecture', 'capacity' => 40, 'is_available' => true],
            ['name' => 'Room 102', 'building' => 'Main Building', 'floor' => '1st Floor', 'type' => 'lecture', 'capacity' => 40, 'is_available' => true],
            ['name' => 'Room 201', 'building' => 'Main Building', 'floor' => '2nd Floor', 'type' => 'lecture', 'capacity' => 50, 'is_available' => true],
            ['name' => 'Room 202', 'building' => 'Main Building', 'floor' => '2nd Floor', 'type' => 'lecture', 'capacity' => 50, 'is_available' => true],
            ['name' => 'Room 301', 'building' => 'Main Building', 'floor' => '3rd Floor', 'type' => 'lecture', 'capacity' => 60, 'is_available' => true],
            
            // Computer Labs
            ['name' => 'Computer Lab 1', 'building' => 'IT Building', 'floor' => '1st Floor', 'type' => 'laboratory', 'capacity' => 30, 'is_available' => true],
            ['name' => 'Computer Lab 2', 'building' => 'IT Building', 'floor' => '1st Floor', 'type' => 'laboratory', 'capacity' => 30, 'is_available' => true],
            ['name' => 'Computer Lab 3', 'building' => 'IT Building', 'floor' => '2nd Floor', 'type' => 'laboratory', 'capacity' => 35, 'is_available' => true],
            ['name' => 'Network Lab', 'building' => 'IT Building', 'floor' => '2nd Floor', 'type' => 'laboratory', 'capacity' => 25, 'is_available' => true],
            
            // Engineering Labs
            ['name' => 'Physics Lab', 'building' => 'Science Building', 'floor' => '1st Floor', 'type' => 'laboratory', 'capacity' => 30, 'is_available' => true],
            ['name' => 'Chemistry Lab', 'building' => 'Science Building', 'floor' => '1st Floor', 'type' => 'laboratory', 'capacity' => 30, 'is_available' => true],
            ['name' => 'Electronics Lab', 'building' => 'Engineering Building', 'floor' => '2nd Floor', 'type' => 'laboratory', 'capacity' => 25, 'is_available' => true],
            
            // Special Rooms
            ['name' => 'AVR 1', 'building' => 'Main Building', 'floor' => '4th Floor', 'type' => 'both', 'capacity' => 100, 'is_available' => true],
            ['name' => 'Conference Room', 'building' => 'Admin Building', 'floor' => '2nd Floor', 'type' => 'lecture', 'capacity' => 20, 'is_available' => true],
            
            // Unavailable room for testing
            ['name' => 'Room 103', 'building' => 'Main Building', 'floor' => '1st Floor', 'type' => 'lecture', 'capacity' => 40, 'is_available' => false],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }

        // =============================================
        // 4. CREATE SUBJECTS
        // =============================================
        $subjects = [
            // CCS Subjects
            ['code' => 'CC101', 'name' => 'Introduction to Computing', 'description' => 'Fundamentals of computer systems', 'lecture_hours' => 2, 'lab_hours' => 3, 'units' => 3, 'type' => 'lecture-lab', 'department_id' => $ccsDept->id, 'color' => '#3b82f6', 'is_active' => true],
            ['code' => 'CC102', 'name' => 'Computer Programming 1', 'description' => 'Introduction to programming using Python', 'lecture_hours' => 2, 'lab_hours' => 3, 'units' => 3, 'type' => 'lecture-lab', 'department_id' => $ccsDept->id, 'color' => '#10b981', 'is_active' => true],
            ['code' => 'CC103', 'name' => 'Computer Programming 2', 'description' => 'Advanced programming concepts', 'lecture_hours' => 2, 'lab_hours' => 3, 'units' => 3, 'type' => 'lecture-lab', 'department_id' => $ccsDept->id, 'color' => '#f59e0b', 'is_active' => true],
            ['code' => 'CC104', 'name' => 'Data Structures and Algorithms', 'description' => 'Fundamental data structures', 'lecture_hours' => 2, 'lab_hours' => 3, 'units' => 3, 'type' => 'lecture-lab', 'department_id' => $ccsDept->id, 'color' => '#ef4444', 'is_active' => true],
            ['code' => 'CC105', 'name' => 'Object-Oriented Programming', 'description' => 'OOP concepts using Java', 'lecture_hours' => 2, 'lab_hours' => 3, 'units' => 3, 'type' => 'lecture-lab', 'department_id' => $ccsDept->id, 'color' => '#8b5cf6', 'is_active' => true],
            ['code' => 'CC106', 'name' => 'Database Management Systems', 'description' => 'Relational database design and SQL', 'lecture_hours' => 2, 'lab_hours' => 3, 'units' => 3, 'type' => 'lecture-lab', 'department_id' => $ccsDept->id, 'color' => '#06b6d4', 'is_active' => true],
            ['code' => 'CC107', 'name' => 'Web Development', 'description' => 'HTML, CSS, JavaScript and PHP', 'lecture_hours' => 2, 'lab_hours' => 3, 'units' => 3, 'type' => 'lecture-lab', 'department_id' => $ccsDept->id, 'color' => '#ec4899', 'is_active' => true],
            ['code' => 'CC108', 'name' => 'Software Engineering', 'description' => 'Software development methodologies', 'lecture_hours' => 3, 'lab_hours' => 0, 'units' => 3, 'type' => 'lecture', 'department_id' => $ccsDept->id, 'color' => '#14b8a6', 'is_active' => true],
            ['code' => 'CC109', 'name' => 'Operating Systems', 'description' => 'OS concepts and administration', 'lecture_hours' => 2, 'lab_hours' => 3, 'units' => 3, 'type' => 'lecture-lab', 'department_id' => $ccsDept->id, 'color' => '#f97316', 'is_active' => true],
            ['code' => 'CC110', 'name' => 'Network Administration', 'description' => 'Network setup and management', 'lecture_hours' => 2, 'lab_hours' => 3, 'units' => 3, 'type' => 'lecture-lab', 'department_id' => $ccsDept->id, 'color' => '#6366f1', 'is_active' => true],
            ['code' => 'CC111', 'name' => 'Mobile App Development', 'description' => 'Android and iOS development', 'lecture_hours' => 2, 'lab_hours' => 3, 'units' => 3, 'type' => 'lecture-lab', 'department_id' => $ccsDept->id, 'color' => '#a855f7', 'is_active' => true],
            ['code' => 'CC112', 'name' => 'Information Security', 'description' => 'Cybersecurity fundamentals', 'lecture_hours' => 3, 'lab_hours' => 0, 'units' => 3, 'type' => 'lecture', 'department_id' => $ccsDept->id, 'color' => '#dc2626', 'is_active' => true],
            
            // CAS Subjects (General Education)
            ['code' => 'GE101', 'name' => 'Mathematics in the Modern World', 'description' => 'Applied mathematics', 'lecture_hours' => 3, 'lab_hours' => 0, 'units' => 3, 'type' => 'lecture', 'department_id' => $casDept->id, 'color' => '#0ea5e9', 'is_active' => true],
            ['code' => 'GE102', 'name' => 'Purposive Communication', 'description' => 'Academic and professional communication', 'lecture_hours' => 3, 'lab_hours' => 0, 'units' => 3, 'type' => 'lecture', 'department_id' => $casDept->id, 'color' => '#84cc16', 'is_active' => true],
            ['code' => 'GE103', 'name' => 'The Contemporary World', 'description' => 'Global issues and trends', 'lecture_hours' => 3, 'lab_hours' => 0, 'units' => 3, 'type' => 'lecture', 'department_id' => $casDept->id, 'color' => '#eab308', 'is_active' => true],
            ['code' => 'GE104', 'name' => 'Ethics', 'description' => 'Moral philosophy and professional ethics', 'lecture_hours' => 3, 'lab_hours' => 0, 'units' => 3, 'type' => 'lecture', 'department_id' => $casDept->id, 'color' => '#22c55e', 'is_active' => true],
            ['code' => 'NSCI101', 'name' => 'Physics 1', 'description' => 'Mechanics and thermodynamics', 'lecture_hours' => 2, 'lab_hours' => 3, 'units' => 4, 'type' => 'lecture-lab', 'department_id' => $casDept->id, 'color' => '#7c3aed', 'is_active' => true],
            
            // COE Subjects
            ['code' => 'ENGR101', 'name' => 'Engineering Drawing', 'description' => 'Technical drawing fundamentals', 'lecture_hours' => 1, 'lab_hours' => 6, 'units' => 3, 'type' => 'lecture-lab', 'department_id' => $coeDept->id, 'color' => '#0891b2', 'is_active' => true],
            ['code' => 'ENGR102', 'name' => 'Engineering Mechanics', 'description' => 'Statics and dynamics', 'lecture_hours' => 3, 'lab_hours' => 0, 'units' => 3, 'type' => 'lecture', 'department_id' => $coeDept->id, 'color' => '#be185d', 'is_active' => true],
            ['code' => 'ENGR103', 'name' => 'Thermodynamics', 'description' => 'Heat and energy transfer', 'lecture_hours' => 3, 'lab_hours' => 0, 'units' => 3, 'type' => 'lecture', 'department_id' => $coeDept->id, 'color' => '#ea580c', 'is_active' => true],
            
            // CBA Subjects
            ['code' => 'ACC101', 'name' => 'Financial Accounting 1', 'description' => 'Basic accounting principles', 'lecture_hours' => 3, 'lab_hours' => 0, 'units' => 3, 'type' => 'lecture', 'department_id' => $cbaDept->id, 'color' => '#059669', 'is_active' => true],
            ['code' => 'MGT101', 'name' => 'Principles of Management', 'description' => 'Management fundamentals', 'lecture_hours' => 3, 'lab_hours' => 0, 'units' => 3, 'type' => 'lecture', 'department_id' => $cbaDept->id, 'color' => '#7c2d12', 'is_active' => true],
            ['code' => 'MKT101', 'name' => 'Principles of Marketing', 'description' => 'Marketing fundamentals', 'lecture_hours' => 3, 'lab_hours' => 0, 'units' => 3, 'type' => 'lecture', 'department_id' => $cbaDept->id, 'color' => '#c026d3', 'is_active' => true],
            
            // Inactive subject for testing
            ['code' => 'CC999', 'name' => 'Deprecated Course', 'description' => 'No longer offered', 'lecture_hours' => 3, 'lab_hours' => 0, 'units' => 3, 'type' => 'lecture', 'department_id' => $ccsDept->id, 'color' => '#737373', 'is_active' => false],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }

        // =============================================
        // 5. CREATE SECTIONS
        // =============================================
        $sections = [
            // BSIT Sections
            ['name' => '1A', 'program' => 'BSIT', 'year_level' => '1st Year', 'department_id' => $ccsDept->id, 'max_students' => 40, 'is_active' => true],
            ['name' => '1B', 'program' => 'BSIT', 'year_level' => '1st Year', 'department_id' => $ccsDept->id, 'max_students' => 40, 'is_active' => true],
            ['name' => '1C', 'program' => 'BSIT', 'year_level' => '1st Year', 'department_id' => $ccsDept->id, 'max_students' => 40, 'is_active' => true],
            ['name' => '2A', 'program' => 'BSIT', 'year_level' => '2nd Year', 'department_id' => $ccsDept->id, 'max_students' => 40, 'is_active' => true],
            ['name' => '2B', 'program' => 'BSIT', 'year_level' => '2nd Year', 'department_id' => $ccsDept->id, 'max_students' => 40, 'is_active' => true],
            ['name' => '3A', 'program' => 'BSIT', 'year_level' => '3rd Year', 'department_id' => $ccsDept->id, 'max_students' => 35, 'is_active' => true],
            ['name' => '3B', 'program' => 'BSIT', 'year_level' => '3rd Year', 'department_id' => $ccsDept->id, 'max_students' => 35, 'is_active' => true],
            ['name' => '4A', 'program' => 'BSIT', 'year_level' => '4th Year', 'department_id' => $ccsDept->id, 'max_students' => 30, 'is_active' => true],
            
            // BSCS Sections
            ['name' => '1A', 'program' => 'BSCS', 'year_level' => '1st Year', 'department_id' => $ccsDept->id, 'max_students' => 35, 'is_active' => true],
            ['name' => '2A', 'program' => 'BSCS', 'year_level' => '2nd Year', 'department_id' => $ccsDept->id, 'max_students' => 35, 'is_active' => true],
            ['name' => '3A', 'program' => 'BSCS', 'year_level' => '3rd Year', 'department_id' => $ccsDept->id, 'max_students' => 30, 'is_active' => true],
            ['name' => '4A', 'program' => 'BSCS', 'year_level' => '4th Year', 'department_id' => $ccsDept->id, 'max_students' => 30, 'is_active' => true],
            
            // BSCE Sections
            ['name' => '1A', 'program' => 'BSCE', 'year_level' => '1st Year', 'department_id' => $coeDept->id, 'max_students' => 40, 'is_active' => true],
            ['name' => '2A', 'program' => 'BSCE', 'year_level' => '2nd Year', 'department_id' => $coeDept->id, 'max_students' => 40, 'is_active' => true],
            
            // BSBA Sections
            ['name' => '1A', 'program' => 'BSBA', 'year_level' => '1st Year', 'department_id' => $cbaDept->id, 'max_students' => 45, 'is_active' => true],
            ['name' => '2A', 'program' => 'BSBA', 'year_level' => '2nd Year', 'department_id' => $cbaDept->id, 'max_students' => 45, 'is_active' => true],
            
            // Inactive section for testing
            ['name' => '1X', 'program' => 'BSIT', 'year_level' => '1st Year', 'department_id' => $ccsDept->id, 'max_students' => 40, 'is_active' => false],
        ];

        foreach ($sections as $section) {
            Section::create($section);
        }

        // =============================================
        // 6. CREATE USERS AND FACULTY PROFILES
        // =============================================
        
        // Admin User
        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@facultyworkload.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Dean Users
        $deanCCS = User::create([
            'name' => 'Dr. Roberto Cruz',
            'email' => 'dean.ccs@university.edu',
            'password' => Hash::make('password'),
            'role' => 'dean',
            'email_verified_at' => now(),
        ]);

        FacultyProfile::create([
            'user_id' => $deanCCS->id,
            'department_id' => $ccsDept->id,
            'employee_id' => 'EMP-2020-001',
            'position' => 'Dean',
            'employment_type' => 'full-time',
            'phone' => '09171234567',
            'hire_date' => '2015-06-01',
            'specializations' => json_encode(['Software Engineering', 'Project Management', 'Systems Analysis']),
            'is_active' => true,
        ]);

        // CCS Faculty Members
        $ccsFaculty = [
            [
                'name' => 'Prof. Maria Santos',
                'email' => 'maria.santos@university.edu',
                'employee_id' => 'EMP-2019-001',
                'position' => 'Associate Professor',
                'employment_type' => 'full-time',
                'specializations' => ['Web Development', 'Database Systems', 'PHP Programming'],
                'hire_date' => '2019-08-01',
            ],
            [
                'name' => 'Prof. Juan Dela Cruz',
                'email' => 'juan.delacruz@university.edu',
                'employee_id' => 'EMP-2020-002',
                'position' => 'Assistant Professor',
                'employment_type' => 'full-time',
                'specializations' => ['Java Programming', 'Mobile Development', 'OOP'],
                'hire_date' => '2020-01-15',
            ],
            [
                'name' => 'Prof. Ana Reyes',
                'email' => 'ana.reyes@university.edu',
                'employee_id' => 'EMP-2018-001',
                'position' => 'Professor',
                'employment_type' => 'full-time',
                'specializations' => ['Data Structures', 'Algorithms', 'Python Programming'],
                'hire_date' => '2018-06-01',
            ],
            [
                'name' => 'Prof. Carlos Garcia',
                'email' => 'carlos.garcia@university.edu',
                'employee_id' => 'EMP-2021-001',
                'position' => 'Instructor',
                'employment_type' => 'full-time',
                'specializations' => ['Network Administration', 'Cybersecurity', 'Linux'],
                'hire_date' => '2021-08-01',
            ],
            [
                'name' => 'Prof. Elena Mendoza',
                'email' => 'elena.mendoza@university.edu',
                'employee_id' => 'EMP-2022-001',
                'position' => 'Instructor',
                'employment_type' => 'part-time',
                'specializations' => ['Web Design', 'UI/UX', 'Frontend Development'],
                'hire_date' => '2022-01-10',
            ],
            [
                'name' => 'Prof. Ricardo Lim',
                'email' => 'ricardo.lim@university.edu',
                'employee_id' => 'EMP-2017-001',
                'position' => 'Associate Professor',
                'employment_type' => 'full-time',
                'specializations' => ['Software Engineering', 'Agile Methodology', 'System Design'],
                'hire_date' => '2017-08-01',
            ],
            [
                'name' => 'Prof. Jennifer Tan',
                'email' => 'jennifer.tan@university.edu',
                'employee_id' => 'EMP-2023-001',
                'position' => 'Instructor',
                'employment_type' => 'contractual',
                'specializations' => ['Programming Fundamentals', 'Python', 'Data Analysis'],
                'hire_date' => '2023-08-01',
            ],
        ];

        $facultyUsers = [];
        foreach ($ccsFaculty as $faculty) {
            $user = User::create([
                'name' => $faculty['name'],
                'email' => $faculty['email'],
                'password' => Hash::make('password'),
                'role' => 'faculty',
                'email_verified_at' => now(),
            ]);

            FacultyProfile::create([
                'user_id' => $user->id,
                'department_id' => $ccsDept->id,
                'employee_id' => $faculty['employee_id'],
                'position' => $faculty['position'],
                'employment_type' => $faculty['employment_type'],
                'phone' => '0917' . rand(1000000, 9999999),
                'hire_date' => $faculty['hire_date'],
                'specializations' => json_encode($faculty['specializations']),
                'is_active' => true,
            ]);

            $facultyUsers[] = $user;
        }

        // CAS Faculty
        $casFaculty = User::create([
            'name' => 'Prof. Michael Villanueva',
            'email' => 'michael.villanueva@university.edu',
            'password' => Hash::make('password'),
            'role' => 'faculty',
            'email_verified_at' => now(),
        ]);

        FacultyProfile::create([
            'user_id' => $casFaculty->id,
            'department_id' => $casDept->id,
            'employee_id' => 'EMP-2016-001',
            'position' => 'Professor',
            'employment_type' => 'full-time',
            'phone' => '09181234567',
            'hire_date' => '2016-06-01',
            'specializations' => json_encode(['Mathematics', 'Statistics', 'Physics']),
            'is_active' => true,
        ]);

        // Inactive faculty for testing
        $inactiveFaculty = User::create([
            'name' => 'Prof. Retired Teacher',
            'email' => 'retired@university.edu',
            'password' => Hash::make('password'),
            'role' => 'faculty',
            'email_verified_at' => now(),
        ]);

        FacultyProfile::create([
            'user_id' => $inactiveFaculty->id,
            'department_id' => $ccsDept->id,
            'employee_id' => 'EMP-2010-001',
            'position' => 'Professor',
            'employment_type' => 'full-time',
            'phone' => '09191234567',
            'hire_date' => '2010-06-01',
            'specializations' => json_encode(['Legacy Systems']),
            'is_active' => false,
        ]);

        // =============================================
        // 7. CREATE TEACHING ASSIGNMENTS
        // =============================================
        $rooms = Room::where('is_available', true)->get();
        $subjects = Subject::where('is_active', true)->get();
        $sections = Section::where('is_active', true)->get();

        // Helper function to get subject by code
        $getSubject = fn($code) => $subjects->where('code', $code)->first();
        $getSection = fn($program, $name) => $sections->where('program', $program)->where('name', $name)->first();
        $getRoom = fn($name) => $rooms->where('name', $name)->first();

        // Assignments for Prof. Maria Santos (Web Dev, Database)
        $assignments = [
            // Maria Santos - 18 hours (optimal)
            [
                'user' => $facultyUsers[0],
                'subject' => $getSubject('CC106'),
                'section' => $getSection('BSIT', '2A'),
                'room' => $getRoom('Computer Lab 1'),
                'schedules' => [
                    ['day' => 'monday', 'start' => '08:00', 'end' => '10:00'],
                    ['day' => 'wednesday', 'start' => '08:00', 'end' => '11:00'],
                ],
            ],
            [
                'user' => $facultyUsers[0],
                'subject' => $getSubject('CC107'),
                'section' => $getSection('BSIT', '2B'),
                'room' => $getRoom('Computer Lab 2'),
                'schedules' => [
                    ['day' => 'tuesday', 'start' => '10:00', 'end' => '12:00'],
                    ['day' => 'thursday', 'start' => '10:00', 'end' => '13:00'],
                ],
            ],
            [
                'user' => $facultyUsers[0],
                'subject' => $getSubject('CC106'),
                'section' => $getSection('BSCS', '2A'),
                'room' => $getRoom('Computer Lab 1'),
                'schedules' => [
                    ['day' => 'friday', 'start' => '08:00', 'end' => '10:00'],
                    ['day' => 'friday', 'start' => '13:00', 'end' => '16:00'],
                ],
            ],

            // Juan Dela Cruz - 15 hours (optimal)
            [
                'user' => $facultyUsers[1],
                'subject' => $getSubject('CC105'),
                'section' => $getSection('BSIT', '2A'),
                'room' => $getRoom('Computer Lab 2'),
                'schedules' => [
                    ['day' => 'monday', 'start' => '13:00', 'end' => '15:00'],
                    ['day' => 'wednesday', 'start' => '13:00', 'end' => '16:00'],
                ],
            ],
            [
                'user' => $facultyUsers[1],
                'subject' => $getSubject('CC111'),
                'section' => $getSection('BSIT', '3A'),
                'room' => $getRoom('Computer Lab 3'),
                'schedules' => [
                    ['day' => 'tuesday', 'start' => '08:00', 'end' => '10:00'],
                    ['day' => 'thursday', 'start' => '08:00', 'end' => '11:00'],
                ],
            ],
            [
                'user' => $facultyUsers[1],
                'subject' => $getSubject('CC105'),
                'section' => $getSection('BSCS', '2A'),
                'room' => $getRoom('Computer Lab 2'),
                'schedules' => [
                    ['day' => 'friday', 'start' => '10:00', 'end' => '12:00'],
                    ['day' => 'saturday', 'start' => '08:00', 'end' => '11:00'],
                ],
            ],

            // Ana Reyes - 21 hours (max optimal)
            [
                'user' => $facultyUsers[2],
                'subject' => $getSubject('CC104'),
                'section' => $getSection('BSIT', '2A'),
                'room' => $getRoom('Room 201'),
                'schedules' => [
                    ['day' => 'monday', 'start' => '10:00', 'end' => '12:00'],
                    ['day' => 'wednesday', 'start' => '10:00', 'end' => '13:00'],
                ],
            ],
            [
                'user' => $facultyUsers[2],
                'subject' => $getSubject('CC104'),
                'section' => $getSection('BSCS', '2A'),
                'room' => $getRoom('Room 202'),
                'schedules' => [
                    ['day' => 'tuesday', 'start' => '13:00', 'end' => '15:00'],
                    ['day' => 'thursday', 'start' => '13:00', 'end' => '16:00'],
                ],
            ],
            [
                'user' => $facultyUsers[2],
                'subject' => $getSubject('CC102'),
                'section' => $getSection('BSIT', '1A'),
                'room' => $getRoom('Computer Lab 1'),
                'schedules' => [
                    ['day' => 'monday', 'start' => '15:00', 'end' => '17:00'],
                    ['day' => 'friday', 'start' => '08:00', 'end' => '11:00'],
                ],
            ],
            [
                'user' => $facultyUsers[2],
                'subject' => $getSubject('CC102'),
                'section' => $getSection('BSIT', '1B'),
                'room' => $getRoom('Computer Lab 2'),
                'schedules' => [
                    ['day' => 'wednesday', 'start' => '15:00', 'end' => '17:00'],
                    ['day' => 'friday', 'start' => '13:00', 'end' => '16:00'],
                ],
            ],

            // Carlos Garcia - 10 hours (underload)
            [
                'user' => $facultyUsers[3],
                'subject' => $getSubject('CC110'),
                'section' => $getSection('BSIT', '3A'),
                'room' => $getRoom('Network Lab'),
                'schedules' => [
                    ['day' => 'tuesday', 'start' => '13:00', 'end' => '15:00'],
                    ['day' => 'thursday', 'start' => '13:00', 'end' => '16:00'],
                ],
            ],
            [
                'user' => $facultyUsers[3],
                'subject' => $getSubject('CC112'),
                'section' => $getSection('BSIT', '4A'),
                'room' => $getRoom('Room 301'),
                'schedules' => [
                    ['day' => 'monday', 'start' => '08:00', 'end' => '11:00'],
                ],
            ],

            // Ricardo Lim - 24 hours (overload)
            [
                'user' => $facultyUsers[5],
                'subject' => $getSubject('CC108'),
                'section' => $getSection('BSIT', '3A'),
                'room' => $getRoom('Room 201'),
                'schedules' => [
                    ['day' => 'monday', 'start' => '08:00', 'end' => '11:00'],
                ],
            ],
            [
                'user' => $facultyUsers[5],
                'subject' => $getSubject('CC108'),
                'section' => $getSection('BSIT', '3B'),
                'room' => $getRoom('Room 202'),
                'schedules' => [
                    ['day' => 'tuesday', 'start' => '08:00', 'end' => '11:00'],
                ],
            ],
            [
                'user' => $facultyUsers[5],
                'subject' => $getSubject('CC108'),
                'section' => $getSection('BSCS', '3A'),
                'room' => $getRoom('Room 201'),
                'schedules' => [
                    ['day' => 'wednesday', 'start' => '08:00', 'end' => '11:00'],
                ],
            ],
            [
                'user' => $facultyUsers[5],
                'subject' => $getSubject('CC103'),
                'section' => $getSection('BSIT', '1A'),
                'room' => $getRoom('Computer Lab 3'),
                'schedules' => [
                    ['day' => 'thursday', 'start' => '08:00', 'end' => '10:00'],
                    ['day' => 'friday', 'start' => '08:00', 'end' => '11:00'],
                ],
            ],
            [
                'user' => $facultyUsers[5],
                'subject' => $getSubject('CC103'),
                'section' => $getSection('BSIT', '1B'),
                'room' => $getRoom('Computer Lab 3'),
                'schedules' => [
                    ['day' => 'thursday', 'start' => '13:00', 'end' => '15:00'],
                    ['day' => 'saturday', 'start' => '08:00', 'end' => '11:00'],
                ],
            ],

            // Jennifer Tan (contractual) - 9 hours
            [
                'user' => $facultyUsers[6],
                'subject' => $getSubject('CC101'),
                'section' => $getSection('BSIT', '1C'),
                'room' => $getRoom('Computer Lab 1'),
                'schedules' => [
                    ['day' => 'tuesday', 'start' => '15:00', 'end' => '17:00'],
                    ['day' => 'thursday', 'start' => '15:00', 'end' => '18:00'],
                ],
            ],
            [
                'user' => $facultyUsers[6],
                'subject' => $getSubject('CC101'),
                'section' => $getSection('BSCS', '1A'),
                'room' => $getRoom('Computer Lab 2'),
                'schedules' => [
                    ['day' => 'saturday', 'start' => '08:00', 'end' => '10:00'],
                    ['day' => 'saturday', 'start' => '13:00', 'end' => '15:00'],
                ],
            ],

            // CAS Faculty - Math
            [
                'user' => $casFaculty,
                'subject' => $getSubject('GE101'),
                'section' => $getSection('BSIT', '1A'),
                'room' => $getRoom('Room 101'),
                'schedules' => [
                    ['day' => 'monday', 'start' => '13:00', 'end' => '16:00'],
                ],
            ],
            [
                'user' => $casFaculty,
                'subject' => $getSubject('GE101'),
                'section' => $getSection('BSIT', '1B'),
                'room' => $getRoom('Room 102'),
                'schedules' => [
                    ['day' => 'tuesday', 'start' => '13:00', 'end' => '16:00'],
                ],
            ],
            [
                'user' => $casFaculty,
                'subject' => $getSubject('GE101'),
                'section' => $getSection('BSCS', '1A'),
                'room' => $getRoom('Room 101'),
                'schedules' => [
                    ['day' => 'wednesday', 'start' => '13:00', 'end' => '16:00'],
                ],
            ],
        ];

        foreach ($assignments as $assignmentData) {
            if (!$assignmentData['subject'] || !$assignmentData['section']) continue;

            $totalHours = 0;
            foreach ($assignmentData['schedules'] as $sched) {
                $start = strtotime($sched['start']);
                $end = strtotime($sched['end']);
                $totalHours += ($end - $start) / 3600;
            }

            $assignment = TeachingAssignment::create([
                'user_id' => $assignmentData['user']->id,
                'subject_id' => $assignmentData['subject']->id,
                'section_id' => $assignmentData['section']->id,
                'semester_id' => $firstSem2024->id,
                'hours_per_week' => $totalHours,
                'status' => 'approved',
            ]);

            foreach ($assignmentData['schedules'] as $sched) {
             Schedule::create([
    'teaching_assignment_id' => $assignment->id,
    'room_id' => $assignmentData['room']?->id,
    'day' => $sched['day'], // ✅ CORRECT
    'start_time' => $sched['start'],
    'end_time' => $sched['end'],
]);

            }
        }

        // =============================================
        // 8. CREATE WORKLOAD ADJUSTMENTS
        // =============================================
        
        // Pending request from overloaded faculty
        WorkloadAdjustment::create([
            'user_id' => $facultyUsers[5]->id, // Ricardo Lim (overload)
            'semester_id' => $firstSem2024->id,
            'type' => 'decrease',
            'requested_hours' => 18,
            'reason' => 'I am currently handling 24 hours of teaching load which is above the maximum recommended hours. I am requesting a reduction to 18 hours to maintain teaching quality and allow time for research activities. I have been experiencing difficulties in providing quality feedback to students due to the heavy workload.',
            'status' => 'pending',
        ]);

        // Pending request from underloaded faculty
        WorkloadAdjustment::create([
            'user_id' => $facultyUsers[3]->id, // Carlos Garcia (underload)
            'semester_id' => $firstSem2024->id,
            'type' => 'increase',
            'requested_hours' => 15,
            'reason' => 'I am currently handling only 10 hours which is below the minimum requirement. I am willing and available to take on additional classes, particularly in Network Administration or Information Security subjects.',
            'status' => 'pending',
        ]);

        // Approved request
        WorkloadAdjustment::create([
            'user_id' => $facultyUsers[0]->id, // Maria Santos
            'semester_id' => $firstSem2024->id,
            'type' => 'reassign',
            'requested_hours' => null,
            'reason' => 'Requesting to transfer CC107 (Web Development) for BSIT 2B section to another instructor as I will be attending a conference during the second half of the semester.',
            'status' => 'approved',
            'admin_notes' => 'Approved. Please coordinate with the department for the reassignment of the class.',
            'approved_by' => $admin->id,
            'approved_at' => now()->subDays(5),
        ]);

        // Rejected request
        WorkloadAdjustment::create([
            'user_id' => $facultyUsers[4]->id, // Elena Mendoza (part-time)
            'semester_id' => $firstSem2024->id,
            'type' => 'increase',
            'requested_hours' => 18,
            'reason' => 'I would like to increase my teaching load to full-time status.',
            'status' => 'rejected',
            'admin_notes' => 'Request denied. Part-time faculty are limited to maximum 12 hours per department policy. Please apply for full-time position through HR if interested.',
            'approved_by' => $admin->id,
            'approved_at' => now()->subDays(10),
        ]);

        // Leave request
        WorkloadAdjustment::create([
            'user_id' => $facultyUsers[1]->id, // Juan Dela Cruz
            'semester_id' => $firstSem2024->id,
            'type' => 'leave',
            'requested_hours' => null,
            'reason' => 'Requesting leave for December 15-20 for personal family matters. Classes during this period will need substitute instructors.',
            'status' => 'pending',
        ]);

        // =============================================
        // 9. CREATE NOTIFICATIONS
        // =============================================
        
        // For overloaded faculty
        NotificationCustom::create([
            'user_id' => $facultyUsers[5]->id,
            'title' => 'Workload Alert: Overload Detected',
            'message' => 'Your current teaching load of 24 hours exceeds the maximum recommended hours (21). Please consider submitting a workload adjustment request.',
            'type' => 'warning',
            'is_read' => false,
        ]);

        // For approved adjustment
        NotificationCustom::create([
            'user_id' => $facultyUsers[0]->id,
            'title' => 'Adjustment Request Approved',
            'message' => 'Your workload adjustment request for reassignment has been approved. Please check the admin notes for further instructions.',
            'type' => 'success',
            'link' => '/adjustments',
            'is_read' => true,
        ]);

        // For rejected adjustment
        NotificationCustom::create([
            'user_id' => $facultyUsers[4]->id,
            'title' => 'Adjustment Request Rejected',
            'message' => 'Your workload adjustment request for increase has been rejected. Please check the admin notes for the reason.',
            'type' => 'error',
            'link' => '/adjustments',
            'is_read' => false,
        ]);

        // General notifications
        NotificationCustom::create([
            'user_id' => $facultyUsers[1]->id,
            'title' => 'New Schedule Assigned',
            'message' => 'You have been assigned to teach CC111 (Mobile App Development) for BSIT 3A. Please check your schedule for details.',
            'type' => 'info',
            'link' => '/dashboard',
            'is_read' => false,
        ]);

        NotificationCustom::create([
            'user_id' => $facultyUsers[2]->id,
            'title' => 'Room Change Notice',
            'message' => 'The room for CC104 (Data Structures) BSIT 2A has been changed from Room 201 to Room 202 effective next week.',
            'type' => 'info',
            'is_read' => false,
        ]);

        // Admin notifications
        NotificationCustom::create([
            'user_id' => $admin->id,
            'title' => 'New Adjustment Request',
            'message' => 'Prof. Ricardo Lim has submitted a workload decrease request. Please review at your earliest convenience.',
            'type' => 'info',
            'link' => '/adjustments',
            'is_read' => false,
        ]);

        NotificationCustom::create([
            'user_id' => $admin->id,
            'title' => 'New Adjustment Request',
            'message' => 'Prof. Carlos Garcia has submitted a workload increase request.',
            'type' => 'info',
            'link' => '/adjustments',
            'is_read' => false,
        ]);

        NotificationCustom::create([
            'user_id' => $admin->id,
            'title' => 'Leave Request Submitted',
            'message' => 'Prof. Juan Dela Cruz has submitted a leave request for December 15-20.',
            'type' => 'warning',
            'link' => '/adjustments',
            'is_read' => false,
        ]);

        // =============================================
        // 10. CREATE WORKLOAD HISTORY
        // =============================================
        
        // Create historical data for a faculty member
    $historySemesters = Semester::all();

foreach ($facultyUsers as $faculty) {
    foreach ($historySemesters as $sem) {
        $baseHours = rand(12, 24);

        WorkloadHistory::create([
            'user_id' => $faculty->id,
            'semester_id' => $sem->id,
            'total_hours' => $baseHours,
            'lecture_hours' => round($baseHours * 0.4),
            'lab_hours' => round($baseHours * 0.6),
            'subjects_count' => rand(2, 4),
            'sections_count' => rand(2, 5),
            'recorded_at' => now(), // ✅ REQUIRED FIX
        ]);
    }
}

        // =============================================
        // OUTPUT SUMMARY
        // =============================================
        $this->command->info('');
        $this->command->info('========================================');
        $this->command->info('  FACULTY WORKLOAD SEEDER COMPLETED');
        $this->command->info('========================================');
        $this->command->info('');
        $this->command->info('Created:');
        $this->command->info('  - 5 Departments');
        $this->command->info('  - 2 Academic Years');
        $this->command->info('  - 4 Semesters');
        $this->command->info('  - 15 Rooms');
        $this->command->info('  - 24 Subjects');
        $this->command->info('  - 17 Sections');
        $this->command->info('  - 11 Users (1 Admin, 1 Dean, 9 Faculty)');
        $this->command->info('  - 20+ Teaching Assignments with Schedules');
        $this->command->info('  - 5 Workload Adjustments (various statuses)');
        $this->command->info('  - 8 Notifications');
        $this->command->info('');
        $this->command->info('========================================');
        $this->command->info('  LOGIN CREDENTIALS');
        $this->command->info('========================================');
        $this->command->info('');
        $this->command->info('  ADMIN:');
        $this->command->info('  Email: admin@facultyworkload.com');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('  DEAN:');
        $this->command->info('  Email: dean.ccs@university.edu');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('  FACULTY (Optimal Load - 18hrs):');
        $this->command->info('  Email: maria.santos@university.edu');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('  FACULTY (Overload - 24hrs):');
        $this->command->info('  Email: ricardo.lim@university.edu');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('  FACULTY (Underload - 10hrs):');
        $this->command->info('  Email: carlos.garcia@university.edu');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('========================================');
    }
}
<?php

// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {

        // Call other seeders
        $this->call([
            UserSeeder::class,             // Admin and base users first
            TeacherSeeder::class,          // Teachers need users first
            ManageClassSeeder::class,      // Classes depend on teachers (staff)
            SubjectSeeder::class,          // Subjects depend on classes and teachers
            ManageSectionSeeder::class,    // Sections depend on classes and teachers
            AdmitStudentSeeder::class,     // Students depend on sections and classes
            AcademicSessionSeeder::class,  // Academic sessions for exams
            ExamListSeeder::class,         // Exams depend on academic sessions
            AccountantSeeder::class,       // Accountants - independent but after users
            FeeTypeSeeder::class,          // Fee Types for fees
            DiscountSeeder::class,         // Discounts for fees
            FeeCollectionSeeder::class,    // Fee collections depend on above
            ScheduleSeeder::class,         // Schedule depends on classes, teachers, subjects
            SalaryGradeSeeder::class,
            ExamScheduleSeeder::class,
            MarksEntrySeeder::class,
            LeaveTypeSeeder::class,
            StudentScheduleSeeder::class,
        ]);

    }
}

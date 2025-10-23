<?php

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
        // Ensure TeacherSeeder runs before ManageClassSeeder
        $this->call([
            UserSeeder::class,
            TeacherSeeder::class,
            ManageClassSeeder::class,
            SubjectSeeder::class,
            ManageSectionSeeder::class,
            AdmitStudentSeeder::class,
            AcademicSessionSeeder::class,
            ExamListSeeder::class,
            AccountantSeeder::class,
            FeeTypeSeeder::class,
            DiscountSeeder::class,
            FeeCollectionSeeder::class,
            ScheduleSeeder::class,
            SalaryGradeSeeder::class,
            ExamScheduleSeeder::class,
            MarksEntrySeeder::class,
            LeaveTypeSeeder::class,
            StudentScheduleSeeder::class,
        ]);
    }
}

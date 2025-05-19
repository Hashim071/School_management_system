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
            UserSeeder::class,
            TeacherSeeder::class,
            ManageClassSeeder::class,
            SubjectSeeder::class,
            ManageSectionSeeder::class,
            AdmitStudentSeeder::class,
            AcademicSessionSeeder::class,
            ExamListSeeder::class,
            AccountantSeeder::class,
            ScheduleSeeder::class,
            FeeCollectionSeeder::class,
            FeeTypeSeeder::class,
            DiscountSeeder::class,
            SalaryGradeSeeder::class,
            ExamScheduleSeeder::class,
            MarksEntrySeeder::class,
            LeaveTypeSeeder::class,

        ]);
    }
}

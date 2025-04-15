<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\ManageClass;
use App\Models\Teacher;
use Carbon\Carbon;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Fetch existing classes dynamically
        $class9 = ManageClass::where('name', 'Class 9')->first();
        $class10 = ManageClass::where('name', 'Class 10')->first();

        if (!$class9 || !$class10) {
            throw new \Exception("Classes not found! Make sure ManageClassSeeder is run first.");
        }

        // Fetch existing teachers dynamically
        $teacherForClass9 = Teacher::where('subject_specialization', 'Mathematics')->first();
        $teacherForClass10 = Teacher::where('subject_specialization', 'Physics')->first();

        // Handle missing teacher cases
        if (!$teacherForClass9 || !$teacherForClass10) {
            \Log::error("Teachers not found for Class 9 (Mathematics) or Class 10 (Physics). Assigning default teachers.");

            // Fallback teachers
            if (!$teacherForClass9) {
                // Fallback for Class 9 (Mathematics)
                $teacherForClass9 = Teacher::create([
                    'staff_id' => 1, // Use a default or an existing staff ID
                    'subject_specialization' => 'Mathematics',
                    'experience_years' => 5
                ]);
            }

            if (!$teacherForClass10) {
                // Fallback for Class 10 (Physics)
                $teacherForClass10 = Teacher::create([
                    'staff_id' => 2, // Use a default or an existing staff ID
                    'subject_specialization' => 'Physics',
                    'experience_years' => 5
                ]);
            }
        }

        // Insert subjects with teachers
        DB::table('subjects')->insert([
            // Subjects for Class 9 with assigned teachers
            [
                'name' => 'Mathematics',
                'class_id' => $class9->id,
                'teacher_id' => $teacherForClass9->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Science',
                'class_id' => $class9->id,
                'teacher_id' => $teacherForClass9->id, // Assigning teacher to Science
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'English',
                'class_id' => $class9->id,
                'teacher_id' => $teacherForClass9->id, // Assigning teacher to English
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Subjects for Class 10 with assigned teachers
            [
                'name' => 'Mathematics',
                'class_id' => $class10->id,
                'teacher_id' => $teacherForClass9->id, // Assigning teacher to Mathematics
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Physics',
                'class_id' => $class10->id,
                'teacher_id' => $teacherForClass10->id, // Assigning teacher to Physics
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Chemistry',
                'class_id' => $class10->id,
                'teacher_id' => $teacherForClass10->id, // Assigning teacher to Chemistry
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}

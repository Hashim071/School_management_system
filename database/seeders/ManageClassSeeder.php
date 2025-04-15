<?php

namespace Database\Seeders;

use App\Models\ManageClass;
use App\Models\Staff;
use Illuminate\Database\Seeder;

class ManageClassSeeder extends Seeder
{
    public function run()
    {
        // Find or create staff members who are teachers
        $teacher1 = Staff::firstOrCreate(
            ['name' => 'John Doe', 'staff_type' => 'teacher'],
            [
                'user_id' => 1, // Assuming admin created them, change as needed
                'birthday' => '1985-07-10',
                'gender' => 'Male',
                'address' => '123 Street, City, Country',
                'phone' => '1234567891',
                'email' => 'john.doe@example.com',
                'salary' => 50000,
                'joining_date' => now(),
                'status' => 'active'
            ]
        );

        $teacher2 = Staff::firstOrCreate(
            ['name' => 'Jane Smith', 'staff_type' => 'teacher'],
            [
                'user_id' => 1, // Assuming admin created them, change as needed
                'birthday' => '1990-12-15',
                'gender' => 'Female',
                'address' => '456 Avenue, City, Country',
                'phone' => '0987654321',
                'email' => 'jane.smith@example.com',
                'salary' => 55000,
                'joining_date' => now(),
                'status' => 'active'
            ]
        );

        // Create classes and link to the teachers
        ManageClass::create([
            'name' => 'Class 9',
            'numeric_name' => 101,
            'teacher_id' => $teacher1->id, // Referencing staff_id
        ]);

        ManageClass::create([
            'name' => 'Class 10',
            'numeric_name' => 102,
            'teacher_id' => $teacher2->id, // Referencing staff_id
        ]);
    }
}

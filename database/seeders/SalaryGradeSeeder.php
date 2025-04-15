<?php

namespace Database\Seeders;

use App\Models\SalaryGrade;
use App\Models\Staff;
use Illuminate\Database\Seeder;

class SalaryGradeSeeder extends Seeder
{
    public function run()
    {
        // Fetch all staff members
        $staff = Staff::all();

        foreach ($staff as $staffMember) {
            // Generate some sample salary data for each staff member
            $basic_salary = 50000;
            $house_rent = 10000;
            $transport_allowance = 5000;
            $medical_allowance = 3000;
            $overtime_hourly_rate = 150;
            $overtime_total_hours = rand(5, 20); // Generating random Overtime Total Hours (between 5 to 20 hours)
            $total_deduction = 2000; // Sample deduction value

            // Calculate total allowance, overtime, gross salary, and net salary
            $total_allowance = $house_rent + $transport_allowance + $medical_allowance;
            $overtime_amount = $overtime_hourly_rate * $overtime_total_hours; // Overtime calculation
            $gross_salary = $basic_salary + $total_allowance + $overtime_amount;
            $net_salary = $gross_salary - $total_deduction;

            // Create salary grade for the staff member
            SalaryGrade::create([
                'staff_id' => $staffMember->id,
                'basic_salary' => $basic_salary,
                'house_rent' => $house_rent,
                'transport_allowance' => $transport_allowance,
                'medical_allowance' => $medical_allowance,
                'overtime_hourly_rate' => $overtime_hourly_rate,
                'overtime_total_hours' => $overtime_total_hours, // Store the overtime total hours
                'total_allowance' => $total_allowance,
                'total_deduction' => $total_deduction,
                'gross_salary' => $gross_salary,
                'net_salary' => $net_salary,
            ]);
        }
    }
}

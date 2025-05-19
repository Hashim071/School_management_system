<?php

namespace App\Http\Controllers\Accountant\Payroll;

use App\Models\Staff;
use App\Models\SalaryGrade;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AccountantSalaryGradeController extends Controller
{
    public function index()
    {
        // Eager load staff data to avoid N+1 query issue
        $salaryGrades = SalaryGrade::with('staff')->paginate(10);  // Paginate for better performance
        $staff = Staff::all();  // Get all staff data

        // Pass both salary grades and staff data to the view
        return view('accountants.payroll.salary_grade', compact('salaryGrades', 'staff'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'basic_salary' => 'required|numeric',
            'house_rent' => 'required|numeric',
            'transport_allowance' => 'required|numeric',
            'medical_allowance' => 'required|numeric',
            'overtime_hourly_rate' => 'required|numeric',
            'overtime_total_hours' => 'required|numeric', // Added validation for overtime total hours
            'total_deduction' => 'required|numeric',
        ]);

        // Calculate total allowance, overtime, gross salary, and net salary
        $total_allowance = $request->house_rent + $request->transport_allowance + $request->medical_allowance;
        $overtime_amount = $request->overtime_hourly_rate * $request->overtime_total_hours; // Overtime calculation
        $gross_salary = $request->basic_salary + $total_allowance + $overtime_amount;
        $net_salary = $gross_salary - $request->total_deduction;

        // Create salary grade
        SalaryGrade::create([
            'staff_id' => $request->staff_id,
            'basic_salary' => $request->basic_salary,
            'house_rent' => $request->house_rent,
            'transport_allowance' => $request->transport_allowance,
            'medical_allowance' => $request->medical_allowance,
            'overtime_hourly_rate' => $request->overtime_hourly_rate,
            'overtime_total_hours' => $request->overtime_total_hours, // Storing overtime total hours
            'total_allowance' => $total_allowance,
            'total_deduction' => $request->total_deduction,
            'gross_salary' => $gross_salary,
            'net_salary' => $net_salary,
        ]);

        // Redirect back with success message
        return redirect()->route('payroll.salary_grade.index')
            ->with('success', 'Salary grade created successfully');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'basic_salary' => 'required|numeric',
            'house_rent' => 'required|numeric',
            'transport_allowance' => 'required|numeric',
            'medical_allowance' => 'required|numeric',
            'overtime_hourly_rate' => 'required|numeric',
            'overtime_total_hours' => 'required|numeric', // Validation for overtime total hours
            'total_deduction' => 'required|numeric',
        ]);

        // Find the salary grade by ID
        $salaryGrade = SalaryGrade::findOrFail($id);

        // Calculate total allowance, overtime, gross salary, and net salary
        $total_allowance = $request->house_rent + $request->transport_allowance + $request->medical_allowance;
        $overtime_amount = $request->overtime_hourly_rate * $request->overtime_total_hours; // Overtime calculation
        $gross_salary = $request->basic_salary + $total_allowance + $overtime_amount;
        $net_salary = $gross_salary - $request->total_deduction;

        // Update the salary grade
        $salaryGrade->update([
            'staff_id' => $request->staff_id,
            'basic_salary' => $request->basic_salary,
            'house_rent' => $request->house_rent,
            'transport_allowance' => $request->transport_allowance,
            'medical_allowance' => $request->medical_allowance,
            'overtime_hourly_rate' => $request->overtime_hourly_rate,
            'overtime_total_hours' => $request->overtime_total_hours, // Updating overtime total hours
            'total_allowance' => $total_allowance,
            'total_deduction' => $request->total_deduction,
            'gross_salary' => $gross_salary,
            'net_salary' => $net_salary,
        ]);

        // Redirect back with success message
        return redirect()->route('accountants.payroll.salary_grade.index')->with('success', 'Salary grade updated successfully');
    }

    public function getStaffByType($type)
    {
        $staff = Staff::where('staff_type', $type)->get();
        return response()->json($staff);
    }
    public function destroy($id)
    {
        // Find the salary grade by ID
        $salaryGrade = SalaryGrade::findOrFail($id);

        // Delete the salary grade
        $salaryGrade->delete();

        // Redirect back with a success message
        return redirect()->route('accountants.payroll.salary_grade.index')->with('success', 'Salary grade deleted successfully');
    }
}

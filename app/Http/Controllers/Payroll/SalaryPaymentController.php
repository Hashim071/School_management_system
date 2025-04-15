<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\SalaryGrade;  // <-- Import SalaryGrade model
use App\Models\SalaryPayment;
use Illuminate\Http\Request;

class SalaryPaymentController extends Controller
{
    // Show the salary payment form
    public function index(Request $request)
    {
        // Fetch all staff members
        $staff = Staff::all();

        // If a staff member is selected, get their salary grade details
        $salaryDetails = null;
        if ($request->has('staff_id')) {
            $staffId = $request->staff_id;
            $salaryDetails = SalaryGrade::where('staff_id', $staffId)->first();  // Get salary details for the selected staff
        }

        // Get the salary payment history
        $salaryHistory = SalaryPayment::where('staff_id', $request->staff_id)->get();

        return view('payroll.salary_payment', compact('staff', 'salaryDetails', 'salaryHistory'));
    }

    // Store the salary payment data
    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'month' => 'required|string',
            'payment_method' => 'required|string',
            'bank_name' => 'nullable|string',
            'cheque_number' => 'nullable|string',
            'gross_salary' => 'required|numeric',
            'net_salary' => 'required|numeric',
        ]);

        // Store the salary payment details
        SalaryPayment::create([
            'staff_id' => $request->staff_id,
            'month' => $request->month,
            'payment_method' => $request->payment_method,
            'bank_name' => $request->bank_name,
            'cheque_number' => $request->cheque_number,
            'gross_salary' => $request->gross_salary,
            'net_salary' => $request->net_salary,
        ]);

        return redirect()->route('payroll.salary_payment.index', ['staff_id' => $request->staff_id])->with('success', 'Salary Payment Saved');
    }
}

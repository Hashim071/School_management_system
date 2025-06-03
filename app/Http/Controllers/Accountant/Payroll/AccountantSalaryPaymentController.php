<?php

namespace App\Http\Controllers\Accountant\Payroll;

use App\Models\Staff;
use App\Models\SalaryGrade;
use Illuminate\Http\Request;
use App\Models\SalaryPayment;
use App\Http\Controllers\Controller;

class AccountantSalaryPaymentController extends Controller
{
    // Show the salary payment form
    public function index(Request $request)
    {
        $staff = Staff::all();  // Default fetch for all staff

        // If a staff type is selected, filter staff based on that type
        if ($request->ajax()) {
            if ($request->has('type') && in_array($request->type, ['teacher', 'accountant'])) {
                $staff = Staff::where('staff_type', $request->type)->get();
            }

            return response()->json(['staff' => $staff]);
        }

        // If a staff member is selected, get their salary grade details
        $salaryDetails = null;
        if ($request->has('staff_id')) {
            $staffId = $request->staff_id;
            $salaryDetails = SalaryGrade::where('staff_id', $staffId)->first();  // Get salary details for the selected staff
        }

        // Get the salary payment history
        $salaryHistory = SalaryPayment::where('staff_id', $request->staff_id)->get();

        return view('accountants.payroll.salary_payment', compact('staff', 'salaryDetails', 'salaryHistory'));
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

        return redirect()->route('accountants.payroll.salary_payment.index', ['staff_id' => $request->staff_id])->with('success', 'Salary Payment Saved');
    }

    public function getStaffByType($type)
    {
        $staff = Staff::where('staff_type', $type)->get(); // Fetch staff based on type

        return response()->json($staff);
    }
}

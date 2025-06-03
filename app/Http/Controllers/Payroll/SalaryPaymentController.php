<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\SalaryGrade;
use App\Models\SalaryPayment;
use Illuminate\Http\Request;

class SalaryPaymentController extends Controller
{
    // Show salary payment form and salary history
    public function index(Request $request)
    {
        $staff = Staff::all();
        $salaryDetails = null;
        $salaryHistory = collect();

        if ($request->has('staff_id')) {
            $staffId = $request->staff_id;
            $salaryDetails = SalaryGrade::where('staff_id', $staffId)->first();

            $salaryHistory = SalaryPayment::where('staff_id', $staffId)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('payroll.salary_payment', compact('staff', 'salaryDetails', 'salaryHistory'));
    }


    // Store salary payment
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
        $existingPayment = SalaryPayment::where('staff_id', $request->staff_id)
            ->where('month', $request->month)
            ->first();

        if ($existingPayment) {
            return redirect()->back()->withErrors(['duplicate' => 'Salary for this month has already been paid to the selected staff.']);
        }
        SalaryPayment::create([
            'staff_id' => $request->staff_id,
            'month' => $request->month,
            'payment_method' => $request->payment_method,
            'bank_name' => $request->bank_name,
            'cheque_number' => $request->cheque_number,
            'gross_salary' => $request->gross_salary,
            'net_salary' => $request->net_salary,
        ]);

        // Redirect with staff_id as query param so index() knows which staff history to load
        return redirect()->route('payroll.salary_payment.index', ['staff_id' => $request->staff_id])
        ->with('success', 'Salary Payment Saved');
    }

}

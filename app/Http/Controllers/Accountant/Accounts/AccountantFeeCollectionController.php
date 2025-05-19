<?php

namespace App\Http\Controllers\Accountant\Accounts;

use App\Models\FeeType;
use App\Models\Discount;
use App\Models\ManageClass;
use App\Models\AdmitStudent;
use Illuminate\Http\Request;
use App\Models\FeeCollection;
use App\Http\Controllers\Controller;

class AccountantFeeCollectionController extends Controller
{
    // Constructor removed the middleware logic

    public function create()
    {
        // Controller logic for creating fee collection
        $classes = ManageClass::all();
        $students = AdmitStudent::all();
        $feeTypes = FeeType::all();
        $discounts = Discount::all();
        $collections = FeeCollection::with('student', 'class')->latest()->get();

        return view('accountants.accounts.fee_collection', compact('classes', 'students', 'feeTypes', 'collections', 'discounts'));
    }

    public function store(Request $request)
    {
        $existingFee = FeeCollection::where('class_id', $request->class_id)
            ->where('student_id', $request->student_id)
            ->where('month', $request->month)
            ->first();

        if ($existingFee) {
            return redirect()->back()->withErrors([
                'error' => 'Fee for this student in the specified month has already been submitted.'
            ]);
        }

        $request->validate([
            'class_id' => 'required|exists:manage_classes,id',
            'student_id' => 'required|exists:admit_students,id',
            'fee_type' => 'required|array',
            'fee_amount' => 'required|numeric',
            'month' => 'required',
            'discount' => 'required|in:Yes,No',
            'status' => 'required|in:Paid,Unpaid',
        ]);

        $data = $request->all();

        $feeCollection = FeeCollection::create($data);

        // Set the session to show the invoice modal
        session([
            'show_invoice' => true,
            'invoice_data' => [
                'student_id' => $feeCollection->student_id,
                'class_id' => $feeCollection->class_id,
                'fee_type' => $feeCollection->fee_type,
                'fee_amount' => $feeCollection->fee_amount,
                'discount' => $feeCollection->discount,
                'status' => $feeCollection->status,
                'month' => $feeCollection->month,
                'paid_date' => now()->toDateString(),
            ]
        ]);

        return redirect()->route('accountants.fee_collection.create')
            ->with('success', 'Fee collection recorded successfully!');
    }


    public function getStudentsByClass($class_id)
    {
        // Get students who belong to the selected class
        $students = AdmitStudent::where('class_id', $class_id)->get();

        // Return the students as a JSON response
        return response()->json($students);
    }


}

<?php

// app/Http/Controllers/Accounts/FeeCollectionController.php
namespace App\Http\Controllers\Accounts;

use App\Models\FeeType;
use App\Models\Discount;
use App\Models\ManageClass;
use App\Models\AdmitStudent;
use Illuminate\Http\Request;
use App\Models\FeeCollection;
use App\Http\Controllers\Controller;

class FeeCollectionController extends Controller
{
    public function index()
    {
        $classes = ManageClass::all();
        $students = AdmitStudent::all();
        $feeTypes = FeeType::all();
        $discounts = Discount::all();
        $collections = FeeCollection::with('student', 'class')->latest()->get();

        // Calculate total fees collected (sum of fee_amount for all 'Paid' or all statuses as needed)
        $totalFeesCollected = FeeCollection::where('status', 'Paid')->sum('fee_amount');

        return view('accounts.fee_collection', compact('classes', 'students', 'feeTypes', 'collections', 'discounts', 'totalFeesCollected'));
    }


    public function store(Request $request)
    {
        // Validate that the fee has not already been submitted for this student, class, and month
        $existingFee = FeeCollection::where('class_id', $request->class_id)
            ->where('student_id', $request->student_id)
            ->where('month', $request->month)
            ->first();

        if ($existingFee) {
            // Return an error message if the fee is already submitted for this student in the specified month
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

        FeeCollection::create($data);

        return redirect()->route('fee_collection.index')
            ->with('success', 'Fee collection recorded successfully!')
            ->with('show_invoice', true)
            ->with('invoice_data', [
                'class_id' => $request->class_id,
                'student_id' => $request->student_id,
                'student_name' => AdmitStudent::find($request->student_id)->name ?? 'N/A',
                'status' => $request->status,
                'fee_type' => $request->fee_type,
                'fee_amount' => $request->fee_amount,
                'month' => $request->month,
                'paid_date' => now()->format('d M, Y'),
                'discount' => $request->discount,
            ]);
    }

    public function getStudentsByClass($class_id)
    {
        $students = AdmitStudent::where('class_id', $class_id)->get();
        return response()->json($students);
    }


}

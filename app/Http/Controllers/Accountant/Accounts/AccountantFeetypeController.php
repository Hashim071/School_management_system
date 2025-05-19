<?php

namespace App\Http\Controllers\Accountant\Accounts;

use App\Models\FeeType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AccountantFeetypeController extends Controller
{
    public function index()
    {
        $feeTypes = FeeType::all();
        return view('accountants.accounts.fee_type', compact('feeTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|in:Hostel Fee,Tuition Fee,Transport Fee,Admission Fee|unique:fee_types,name',
            'amount' => 'required|numeric|min:0',
        ]);

        FeeType::create([
            'name' => $request->name,
            'amount' => $request->amount,
        ]);

        return redirect()->back()->with('success', 'Fee Type added successfully.');
    }
    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string',
        'amount' => 'required|numeric|min:0',
    ]);

    $feeType = FeeType::findOrFail($id);
    $feeType->update([
        'name' => $request->name,
        'amount' => $request->amount,
    ]);

    return redirect()->back()->with('success', 'Fee Type updated successfully.');
}


    public function destroy($id)
    {
        FeeType::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Fee Type deleted successfully.');
    }
}

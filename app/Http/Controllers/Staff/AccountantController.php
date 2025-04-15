<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Accountant;
use App\Models\Staff;
use Illuminate\Http\Request;

class AccountantController extends Controller
{
    public function index()
    {
        $accountants = Accountant::with('staff')->paginate(10);
        return view('staff.accountants', compact('accountants'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email',
            'phone' => 'required|string|unique:staff,phone',
            'birthday' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'address' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'certification' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images/accountants', 'public');
        }

        $staff = Staff::create([
            'user_id' => auth()->id(),
            'staff_type' => 'accountant',
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'birthday' => $request->birthday,
            'gender' => $request->gender,
            'address' => $request->address,
            'image' => $imagePath,
            'salary' => 0,
            'joining_date' => now(),
            'status' => 'active'
        ]);

        Accountant::create([
            'staff_id' => $staff->id,
            'certification' => $request->certification,
            'specialization' => $request->specialization,
            'experience_years' => $request->experience_years,
        ]);

        return redirect()->route('accountants.index')->with('success', 'Accountant added successfully.');
    }

    public function update(Request $request, Accountant $accountant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email,' . $accountant->staff_id,
            'phone' => 'required|string|unique:staff,phone,' . $accountant->staff_id,
            'birthday' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'address' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'certification' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
        ]);

        $imagePath = $accountant->staff->image;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images/accountants', 'public');
        }

        $accountant->staff->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'birthday' => $request->birthday,
            'gender' => $request->gender,
            'address' => $request->address,
            'image' => $imagePath,
        ]);

        $accountant->update([
            'certification' => $request->certification,
            'specialization' => $request->specialization,
            'experience_years' => $request->experience_years,
        ]);

        return redirect()->route('accountants.index')->with('success', 'Accountant updated successfully.');
    }


    public function destroy(Accountant $accountant)
    {
        $accountant->staff->delete();
        $accountant->delete();

        return redirect()->route('accountants.index')->with('success', 'Accountant deleted successfully.');
    }
}

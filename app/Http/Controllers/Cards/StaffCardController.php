<?php

namespace App\Http\Controllers\Cards;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffCard;
use Illuminate\Http\Request;

class StaffCardController extends Controller
{
    public function index()
    {
        // Display the staff card generation form
        return view('cards.staff_card');
    }

    public function fetchByType(Request $request)
    {
        // Fetch staff based on the type (Teacher/Accountant)
        $staffType = $request->input('staff_type');

        // Eager loading 'teacher' details if staff is a teacher
        $staff = Staff::with('teacher')
            ->where('staff_type', $staffType)
            ->get();

        return response()->json($staff);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
        ]);

        // Get staff with image and relations
        $staff = Staff::with(['teacher', 'accountant'])->findOrFail($request->staff_id);

        // Create the staff card and store staff image
        $card = StaffCard::create([
            'staff_id' => $staff->id,
            'card_number' => 'ID-' . strtoupper(uniqid('IC-', true)),
            'issued_date' => now(),
            'image' => $staff->image, // Save image path from staff table
        ]);

        // Return view with data
        return view('cards.staff_card', [
            'staff' => $staff,
            'card' => $card,
            'generated' => true,
        ]);
    }


}

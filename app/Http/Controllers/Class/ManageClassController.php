<?php

// app/Http/Controllers/Class/ManageClassController.php

namespace App\Http\Controllers\Class;

use App\Models\Teacher;
use App\Models\ManageClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class ManageClassController extends Controller
{
    // Display the list of manage classes
    public function index()
    {
        // Fetch classes and teachers
        $classes = ManageClass::with('teacher')->paginate(10);
        $teachers = Teacher::all();
        return view('class.manage_classes', compact('classes', 'teachers'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'numeric_name' => 'required|integer',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $class = ManageClass::create($request->all());
        Log::info('New class added:', $class->toArray());

        return redirect()->route('classes.index')->with('success', 'Class added successfully');
    }

    // Update an existing class
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'numeric_name' => 'required|integer',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $class = ManageClass::findOrFail($id);
        $class->update($request->all());

        return redirect()->route('classes.index')->with('success', 'Class updated successfully');
    }

    // Delete a class
    public function destroy($id)
    {
        $class = ManageClass::findOrFail($id);
        $class->delete();

        return redirect()->route('classes.index')->with('success', 'Class deleted successfully');
    }
}

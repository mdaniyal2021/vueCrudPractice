<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator; // ✅ Correct namespace

class StudentController extends Controller {


    public function index() {
        $students = Student::all(); // Fetch all students from DB
        return response()->json($students);
    }

    public function store(Request $request) {
        // Validate data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'roll_number' => 'required|string|max:50|unique:students,roll_number',
            'phone' => 'required|string|max:20',
            'class' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 400);
        }

        try {
            $student = Student::create([
                'name' => $request->name,
                'roll_number' => $request->roll_number,
                'phone' => $request->phone,
                'class' => $request->class,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Student data stored successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to store student data.'
            ], 500);
        }
    }

    // Show edit form
public function edit($id)
{
    $student = Student::find($id);
    if (!$student) {
        abort(404);
    }

    return view('students.edit_students', compact('student'));
}

// Update student
public function update(Request $request, $id)
{
    $student = Student::find($id);
    if (!$student) {
        return redirect()->route('students.index')->with('error', 'Student not found');
    }

    // Validate data
    $request->validate([
        'name' => 'required|string|max:255',
        'roll_number' => 'required|string|max:50|unique:students,roll_number,' . $id,
        'phone' => 'required|string|max:20',
        'class' => 'required|string|max:50',
    ]);

    $student->update($request->only('name','roll_number','phone','class'));

    return redirect()->route('students.index')->with('success', 'Student updated successfully!');
}


    // Optional: delete function
    public function destroy($id) {
        $student = Student::find($id);
        if ($student) {
            $student->delete();
            return response()->json([
                'success' => true,
                'message' => 'Student deleted successfully'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ], 404);
        }
    }
}
?>
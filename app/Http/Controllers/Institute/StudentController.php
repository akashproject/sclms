<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $instituteId = $request->instituteId() ?? $request->user()->institute_id;
        $students = Student::with('user')
            ->where('institute_id', $instituteId)
            ->paginate(10);

        return view('institute.students.index', compact('students'));
    }

    public function add()
    {
        return view('institute.students.add');
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'mobile' => 'required|string|unique:users,mobile',
            'student_code' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $institute_id = $request->instituteId() ?? $request->user()->institute_id;

        DB::transaction(function () use ($request, $institute_id) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'institute_id' => $institute_id,
            ]);

            Student::create([
                'institute_id' => $institute_id,
                'user_id' => $user->id,
                'student_code' => $request->student_code,
                'phone' => $request->mobile,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('institute-students', ['institute' => $request->institute()?->subdomain ?? 'default'])
            ->with('success', 'Student created successfully.');
    }

    public function edit(Request $request, Student $student)
    {
        $instituteId = $request->instituteId() ?? $request->user()->institute_id;
        if ($student->institute_id !== $instituteId && ! ($request->user()?->isSuperAdminOrAdmin() ?? false)) {
            abort(403);
        }

        $student->load('user');

        return Inertia::render('institute/students/edit', [
            'student' => $student,
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $instituteId = $request->instituteId() ?? $request->user()->institute_id;
        if ($student->institute_id !== $instituteId && ! ($request->user()?->isSuperAdminOrAdmin() ?? false)) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'mobile' => 'required|string|unique:users,mobile,'.$student->user_id,
            'student_code' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        DB::transaction(function () use ($request, $student) {
            $student->user->update([
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
            ]);

            $student->update([
                'student_code' => $request->student_code,
                'phone' => $request->mobile,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('institute-students', ['institute' => $request->institute()?->subdomain ?? 'default'])
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Request $request, Student $student)
    {
        $instituteId = $request->instituteId() ?? $request->user()->institute_id;
        if ($student->institute_id !== $instituteId && ! ($request->user()?->isSuperAdminOrAdmin() ?? false)) {
            abort(403);
        }

        $student->delete();

        return redirect()->route('institute-students', ['institute' => $request->institute()?->subdomain ?? 'default'])
            ->with('success', 'Student deleted successfully.');
    }
}

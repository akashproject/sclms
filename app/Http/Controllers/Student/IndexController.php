<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Institute;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IndexController extends Controller
{
    /**
     * Display the student portal dashboard for the student's institute.
     */
    public function index(Request $request, ?Institute $institute = null): View
    {
        $resolvedInstitute = $institute
            ?? $request->attributes->get('institute')
            ?? $request->user()?->institute;

        $student = null;
        if ($request->user() !== null && $resolvedInstitute instanceof Institute) {
            $student = Student::where('user_id', $request->user()->id)
                ->where('institute_id', $resolvedInstitute->id)
                ->first();
        }

        return view('student.index', [
            'institute' => $resolvedInstitute,
            'student' => $student,
        ]);
    }
}

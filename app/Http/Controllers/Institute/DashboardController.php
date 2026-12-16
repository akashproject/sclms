<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Models\Institute;
use App\Models\Student;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request, ?Institute $institute = null)
    {
        $instituteId = $institute?->id ?? $request->instituteId() ?? $request->user()?->institute_id;

        $students = Student::with('user')
            ->when($instituteId, function ($query, $instituteId) {
                return $query->where('institute_id', $instituteId);
            })
            ->when($request->search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('student_code', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('mobile', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        if ($request->header('X-Inertia')) {
            return Inertia::render('institute/dashboard', [
                'students' => $students,
                'filters' => $request->only(['search', 'status']),
            ]);
        }

        return view('institute.dashboard', compact('students'));
    }
}

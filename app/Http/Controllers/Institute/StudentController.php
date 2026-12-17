<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Institute\Concerns\ResolvesInstituteContext;
use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class StudentController extends Controller
{
    use ResolvesInstituteContext;

    /**
     * Display a listing of students for the current institute.
     */
    public function index(Request $request): View
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Student::with('user')->where('institute_id', $instituteId);

        if (! empty($search) && is_string($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('mobile', 'like', "%{$search}%");
                    });
            });
        }

        if (! empty($status) && in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        $students = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total' => Student::where('institute_id', $instituteId)->count(),
            'active' => Student::where('institute_id', $instituteId)->where('status', 'active')->count(),
            'inactive' => Student::where('institute_id', $instituteId)->where('status', 'inactive')->count(),
            'trashed' => Student::onlyTrashed()->where('institute_id', $instituteId)->count(),
        ];

        return view('institute.students.index', compact('students', 'stats', 'subdomainParam'));
    }

    /**
     * Show form to register a new student under the institute.
     */
    public function add(Request $request): View
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);
        $courses = Course::where('institute_id', $instituteId)->orderBy('title')->get();

        return view('institute.students.add', compact('courses', 'subdomainParam'));
    }

    /**
     * Create a new student record, linked User login account, and assign the Student role.
     */
    public function create(Request $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        $validated = $request->validate([
            'first_name' => ['required_without:name', 'nullable', 'string', 'max:50'],
            'last_name' => ['nullable', 'string', 'max:50'],
            'name' => ['required_without:first_name', 'nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'mobile' => ['required', 'string', 'max:20', Rule::unique('users', 'mobile')],
            'code' => ['nullable', 'string', 'max:20', Rule::unique('students', 'code')],
            'student_code' => ['nullable', 'string', 'max:20', Rule::unique('students', 'code')],
            'roll_number' => ['nullable', 'string', 'max:20', Rule::unique('students', 'code')],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'dob' => ['nullable', 'date'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:50'],
            'state' => ['nullable', 'string', 'max:50'],
            'pincode' => ['nullable', 'string', 'max:10'],
            'status' => ['required', Rule::in(['active', 'inactive', '1', '0', 1, 0])],
        ]);

        $normalized = $this->normalizeStudentAttributes($validated);
        $photoPath = $this->uploadStudentPhoto($request);

        DB::transaction(function () use ($validated, $instituteId, $normalized, $photoPath): void {
            $userData = [
                'name' => $normalized['full_name'],
                'email' => (string) $validated['email'],
                'mobile' => (string) $validated['mobile'],
                'institute_id' => $instituteId,
                'status' => $normalized['is_active'] ? '1' : '0',
            ];

            if ($photoPath !== null) {
                $userData['featured_image'] = $photoPath;
            }

            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make((string) $validated['password']);
            }

            $user = User::create($userData);
            $this->assignStudentRole($user, $instituteId);

            Student::create([
                'institute_id' => $instituteId,
                'user_id' => $user->id,
                'code' => $normalized['code'],
                'first_name' => $normalized['first_name'],
                'last_name' => $normalized['last_name'],
                'avator' => $photoPath,
                'phone' => (string) $validated['mobile'],
                'email' => (string) $validated['email'],
                'dob' => $validated['dob'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'address' => $validated['address'] ?? null,
                'city' => $validated['city'] ?? null,
                'state' => $validated['state'] ?? null,
                'pincode' => $validated['pincode'] ?? null,
                'status' => $normalized['status'],
            ]);
        });

        return redirect()->route('institute-students', ['institute' => $subdomainParam])
            ->with('success', 'Student created successfully.');
    }

    /**
     * Show edit form for a student record scoped to the current institute.
     */
    public function show(Request $request, mixed $institute = null, ?string $uuid = null): View
    {
        $instituteId = $this->requireInstituteId($request);
        $targetUuid = $uuid ?: (string) $request->route('uuid');
        $student = $this->findInstituteStudent($targetUuid, $instituteId);
        $student->load('user');

        $subdomainParam = $this->resolveSubdomain($request);
        $courses = Course::where('institute_id', $instituteId)->orderBy('title')->get();

        return view('institute.students.show', compact('student', 'courses', 'subdomainParam'));
    }

    /**
     * Update student profile and linked user account.
     */
    public function update(Request $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        $request->validate([
            'uuid' => ['required', 'string', 'exists:students,uuid'],
        ]);

        $student = $this->findInstituteStudent((string) $request->input('uuid'), $instituteId);
        $student->load('user');

        $validated = $request->validate([
            'uuid' => ['required', 'string', 'exists:students,uuid'],
            'first_name' => ['required_without:name', 'nullable', 'string', 'max:50'],
            'last_name' => ['nullable', 'string', 'max:50'],
            'name' => ['required_without:first_name', 'nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student->user_id)],
            'mobile' => ['required', 'string', 'max:20', Rule::unique('users', 'mobile')->ignore($student->user_id)],
            'code' => ['nullable', 'string', 'max:20', Rule::unique('students', 'code')->ignore($student->id)],
            'student_code' => ['nullable', 'string', 'max:20', Rule::unique('students', 'code')->ignore($student->id)],
            'roll_number' => ['nullable', 'string', 'max:20', Rule::unique('students', 'code')->ignore($student->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'dob' => ['nullable', 'date'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:50'],
            'state' => ['nullable', 'string', 'max:50'],
            'pincode' => ['nullable', 'string', 'max:10'],
            'status' => ['required', Rule::in(['active', 'inactive', '1', '0', 1, 0])],
        ]);

        $normalized = $this->normalizeStudentAttributes($validated, $student);
        $photoPath = $this->uploadStudentPhoto($request, $student->avator);

        DB::transaction(function () use ($validated, $student, $normalized, $photoPath, $instituteId): void {
            $linkedUser = $student->user;
            if ($linkedUser !== null) {
                $userData = [
                    'name' => $normalized['full_name'],
                    'mobile' => (string) $validated['mobile'],
                    'status' => $normalized['is_active'] ? '1' : '0',
                ];

                if (! empty($validated['email'])) {
                    $userData['email'] = (string) $validated['email'];
                }

                if ($photoPath !== null) {
                    $userData['featured_image'] = $photoPath;
                }

                if (! empty($validated['password'])) {
                    $userData['password'] = Hash::make((string) $validated['password']);
                }

                $linkedUser->update($userData);
                $this->assignStudentRole($linkedUser, $instituteId);
            }

            $studentData = [
                'code' => $normalized['code'],
                'first_name' => $normalized['first_name'],
                'last_name' => $normalized['last_name'],
                'phone' => (string) $validated['mobile'],
                'email' => $validated['email'] ?? $student->email,
                'dob' => $validated['dob'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'address' => $validated['address'] ?? null,
                'city' => $validated['city'] ?? null,
                'state' => $validated['state'] ?? null,
                'pincode' => $validated['pincode'] ?? null,
                'status' => $normalized['status'],
            ];

            if ($photoPath !== null) {
                $studentData['avator'] = $photoPath;
            }

            $student->update($studentData);
        });

        return redirect()->route('institute-students', ['institute' => $subdomainParam])
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Soft delete a student record and deactivate linked user login.
     */
    public function delete(Request $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        $request->validate([
            'uuid' => ['required', 'string', 'exists:students,uuid'],
        ]);

        $student = $this->findInstituteStudent((string) $request->input('uuid'), $instituteId);
        $student->load('user');

        DB::transaction(function () use ($student): void {
            if ($student->user !== null) {
                $student->user->update(['status' => '0']);
            }

            $student->delete();
        });

        return redirect()->route('institute-students', ['institute' => $subdomainParam])
            ->with('success', 'Student deleted successfully.');
    }

    /**
     * Display a listing of soft-deleted students for the institute.
     */
    public function trash(Request $request): View
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        $trashedStudents = Student::onlyTrashed()
            ->where('institute_id', $instituteId)
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('institute.students.trash', compact('trashedStudents', 'subdomainParam'));
    }

    /**
     * Restore a soft-deleted student record.
     */
    public function restore(Request $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        $request->validate([
            'uuid' => ['required', 'string', 'exists:students,uuid'],
        ]);

        $student = $this->findInstituteStudent((string) $request->input('uuid'), $instituteId, true);
        $student->load('user');

        DB::transaction(function () use ($student): void {
            $student->restore();

            if ($student->status === 'active' && $student->user !== null) {
                $student->user->update(['status' => '1']);
            }
        });

        return redirect()->route('institute-trash-students', ['institute' => $subdomainParam])
            ->with('success', 'Student restored successfully.');
    }

    /**
     * Restore all soft-deleted students for the institute.
     */
    public function restoreAll(Request $request): RedirectResponse
    {
        $instituteId = $this->requireInstituteId($request);
        $subdomainParam = $this->resolveSubdomain($request);

        DB::transaction(function () use ($instituteId): void {
            $trashed = Student::onlyTrashed()
                ->where('institute_id', $instituteId)
                ->with('user')
                ->get();

            foreach ($trashed as $student) {
                $student->restore();

                if ($student->status === 'active' && $student->user !== null) {
                    $student->user->update(['status' => '1']);
                }
            }
        });

        return redirect()->route('institute-trash-students', ['institute' => $subdomainParam])
            ->with('success', 'All students restored successfully.');
    }

    /**
     * Locate a student scoped strictly to the given institute.
     */
    private function findInstituteStudent(string $uuid, int $instituteId, bool $onlyTrashed = false): Student
    {
        $query = $onlyTrashed ? Student::onlyTrashed() : Student::query();

        return $query->where('uuid', $uuid)
            ->where('institute_id', $instituteId)
            ->firstOrFail();
    }

    /**
     * Normalize student name fields, registration code, and active/inactive status.
     *
     * @param  array<string, mixed>  $validated
     * @return array{full_name: string, first_name: string, last_name: string|null, code: string, is_active: bool, status: string}
     */
    private function normalizeStudentAttributes(array $validated, ?Student $existing = null): array
    {
        $composedFromParts = trim(((string) ($validated['first_name'] ?? '')).' '.((string) ($validated['last_name'] ?? '')));
        $fullName = trim((string) (! empty($validated['name']) ? $validated['name'] : $composedFromParts));
        $firstName = trim((string) ($validated['first_name'] ?? Str::before($fullName, ' ')));
        $lastName = array_key_exists('last_name', $validated) && $validated['last_name'] !== null
            ? trim((string) $validated['last_name'])
            : (Str::contains($fullName, ' ') ? trim(Str::after($fullName, ' ')) : null);

        $rawCode = trim((string) ($validated['code'] ?? $validated['student_code'] ?? $validated['roll_number'] ?? ''));
        $studentCode = $rawCode !== ''
            ? $rawCode
            : ($existing !== null ? $existing->code : 'STU-'.strtoupper(Str::random(6)));

        $isActive = in_array((string) $validated['status'], ['active', '1'], true);

        return [
            'full_name' => $fullName,
            'first_name' => $firstName,
            'last_name' => $lastName !== '' ? $lastName : null,
            'code' => $studentCode,
            'is_active' => $isActive,
            'status' => $isActive ? 'active' : 'inactive',
        ];
    }

    /**
     * Upload a student avatar image on the public disk and delete the previous stored copy if replaced.
     */
    private function uploadStudentPhoto(Request $request, ?string $existingPath = null): ?string
    {
        if (! $request->hasFile('profile_image')) {
            return null;
        }

        $file = $request->file('profile_image');
        if (! $file instanceof UploadedFile) {
            return null;
        }

        if (! empty($existingPath) && str_starts_with($existingPath, '/storage/students/')) {
            Storage::disk('public')->delete(substr($existingPath, 9));
        }

        return '/storage/'.$file->store('students', 'public');
    }

    /**
     * Assign the Student role within the institute team context without duplicating case-variant roles.
     */
    private function assignStudentRole(User $user, int $instituteId): void
    {
        $previousTeamId = function_exists('getPermissionsTeamId') ? getPermissionsTeamId() : null;

        if (function_exists('setPermissionsTeamId')) {
            setPermissionsTeamId(null);
        }

        $studentRole = Role::query()
            ->whereNull('institute_id')
            ->where('guard_name', 'web')
            ->whereRaw('LOWER(name) = ?', ['student'])
            ->first();

        if ($studentRole === null) {
            $studentRole = Role::create([
                'name' => 'Student',
                'guard_name' => 'web',
                'institute_id' => null,
            ]);
        }

        if (function_exists('setPermissionsTeamId')) {
            setPermissionsTeamId($instituteId);
        }

        if (! $user->isStudent()) {
            $user->assignRole($studentRole);
        }

        if (function_exists('setPermissionsTeamId')) {
            setPermissionsTeamId($previousTeamId);
        }
    }
}

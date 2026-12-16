<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Institute;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class InstituteController extends Controller
{
    /**
     * Display a listing of institutes.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Institute::query();

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('subdomain', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $institutes = $query->latest()->paginate(10)->withQueryString();

        $filters = [
            'search' => $search,
            'status' => $status,
        ];

        $stats = [
            'total' => Institute::count(),
            'active' => Institute::where('is_active', true)->count(),
            'inactive' => Institute::where('is_active', false)->count(),
            'trashed' => Institute::onlyTrashed()->count(),
        ];

        return view('administrator.institutes.index', compact('institutes', 'filters', 'stats'));
    }

    /**
     * Display a form to create a new institute.
     */
    public function add(): View
    {
        return view('administrator.institutes.add');
    }

    /**
     * Display institute edit form.
     */
    public function show(string $uuid): View
    {
        $institute = Institute::where('uuid', $uuid)->firstOrFail();
        $admin = User::where('institute_id', $institute->id)->first();

        return view('administrator.institutes.show', compact('institute', 'admin'));
    }

    /**
     * Store a newly created institute in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'subdomain' => 'nullable|string|max:255|alpha_dash|unique:institutes,subdomain',
                'email' => 'nullable|email|max:255',
                'phone' => 'nullable|string|max:20',
                'logo' => 'nullable|string|max:255',
                'is_active' => 'nullable|boolean',
                'admin_name' => 'required|string|max:255',
                'admin_mobile' => 'required|string|max:20|unique:users,mobile',
                'admin_password' => 'required|string|min:8',
            ]);

            DB::transaction(function () use ($validated) {
                $institute = Institute::create([
                    'name' => $validated['name'],
                    'subdomain' => $validated['subdomain'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'logo' => $validated['logo'] ?? null,
                    'is_active' => isset($validated['is_active']) ? (bool) $validated['is_active'] : true,
                ]);

                $user = User::create([
                    'name' => $validated['admin_name'],
                    'mobile' => $validated['admin_mobile'],
                    'email' => $validated['email'] ?? null,
                    'password' => Hash::make($validated['admin_password']),
                    'institute_id' => $institute->id,
                ]);

                if (function_exists('setPermissionsTeamId')) {
                    setPermissionsTeamId($institute->id);
                }
                if (method_exists($user, 'assignRole')) {
                    try {
                        $user->assignRole('institute-admin');
                    } catch (\Throwable $e) {
                        // Ignore if role is not seeded yet
                    }
                }
            });

            return redirect()->route('admin-institutes')->with('message', 'Institute created successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified institute in storage.
     */
    public function update(Request $request): RedirectResponse
    {
        $institute = Institute::where('uuid', $request->uuid)->firstOrFail();
        $admin = User::where('uuid', $request->admin_uuid)->first();

        $validated = $request->validate([
            'uuid' => 'required|uuid|exists:institutes,uuid',
            'name' => 'required|string|max:255',
            'subdomain' => 'nullable|string|max:255|alpha_dash|unique:institutes,subdomain,'.$institute->id,
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'logo' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'admin_name' => 'required|string|max:255',
            'admin_mobile' => 'required|string|max:20|unique:users,mobile,'.($admin ? $admin->id : 'NULL'),
            'admin_password' => 'nullable|string|min:8',
        ]);

        DB::transaction(function () use ($institute, $admin, $validated) {
            $institute->update([
                'name' => $validated['name'],
                'subdomain' => $validated['subdomain'] ?? null,
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'logo' => $validated['logo'] ?? null,
                'is_active' => isset($validated['is_active']) ? (bool) $validated['is_active'] : false,
            ]);

            $userData = [
                'name' => $validated['admin_name'],
                'mobile' => $validated['admin_mobile'],
                'email' => $validated['email'] ?? null,
            ];
            if (! empty($validated['admin_password'])) {
                $userData['password'] = Hash::make($validated['admin_password']);
            }

            if ($admin) {
                $admin->update($userData);
            } else {
                User::create(array_merge($userData, [
                    'password' => Hash::make($validated['admin_password'] ?? 'password123'),
                    'institute_id' => $institute->id,
                ]));
            }
        });

        return redirect()->back()->with('message', 'Institute updated successfully.');
    }

    /**
     * Remove the specified institute from storage.
     */
    public function delete(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'uuid' => 'required|uuid|exists:institutes,uuid',
            ]);
            $institute = Institute::where('uuid', $request->uuid)->firstOrFail();
            $institute->delete();

            return redirect()->back()->with('message', 'Institute deleted successfully!');
        } catch (QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display a listing of trashed institutes.
     */
    public function trash()
    {
        try {
            $institutes = Institute::onlyTrashed()->latest()->get();

            return view('administrator.institutes.trash', compact('institutes'));
        } catch (QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Restore a trashed institute.
     */
    public function restore(Request $request): RedirectResponse
    {
        $request->validate([
            'uuid' => 'required|exists:institutes,uuid',
        ]);
        $institute = Institute::withTrashed()->where('uuid', $request->input('uuid'))->firstOrFail();
        $institute->restore();

        return redirect()->back()->with('message', 'Institute restored successfully!');
    }

    /**
     * Restore all trashed institutes.
     */
    public function restoreAll(): RedirectResponse
    {
        try {
            Institute::onlyTrashed()->restore();


            return redirect()->back()->with('message', 'All institutes restored successfully!');
        } catch (QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}

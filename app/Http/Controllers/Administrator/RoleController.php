<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleController extends Controller
{
    public function index()
    {
        $AllRoles = Role::all();
        $permissions = Permission::all();
        $users = User::all();
        return view("administrator.roles.index", compact("AllRoles", "permissions", "users"));
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
            ]);
            $roleData['name'] = $request->input("name");
            if (!$role = Role::create($roleData)) {
                return redirect()->back()->withErrors(['error' => "Failed to create role"]);
            }
            $permissions = Permission::whereIn('id', $data['permission'])->get();
            $role->givePermissionTo($permissions);
            return redirect()->back()->with('message', 'Role Created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        $role = Role::create(['name' => $request->name]);
        $role->syncPermissions($request->permissions);
        return redirect()->route("administrator.roles.index")->with("success", "Role created successfully");
    }

    public function edit($id)
    {
        $role = Role::find($id);
        return view("administrator.roles.edit", compact("role"));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required',
            ]);
            $role = Role::find($id);
            $role->name = $request->name;
            $role->save();
            
            $permissions = Permission::whereIn('id', $request->input('permission', []))->get();
            $role->syncPermissions($permissions);
            
            return redirect()->back()->with("message", "Role updated successfully!");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $role = Role::find($id);
        $role->delete();
        return redirect()->route("administrator.roles.index")->with("success", "Role deleted successfully");
    }
    protected function createUser(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required',
                'email' => 'required',
                'mobile' => 'required',
                'password' => 'required',
            ]);

            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'mobile' => $request->input('mobile'),
                'password' => Hash::make($request->input('password')),
            ]);

            $user->assignRole($request->input('assign-role'));
            return redirect()->back()->with('message', 'User Created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function assignRole(Request $request)
    {
        try {
            $user = User::find($request->user_id);
            $user->syncRoles($request->role);
            return response()->json([
                'status' => 'success',
                'message' => 'Role assigned successfully!'
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    use ApiResponses;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $roles = Role::with('permissions')->get();
        return $this->success($roles, "Roles fetched successfully", 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validate = Validator::make($request->all(), [
            'name' => 'required|string|unique:roles,name',
            'description' => 'nullable|string',
        ]);
        if ($validate->fails()) {
            return $this->error($validate->errors(), "Validation Failed", 422);
        }
        $role = Role::create([
            'name' => request()->name,
            'description' => request()->description,
        ]);
        return $this->success($role, "Role Created Successfully", 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $role = Role::with('permissions')->find($id);
        if (!$role) {
            return $this->error([], "Role Not Found", 404);
        }
        return $this->success($role, "Role Retrieved Successfully", 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $role = Role::find($id);
        if (!$role) {
            return $this->error([], "Role Not Found", 404);
        }
        $validate = Validator::make($request->all(), [
            'name' => 'nullable|required|string|unique:roles,name,' . $id,
            'description' => 'nullable|string',
        ]);
        if ($validate->fails()) {
            return $this->error($validate->errors(), "Validation Failed", 422);
        }
        $requestData = [$request->name, $request->description];
        $role->save($requestData);
        return $this->success($role, "Role Updated Successfully", 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $role = Role::find($id);
        if (!$role) {
            return $this->error([], "Role Not Found", 404);
        }
        $role->delete();
        return $this->success([], "Role Deleted Successfully", 200);
    }

    public function assignPermissions(Request $request, string $id)
    {
        $validate = Validator::make($request->all(), [
            'permissions' => 'required|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);
        if ($validate->fails()) {
            return $this->error($validate->errors(), "Validation Failed", 422);
        }
        $role = Role::find($id);
        if (!$role) {
            return $this->error([], "Role Not Found", 404);
        }
        // attach permissions
        $role->permissions()->sync($request->permissions);
        return $this->success($role->load('permissions'), "Permissions Assigned to Role Successfully", 200);
    }
    public function assignRoleToUser(Request $request, string $id)
    {
        $validate = Validator::make($request->all(), [
            'roles' => 'required|array',
            'roles.*' => 'integer|exists:roles,id',
        ]);
        if ($validate->fails()) {
            return $this->error($validate->errors(), "Validation Failed", 422);
        }
        $user = User::find($id);
        if (!$user) {
            return $this->error([], "User Not Found", 404);
        }
        // attach roles
        $user->roles()->sync($request->roles);
        return $this->success($user->load('roles'), "Roles Assigned to User Successfully", 200);
    }
}

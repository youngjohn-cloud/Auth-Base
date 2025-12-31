<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PermissionController extends Controller
{
    use \App\Traits\ApiResponses;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $permissions = Permission::with('roles')->get();
        return $this->success($permissions, "Permissions fetched successfully", 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validate = Validator::make($request->all(), [
            'name' => 'required|string|unique:permissions,name',
            'description' => 'nullable|string',
        ]);
        if ($validate->fails()) {
            return $this->error($validate->errors(), "Validation Failed", 422);
        }
        $permission = Permission::create([
            'name' => request()->name,
            'description' => request()->description,
        ]);
        return $this->success($permission, "Permission Created Successfully", 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $permission = Permission::with('roles')->find($id);
        if (!$permission) {
            return $this->error([], "Permission Not Found", 404);
        }
        return $this->success($permission, "Permission Retrieved Successfully", 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validate = Validator::make($request->all(), [
            'name' => 'required|string|unique:permissions,name,' . $id,
            'description' => 'nullable|string',
        ]);
        if ($validate->fails()) {
            return $this->error($validate->errors(), "Validation Failed", 422);
        }
        $permission = Permission::find($id);
        if (!$permission) {
            return $this->error([], "Permission Not Found", 404);
        }
        $requestData = $request->only(['name', 'description']);
        $permission->update($requestData);
        return $this->success($permission, "Permission Updated Successfully", 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $permission = Permission::find($id);
        if (!$permission) {
            return $this->error([], "Permission Not Found", 404);
        }
        $permission->delete();
        return $this->success([], "Permission Deleted Successfully", 200);
    }
}

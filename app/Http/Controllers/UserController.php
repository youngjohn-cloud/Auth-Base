<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    use ApiResponses;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // get all users
        $users = User::all();
        return $this->success($users, "Users Retrieved Successfully", 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate request data 
        $validate =  Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);
        if ($validate->fails()) {
            return $this->error($validate->errors(), "Registration Failed", 422);
        }
        // create user
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password; // password will be hashed automatically
        $user->save();
        return $this->success($user, "User Registered Successfully", 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Find user by id
        $user = User::with('roles.permissions')->find($id);
        if (!$user) {
            return $this->error([], "User Not Found", 404);
        }
        return $this->success($user, "User Retrieved Successfully", 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error([], "User Not Found", 404);
        }
        // validate request data
        $validate =  Validator::make($request->all(), [
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users',
            'password' => 'nullable|string|min:8',
        ]);
        if ($validate->fails()) {
            return $this->error($validate->errors(), "Invalid data", 422);
        }
        // update user
        $data = [$request->name, $request->email, $request->password];
        $user->update($data);
        return $this->success($user, "User Updated Successfully", 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error([], "User Not Found", 404);
        }
        $user->delete();
        return $this->success([], "User Deleted Successfully", 200);
    }
}

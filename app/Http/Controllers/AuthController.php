<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponses;
    // User Authentication with laravel passport
    public function login(Request $request)
    {

        try {
            $validate = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|string|min:8',
            ]);
            if ($validate->fails()) {
                return $this->error($validate->errors(), "Invalid data", 422);
            }
            $user  = User::where('email', $request->email)->first();
            if (!$user || !Hash::check($request->password, $user->password)) {
                return $this->error([], "Invalid Credentials", 401);
            }
            $token = $user->createToken('authToken')->accessToken;
            return $this->success(['token' => $token, 'user' => $user], "Login Successful", 200);
        } catch (\Exception $e) {
            //throw $th;
            return $this->error(['error' => $e->getMessage()], "Server Error", 500);
        }
    }
    public function logout(Request $request)
    {
        $request->user()->token()->revoke();
        return $this->success([], "You have been successfully logged out!", 200);
    }
}

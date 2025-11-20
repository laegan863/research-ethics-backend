<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if(!Auth::attempt($credentials)){
            return response()->json([
                'success' => false,
                'message' => 'Incorrect email or password'
            ], 401);
        }

        $user = Auth::user();

        if(!$user->is_active){
            return response()->json([
                'success' => false,
                'message' => 'User account is not active'
            ], 403);
        } else {
            return response()->json([
                'data' => $user,
                'success' => true,
                'message' => 'User authenticated successfully'
            ], 200);
        }
    }

    public function store(UserRequest $request)
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'email_verified_at' => now(),
            ]);

            return response()->json([
                'data' => $user,
                'success' => true,
                'message' => 'User created successfully'
            ], 201);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'User creation failed: ' . $th->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        return response()->json(['message' => "User {$id} details accessed successfully"]);
    }

    public function update(Request $request, $id)
    {
        return response()->json(['message' => "User {$id} updated successfully"]);
    }

    public function destroy($id)
    {
        return response()->json(['message' => "User {$id} deleted successfully"]);
    }
}

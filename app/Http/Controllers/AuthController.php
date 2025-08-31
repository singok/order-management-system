<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Validator};

class AuthController extends Controller
{
    // Register
    public function register(UserRequest $request)
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password)
            ]);
            return response()->json(['success' => true, 'message' => 'Successfully, user registered !!!'], 201);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong !!!'], 500);
        }
    }

    // Log in
    public function login(Request $request)
    {
        try {
            $validation = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|string|min:6'
            ]);
            if ($validation->fails()) return response()->json(['success' => false, 'message' =>$validation->errors()->first()], 422);

            if (!Auth::attempt($request->only(['email', 'password']))) return response()->json(['success' => false, 'message' => 'Invalid credentials.'], 401);

            $user = Auth::user();
            $token = $user->createToken('API Token')->accessToken;

            return response()->json([
                'success' => true,
                'user' => $user,
                'token' => $token
            ], 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong !!!'], 500);
        }
    }

    // Log out
    public function logout(Request $request)
    {
        try {
            $request->user()->token()->revoke();
            return response()->json([
                'success' => true,
                'message' => 'Successfully User logged out !!!',
            ], 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong !!!'], 500);
        }
    }

    // List all users
    public function listUsers()
    {
        try {
            $dataArray = User::orderBy('created_at', 'DESC')->get();
            return response()->json(['success' => true, 'message' => 'Successfully Users listed.', 'data' => $dataArray], 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong !!!'], 500);
        }
    }
}

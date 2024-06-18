<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class UserController extends Controller
{
    public function register(Request $request)
    {
        try
        {
            $validateUser = Validator::make($request->all(),
            [
                'email' => 'required|string|email|unique:users',
                'name' => 'required|string',
                'phone' => 'required|unique:users,phone',
                'password' => 'min:6|required_with:password_confirmation|same:password_confirmation',
                'password_confirmation' => 'min:6',
                'type' => 'required',
            ]);

            if($validateUser->fails())
            {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation error',
                    'errors' => $validateUser->errors()
                ],401);
            }
            $user = User::create([
                'email' => $request->email,
                'name' => $request->name,
                'phone' => $request->phone,
                'password' => bcrypt($request->password),
                'type' => $request->type,
            ]);


            return response()->json([
                'status' => true,
                'message' => 'User created successfully',
                'token' => $user->createToken('auth_token')->plainTextToken,
                'token_type' => 'Bearer',
            ],200);
        }
        catch(\Throwable $th)
        {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ],500);
        }
    }

    public function login(Request $request)
    {
        try
        {
            $validateUser = Validator::make($request->all(),
            [
                'email' => 'required|string|email',
                'password' => 'required|string',
            ]);

            if($validateUser->fails())
            {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation error',
                    'errors' => $validateUser->errors()
                ],401);
            }

            if (!Auth::attempt($request->only('email', 'password')))
            {
                return response()->json([
                    'status' => false,
                    'message' => 'Email & Password does not match withour record',
                ],401);
            }

            $user = User::where('email', $request->email)->firstOrFail();

            return response()->json([
                'status' => true,
                'message' => 'User Logged In successfully',
                'token' => $user->createToken('auth_token')->plainTextToken,
                'token_type' => 'Bearer',
            ],200);
        }

        catch(\Throwable $th){
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ],500);
        }
    }

    public function logout(Request $request)
    {
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'status' => true,
                'message' => 'Logged out successfully'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'You are not logged in.'
            ]);
        }
    }

}
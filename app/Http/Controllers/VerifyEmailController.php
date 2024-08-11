<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Http\Response;

class VerifyEmailController extends Controller
{
    // VerifyEmailController (example)
    public function verifyEmail(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = User::where('verification_code', $request->code)->first();

        if ($user) {
            $user->verified = true;
            $user->save();

            // Generate and return a Sanctum token for the verified user
            return $this->successResponse([
                'token' => $user->createToken('auth_token')->plainTextToken,
                'token_type' => 'Bearer'],'Email verified successfully.');
        }
        return $this->failedResponse('Invalid verification code.');
    }
}
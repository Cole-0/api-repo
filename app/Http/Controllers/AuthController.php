<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
   public function login(Request $request) {
    $user = \App\Models\User::where('email', $request->email)->first();

    if ($user && \Hash::check($request->password, $user->password)) {
        return response()->json([
            'status' => 'success',
            'message' => 'Logged in successfully',
            'user' => $user
        ], 200);
    }
    return response()->json(['message' => 'Invalid credentials'], 401);
}
}

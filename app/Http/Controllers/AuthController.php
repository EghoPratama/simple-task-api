<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if (
            $request->email === 'admin@test.com' &&
            $request->password === 'password'
        ) {
            return response()->json([
                'token' => config('app.api_token')
            ], 200);
        }

        return response()->json([
            'message' => config('response.message.invalid_credentials')
        ], config('response.status.unauthorized'));
    }

}

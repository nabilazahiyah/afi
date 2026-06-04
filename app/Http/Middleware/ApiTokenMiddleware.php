<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserModel;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next)
{
    $token = $request->bearerToken();

    if (!$token) {
        return response()->json([
            'status' => 'error',
            'message' => 'Token tidak dikirim'
        ], 401);
    }

    $user = UserModel::where('api_token', hash('sha256', $token))->first();

    if (!$user) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Token tidak valid',
        ], 401);
    }

    $request->merge([
        'auth_user' => $user
    ]);

    return $next($request);
}
}
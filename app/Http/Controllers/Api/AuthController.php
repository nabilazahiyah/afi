<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string',
            'username'     => 'required|string',
            'email'        => 'required|email',
            'password'     => 'required|min:6',
        ]);

        if (UserModel::where('email', $request->email)->first()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Email sudah terdaftar',
            ], 400);
        }

        if (UserModel::where('username', $request->username)->first()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Username sudah dipakai',
            ], 400);
        }

        $last       = UserModel::orderBy('_id', 'desc')->first();
        $lastNumber = $last ? (int) substr($last->_id, 3) : 0;
        $newId      = 'USR' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);

        $plainToken = Str::random(60);

        $user = UserModel::create([
            '_id'          => $newId,
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'api_token'    => hash('sha256', $plainToken),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Registrasi berhasil',
            'data'    => [
                'user'  => [
                    '_id'          => $user->_id,
                    'nama_lengkap' => $user->nama_lengkap,
                    'username'     => $user->username,
                    'email'        => $user->email,
                ],
                'token' => $plainToken,
            ]
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = UserModel::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Email atau password salah',
            ], 401);
        }

        // Generate token baru
        $plainToken      = Str::random(60);
        $user->api_token = hash('sha256', $plainToken);
        $user->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Login berhasil',
            'data'    => [
                'user'  => [
                    '_id'          => $user->_id,
                    'nama_lengkap' => $user->nama_lengkap,
                    'username'     => $user->username,
                    'email'        => $user->email,
                    'foto'         => $user->foto ?? null,
                ],
                'token' => $plainToken,
            ]
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->auth_user;
        $user->api_token = null;
        $user->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Logout berhasil',
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->auth_user;

        return response()->json([
            'status' => 'success',
            'data'   => [
                '_id'          => $user->_id,
                'nama_lengkap' => $user->nama_lengkap,
                'username'     => $user->username,
                'email'        => $user->email,
                'foto'         => $user->foto ?? null,
            ]
        ]);
    }
}
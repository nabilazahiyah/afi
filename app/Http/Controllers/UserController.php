<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 🔹 GET all users
    public function index()
    {
        return response()->json([
            'message' => 'List users berhasil diambil',
            'data' => UserModel::all()
        ]);
    }

    // 🔹 POST create user
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required'
        ]);

        $user = UserModel::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'message' => 'User berhasil dibuat',
            'data' => $user
        ]);
    }

    // 🔹 GET 1 user
    public function show($id)
    {
        return response()->json([
            'data' => UserModel::findOrFail($id)
        ]);
    }

    // 🔹 UPDATE user
    public function update(Request $request, $id)
    {
        $user = UserModel::findOrFail($id);

        $user->update([
            'name' => $request->name ?? $user->name,
            'email' => $request->email ?? $user->email,
        ]);

        return response()->json([
            'message' => 'User berhasil diupdate',
            'data' => $user
        ]);
    }

    // 🔹 DELETE user
    public function destroy($id)
    {
        UserModel::destroy($id);

        return response()->json([
            'message' => 'User berhasil dihapus'
        ]);
    }
}
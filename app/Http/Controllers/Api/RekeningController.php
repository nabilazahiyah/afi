<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rekening;

class RekeningController extends Controller
{
    public function index(Request $request)
    {
        $user     = $request->auth_user;
        $rekening = Rekening::where('user_id', $user->_id)->get();

        return response()->json([
            'status' => 'success',
            'data'   => $rekening,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'account_name' => 'required|string',
            'wallet_name'  => 'required|string',
            'balance'      => 'required|numeric',
            'color'        => 'required|string',
        ]);

        $user     = $request->auth_user;
        $rekening = Rekening::create([
            'user_id'      => $user->_id,
            'account_name' => $request->account_name,
            'wallet_name'  => $request->wallet_name,
            'balance'      => (int) $request->balance,
            'color'        => $request->color,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Rekening berhasil ditambahkan',
            'data'    => $rekening,
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $rekening = Rekening::where('_id', $id)
                        ->where('user_id', $request->auth_user->_id)
                        ->firstOrFail();

        return response()->json([
            'status' => 'success',
            'data'   => $rekening,
        ]);
    }

    public function update(Request $request, $id)
    {
        $rekening = Rekening::where('_id', $id)
                        ->where('user_id', $request->auth_user->_id)
                        ->firstOrFail();

        $rekening->account_name = $request->account_name ?? $rekening->account_name;
        $rekening->wallet_name  = $request->wallet_name ?? $rekening->wallet_name;
        $rekening->color        = $request->color ?? $rekening->color;
        $rekening->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Rekening berhasil diupdate',
            'data'    => $rekening,
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $rekening = Rekening::where('_id', $id)
                        ->where('user_id', $request->auth_user->_id)
                        ->firstOrFail();
        $rekening->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Rekening berhasil dihapus',
        ]);
    }
}
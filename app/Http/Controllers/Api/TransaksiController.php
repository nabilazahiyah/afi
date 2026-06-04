<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Rekening;
use App\Models\Wishlist;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        dd($request->auth_user);
        $user = $request->auth_user;

        $pemasukan = Pemasukan::where('user_id', $user->_id)
                        ->with('kategori', 'rekening')
                        ->orderBy('created_at', 'desc')
                        ->get()
                        ->map(function($item) {
                            $item->tipe = 'pemasukan';
                            return $item;
                        });

        $pengeluaran = Pengeluaran::where('user_id', $user->_id)
                        ->with('kategori', 'rekening')
                        ->orderBy('created_at', 'desc')
                        ->get()
                        ->map(function($item) {
                            $item->tipe = 'pengeluaran';
                            return $item;
                        });

        $transaksi = $pemasukan->merge($pengeluaran)
                        ->sortByDesc('created_at')
                        ->values();

        return response()->json([
            'status' => 'success',
            'data'   => $transaksi,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->auth_user;

if (!$user) {
    return response()->json([
        'message' => 'User tidak ditemukan'
    ], 401);
}
        $request->validate([
            'account_id' => 'required',
            'nama'       => 'required|string',
            'cat_id'     => 'required',
            'amount'     => 'required|numeric',
            'jenis'      => 'required|in:pemasukan,pengeluaran',
        ]);

        $user     = $request->auth_user;
        $rekening = Rekening::where('_id', $request->account_id)->firstOrFail();

        if ($request->jenis === 'pemasukan') {
            $trx = Pemasukan::create([
                'user_id'     => $user->_id,
                'income_name' => $request->nama,
                'amount'      => (int) $request->amount,
                'account_id'  => $request->account_id,
                'cat_id'      => $request->cat_id,
            ]);
            $rekening->balance += (int) $request->amount;
        } else {
            $trx = Pengeluaran::create([
                'user_id'      => $user->_id,
                'expense_name' => $request->nama,
                'amount'       => (int) $request->amount,
                'account_id'   => $request->account_id,
                'cat_id'       => $request->cat_id,
            ]);
            $rekening->balance -= (int) $request->amount;

            if ($request->target_id) {
                $goal = Wishlist::where('_id', $request->target_id)
                                ->where('user_id', $user->_id)
                                ->first();
                if ($goal) {
                    $goal->current_amount += (int) $request->amount;
                    $goal->save();
                }
            }
        }

        $rekening->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Transaksi berhasil ditambahkan',
            'data'    => $trx,
        ], 201);
    }

    public function show(Request $request, $jenis, $id)
    {
        $trx = $jenis === 'pemasukan'
            ? Pemasukan::with('kategori', 'rekening')->where('_id', $id)->firstOrFail()
            : Pengeluaran::with('kategori', 'rekening')->where('_id', $id)->firstOrFail();

        $trx->tipe = $jenis;

        return response()->json([
            'status' => 'success',
            'data'   => $trx,
        ]);
    }

    public function update(Request $request, $jenis, $id)
    {
        $user = $request->auth_user;

if (!$user) {
    return response()->json([
        'message' => 'User tidak ditemukan'
    ], 401);
}
        $request->validate([
            'account_id' => 'required',
            'nama'       => 'required|string',
            'cat_id'     => 'required',
            'amount'     => 'required|numeric',
            'jenis'      => 'required|in:pemasukan,pengeluaran',
        ]);

        $trxLama = $jenis === 'pemasukan'
            ? Pemasukan::where('_id', $id)->firstOrFail()
            : Pengeluaran::where('_id', $id)->firstOrFail();

        $rekeningLama = Rekening::where('_id', $trxLama->account_id)->first();
        if ($rekeningLama) {
            $rekeningLama->balance += $jenis === 'pemasukan'
                ? -$trxLama->amount
                : $trxLama->amount;
            $rekeningLama->save();
        }

        if ($request->jenis !== $jenis) {
            $trxLama->delete();
            if ($request->jenis === 'pemasukan') {
                Pemasukan::create([
                    'user_id'     => $request->auth_user->_id,
                    'income_name' => $request->nama,
                    'amount'      => (int) $request->amount,
                    'account_id'  => $request->account_id,
                    'cat_id'      => $request->cat_id,
                ]);
            } else {
                Pengeluaran::create([
                    'user_id'      => $request->auth_user->_id,
                    'expense_name' => $request->nama,
                    'amount'       => (int) $request->amount,
                    'account_id'   => $request->account_id,
                    'cat_id'       => $request->cat_id,
                ]);
            }
        } else {
            if ($jenis === 'pemasukan') {
                $trxLama->income_name = $request->nama;
            } else {
                $trxLama->expense_name = $request->nama;
            }
            $trxLama->amount     = (int) $request->amount;
            $trxLama->account_id = $request->account_id;
            $trxLama->cat_id     = $request->cat_id;
            $trxLama->save();
        }

        $rekeningBaru = Rekening::where('_id', $request->account_id)->first();
        if ($rekeningBaru) {
            $rekeningBaru->balance += $request->jenis === 'pemasukan'
                ? (int) $request->amount
                : -(int) $request->amount;
            $rekeningBaru->save();
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Transaksi berhasil diupdate',
        ]);
    }

    public function destroy(Request $request, $jenis, $id)
    {
        $user = $request->auth_user;

if (!$user) {
    return response()->json([
        'message' => 'User tidak ditemukan'
    ], 401);
}
        $trx = $jenis === 'pemasukan'
            ? Pemasukan::where('_id', $id)->firstOrFail()
            : Pengeluaran::where('_id', $id)->firstOrFail();

        $rekening = Rekening::where('_id', $trx->account_id)->first();
        if ($rekening) {
            $rekening->balance += $jenis === 'pemasukan'
                ? -$trx->amount
                : $trx->amount;
            $rekening->save();
        }

        $trx->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Transaksi berhasil dihapus',
        ]);
    }
}
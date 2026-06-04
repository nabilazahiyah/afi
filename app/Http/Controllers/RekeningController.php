<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Rekening;
use App\Models\Kategori;
use App\Models\Wishlist;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;

class RekeningController extends Controller
{
    public function index()
    {
        $rekening   = Rekening::where('user_id', Auth::id())->get();
        $totalSaldo = $rekening->sum('balance');
        $kategori   = Kategori::all();
        $wishlist   = Wishlist::where('user_id', Auth::id())->get();

        return view('dompet.index', compact('rekening', 'totalSaldo', 'kategori', 'wishlist'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'account_name' => 'required|string',
            'wallet_name'  => 'required|string',
            'balance'      => 'required|numeric',
            'color'        => 'required|string',
        ]);

        Rekening::create([
            'user_id'      => Auth::id(),
            'account_name' => $request->account_name,
            'wallet_name'  => $request->wallet_name,
            'balance'      => (int) $request->balance,
            'color'        => $request->color,
        ]);

        return redirect()->back()->with('success', 'Dompet berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $rek = Rekening::where('_id', $id)->where('user_id', Auth::id())->firstOrFail();
        return response()->json($rek);
    }

    public function update(Request $request, $id)
    {
        $rek = Rekening::where('_id', $id)->where('user_id', Auth::id())->firstOrFail();

        $rek->account_name = $request->account_name;
        $rek->wallet_name  = $request->wallet_name;
        $rek->color        = $request->color;
        $rek->save();

        return redirect()->back()->with('success', 'Dompet berhasil diupdate!');
    }

    public function destroy($id)
    {
        $rek = Rekening::where('_id', $id)->where('user_id', Auth::id())->firstOrFail();
        $rek->delete();

        return redirect()->back()->with('success', 'Dompet berhasil dihapus!');
    }

    public function detail($id)
    {
        $rek = Rekening::where('_id', $id)->where('user_id', Auth::id())->firstOrFail();

        $pemasukan = Pemasukan::where('account_id', $id)
                        ->with('kategori')
                        ->orderBy('created_at', 'desc')
                        ->get()
                        ->map(function($item) {
                            $item->tipe = 'pemasukan';
                            return $item;
                        });

        $pengeluaran = Pengeluaran::where('account_id', $id)
                        ->with('kategori')
                        ->orderBy('created_at', 'desc')
                        ->get()
                        ->map(function($item) {
                            $item->tipe = 'pengeluaran';
                            return $item;
                        });

        $transaksi = $pemasukan->merge($pengeluaran)->sortByDesc('created_at');

        return response()->json([
            'rekening'  => $rek,
            'transaksi' => $transaksi->values(),
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Rekening;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Kategori;
use App\Models\Wishlist;

class DashboardController extends Controller
{
    public function index()
    {
        $user_id = Auth::user()->id;
        $rekening = Rekening::where('user_id', $user_id)->get();
        $kategori  = Kategori::all();
        $wishlist = Wishlist::where('user_id', $user_id)->get();

        $pemasukan = Pemasukan::where('user_id', $user_id)
                ->with('kategori', 'rekening')
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();
                
        $pengeluaran = Pengeluaran::where('user_id', $user_id)
                ->with('kategori', 'rekening')
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();

        $transaksi = $pemasukan->map(function($item) {
                            $item->tipe = 'pemasukan';
                            return $item;
                        })
                        ->merge(
                            $pengeluaran->map(function($item) {
                                $item->tipe = 'pengeluaran';
                                return $item;
                            })
                        )
                        ->sortByDesc('created_at')
                        ->take(10);

        return view('dashboard.dashboard', compact('rekening', 'transaksi', 'kategori','wishlist'));
    }
}
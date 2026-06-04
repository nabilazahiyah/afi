<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Anggaran;
use App\Models\Kategori;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class AnggaranController extends Controller
{
    public function index()
    {
        $user_id  = Auth::id();
        $anggaran = Anggaran::where('user_id', $user_id)->get();
        $kategori = Kategori::where('type', 'expense')->get();

        // Hitung terpakai per anggaran
        $anggaranData = $anggaran->map(function($ang) use ($user_id) {
            $kat = Kategori::where('id', $ang->cat_id)->first();

            // Hitung periode
            $satuan = $ang->frekuensi_satuan;
            $angka  = $ang->frekuensi_angka;
            $start  = match($satuan) {
                'hari'   => Carbon::now()->subDays($angka),
                'minggu' => Carbon::now()->subWeeks($angka),
                'bulan'  => Carbon::now()->subMonths($angka),
                'tahun'  => Carbon::now()->subYears($angka),
                default  => Carbon::now()->subMonths(1),
            };

            // Ambil pengeluaran kategori ini dalam periode
            $trxList = Pengeluaran::where('user_id', $user_id)
                ->where('cat_id', $ang->cat_id)
                ->where('created_at', '>=', $start)
                ->orderBy('created_at', 'desc')
                ->get();

            $terpakai    = $trxList->sum('amount');
            $persen      = $ang->jumlah > 0 ? min(round(($terpakai / $ang->jumlah) * 100), 100) : 0;
            $trxTerakhir = $trxList->take(2);

            $ang->kategori_nama  = $kat->category_name ?? '-';
            $ang->terpakai       = $terpakai;
            $ang->persen         = $persen;
            $ang->trx_terakhir   = $trxTerakhir;
            $ang->jumlah_trx     = $trxList->count();

            return $ang;
        });

        $totalBudget      = $anggaran->sum('jumlah');
        $totalPengeluaran = $anggaranData->sum('terpakai');
        $sisaBudget       = max(0, $totalBudget - $totalPengeluaran);
        $persenTotal      = $totalBudget > 0 ? min(round(($totalPengeluaran / $totalBudget) * 100), 100) : 0;
        $kategoriAktif    = $anggaran->count();

        return view('anggaran.index', compact(
            'anggaranData', 'kategori',
            'totalBudget', 'totalPengeluaran', 'sisaBudget',
            'persenTotal', 'kategoriAktif'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cat_id'           => 'required|string',
            'jumlah'           => 'required|numeric',
            'frekuensi_angka'  => 'required|numeric|min:1',
            'frekuensi_satuan' => 'required|in:hari,minggu,bulan,tahun',
            'icon'             => 'required|string',
            'color'            => 'required|string',
        ]);

        Anggaran::create([
            'user_id'          => Auth::id(),
            'cat_id'           => $request->cat_id,
            'jumlah'           => (int) $request->jumlah,
            'frekuensi_angka'  => (int) $request->frekuensi_angka,
            'frekuensi_satuan' => $request->frekuensi_satuan,
            'icon'             => $request->icon,
            'color'            => $request->color,
        ]);

        return redirect()->back()->with('success', 'Anggaran berhasil ditambahkan!');
    }

    public function show($id)
    {
        $ang = Anggaran::where('_id', $id)->where('user_id', Auth::id())->firstOrFail();
        return response()->json($ang);
    }

    public function update(Request $request, $id)
    {
        $ang = Anggaran::where('_id', $id)->where('user_id', Auth::id())->firstOrFail();

        $ang->cat_id           = $request->cat_id;
        $ang->jumlah           = (int) $request->jumlah;
        $ang->frekuensi_angka  = (int) $request->frekuensi_angka;
        $ang->frekuensi_satuan = $request->frekuensi_satuan;
        $ang->icon             = $request->icon;
        $ang->color            = $request->color;
        $ang->save();

        return redirect()->back()->with('success', 'Anggaran berhasil diupdate!');
    }

    public function destroy($id)
    {
        $ang = Anggaran::where('_id', $id)->where('user_id', Auth::id())->firstOrFail();
        $ang->delete();

        return redirect()->back()->with('success', 'Anggaran berhasil dihapus!');
    }
}
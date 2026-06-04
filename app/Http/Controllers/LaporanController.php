<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Rekening;
use App\Models\Kategori;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $user_id = Auth::id();

        $bulan = $request->get('bulan', Carbon::now()->month);
        $tahun = $request->get('tahun', Carbon::now()->year);

        $startBulanIni = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $endBulanIni   = Carbon::create($tahun, $bulan, 1)->endOfMonth();

        $totalPemasukan = Pemasukan::where('user_id', $user_id)
            ->where('created_at', '>=', $startBulanIni)
            ->where('created_at', '<=', $endBulanIni)
            ->sum('amount');

        $totalPengeluaran = Pengeluaran::where('user_id', $user_id)
            ->where('created_at', '>=', $startBulanIni)
            ->where('created_at', '<=', $endBulanIni)
            ->sum('amount');

        $totalSaldo = Rekening::where('user_id', $user_id)->sum('balance');

        $grafikData = [];
        
        $jumlahHari = $startBulanIni->daysInMonth; 

        for ($i = 1; $i <= $jumlahHari; $i++) {
            $date  = Carbon::create($tahun, $bulan, $i);
            $start = $date->copy()->startOfDay();
            $end   = $date->copy()->endOfDay();

            $masuk  = Pemasukan::where('user_id', $user_id)
                ->where('created_at', '>=', $start)
                ->where('created_at', '<=', $end)
                ->sum('amount');

            $keluar = Pengeluaran::where('user_id', $user_id)
                ->where('created_at', '>=', $start)
                ->where('created_at', '<=', $end)
                ->sum('amount');

            $grafikData[] = [
                'bulan'       => $date->format('d'), 
                'pemasukan'   => $masuk,
                'pengeluaran' => $keluar,
            ];
        }

        $pengeluaranList = Pengeluaran::where('user_id', $user_id)
            ->where('created_at', '>=', $startBulanIni)
            ->where('created_at', '<=', $endBulanIni)
            ->get();

        $perKategori = $pengeluaranList->groupBy('cat_id')->map(function($trx, $catId) {
            $kat = Kategori::where('id', $catId)->first();
            return [
                'nama'   => $kat->category_name ?? 'Lainnya',
                'total'  => $trx->sum('amount'),
                'jumlah' => $trx->count(),
            ];
        })->sortByDesc('total')->values();

        $tahunList = range(Carbon::now()->year, Carbon::now()->year - 4);

        return view('laporan.index', compact(
            'totalPemasukan', 'totalPengeluaran', 'totalSaldo',
            'grafikData', 'perKategori',
            'bulan', 'tahun', 'tahunList'
        ));
    }
}
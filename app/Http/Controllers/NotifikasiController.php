<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Anggaran;
use App\Models\ItemRutin;
use App\Models\Wishlist;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class NotifikasiController extends Controller
{
    public function index()
    {
        $user_id  = Auth::id();
        $notifs   = collect();

        // ===== 1. ANGGARAN =====
        $anggaranList = Anggaran::where('user_id', $user_id)->get();
        foreach ($anggaranList as $ang) {
            $kat   = \App\Models\Kategori::where('id', $ang->cat_id)->first();
            $nama  = $kat->category_name ?? '-';

            $satuan = $ang->frekuensi_satuan;
            $angka  = $ang->frekuensi_angka;
            $start  = match($satuan) {
                'hari'   => Carbon::now()->subDays($angka),
                'minggu' => Carbon::now()->subWeeks($angka),
                'bulan'  => Carbon::now()->subMonths($angka),
                'tahun'  => Carbon::now()->subYears($angka),
                default  => Carbon::now()->subMonths(1),
            };

            $terpakai = Pengeluaran::where('user_id', $user_id)
                ->where('cat_id', $ang->cat_id)
                ->where('created_at', '>=', $start)
                ->sum('amount');

            $persen = $ang->jumlah > 0 ? ($terpakai / $ang->jumlah) * 100 : 0;

            if ($persen >= 100) {
                $notifs->push([
                    'tipe'   => 'danger',
                    'icon'   => 'bi-exclamation-triangle',
                    'judul'  => 'Anggaran Terlampaui',
                    'pesan'  => "Kategori '{$nama}' sudah overbudget",
                    'waktu'  => Carbon::now(),
                ]);
            } elseif ($persen >= 90) {
                $notifs->push([
                    'tipe'   => 'warning',
                    'icon'   => 'bi-exclamation-circle',
                    'judul'  => 'Anggaran Hampir Habis',
                    'pesan'  => "Kategori '{$nama}' tersisa " . round(100 - $persen, 1) . "% dari budget",
                    'waktu'  => Carbon::now(),
                ]);
            }
        }

        // ===== 2. PENGELUARAN RUTIN =====
        $rutinList = ItemRutin::where('user_id', $user_id)->get();
        foreach ($rutinList as $item) {
            $now     = Carbon::now();
            $dueDate = Carbon::create($now->year, $now->month, $item->due_day);
            if ($dueDate->isPast()) {
                $dueDate = $dueDate->addMonth();
            }

            $hariLagi = (int) $now->diffInDays($dueDate, false);

            if ($hariLagi <= 3 && $hariLagi >= 0) {
                $notifs->push([
                    'tipe'   => 'info',
                    'icon'   => 'bi-calendar-check',
                    'judul'  => 'Jatuh Tempo Segera',
                    'pesan'  => "'{$item->item_name}' jatuh tempo " . ($hariLagi === 0 ? 'hari ini' : "dalam {$hariLagi} hari"),
                    'waktu'  => Carbon::now(),
                ]);
            }
        }

        // ===== 3. TARGET TABUNGAN =====
        $wishlist = Wishlist::where('user_id', $user_id)->get();
        foreach ($wishlist as $goal) {
            $persen = $goal->target_amount > 0
                ? ($goal->current_amount / $goal->target_amount) * 100
                : 0;

            if ($persen >= 100) {
                $notifs->push([
                    'tipe'   => 'success',
                    'icon'   => 'bi-trophy',
                    'judul'  => 'Target Tercapai!',
                    'pesan'  => "Target '{$goal->goal_name}' sudah tercapai 🎉",
                    'waktu'  => Carbon::now(),
                ]);
            } elseif ($persen >= 50) {
                $notifs->push([
                    'tipe'   => 'info',
                    'icon'   => 'bi-piggy-bank',
                    'judul'  => 'Target Tabungan',
                    'pesan'  => "'{$goal->goal_name}' sudah " . round($persen, 1) . "% terkumpul",
                    'waktu'  => Carbon::now(),
                ]);
            }
        }

        return response()->json($notifs->values());
    }
}
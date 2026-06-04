<?php

namespace App\Http\Controllers;

use App\Models\UserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Rekening;
use App\Models\Wishlist;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;

class PengaturanController extends Controller
{
    public function index()
    {
        $user    = UserModel::find(Auth::id());
        $user_id = $user->id;

        $totalTrx    = Pemasukan::where('user_id', $user_id)->count()
                     + Pengeluaran::where('user_id', $user_id)->count();
        $dompetAktif = Rekening::where('user_id', $user_id)->count();
        $targetBerjalan = Wishlist::where('user_id', $user_id)
                            ->get()
                            ->filter(function($goal) {
                                return $goal->current_amount < $goal-> target_amount;
                            })
                            ->count();
        $anggotaSejak = \Carbon\Carbon::parse($user->created_at)->format('M Y');

        return view('pengaturan.index', compact(
            'user', 'totalTrx', 'dompetAktif', 'targetBerjalan', 'anggotaSejak'
        ));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = UserModel::find(Auth::id());
        $user->nama_lengkap = $request->nama_lengkap;

        if ($request->hasFile('foto')) {
            $file     = $request->file('foto');
            $filename = 'profile_' . $user->id . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/profiles'), $filename);
            $user->foto = 'images/profiles/' . $filename;
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diupdate!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:8|confirmed',
        ]);

        $user = UserModel::find(Auth::id());

        if (!Hash::check($request->password_lama, $user->password)) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai!');
        }

        $user->password = Hash::make($request->password_baru);
        $user->save();

        return redirect()->back()->with('success', 'Password berhasil diubah!');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
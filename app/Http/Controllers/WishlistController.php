<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'goal_name'        => 'required|string',
            'target_amount'    => 'required|numeric',
            'current_amount'   => 'required|numeric',
            'start_saving_date'=> 'required|date',
            'target_date'      => 'required|date',
            'saving_frequency' => 'required|numeric',
            'color'            => 'required|string',
        ]);

        $targetAmount  = (int) $request->target_amount;
        $currentAmount = (int) $request->current_amount;
        $frequency     = (int) $request->saving_frequency;

        // Hitung recommended saving
        $start = \Carbon\Carbon::parse($request->start_saving_date);
        $end   = \Carbon\Carbon::parse($request->target_date);
        $months = $start->diffInMonths($end) ?: 1;
        $totalSessions     = $months * $frequency;
        $recommended       = $totalSessions > 0
            ? ceil(($targetAmount - $currentAmount) / $totalSessions)
            : 0;

        Wishlist::create([
            'user_id'           => Auth::id(),
            'goal_name'         => $request->goal_name,
            'target_amount'     => $targetAmount,
            'current_amount'    => $currentAmount,
            'start_saving_date' => $request->start_saving_date,
            'target_date'       => $request->target_date,
            'saving_frequency'  => $frequency,
            'recommended_saving'=> $recommended,
            'color'             => $request->color,
        ]);

        return redirect()->back()->with('success', 'Target berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $goal = Wishlist::where('_id', $id)->where('user_id', Auth::id())->firstOrFail();

        $targetAmount  = (int) $request->target_amount;
        $currentAmount = (int) $request->current_amount;
        $frequency     = (int) $request->saving_frequency;

        $start = \Carbon\Carbon::parse($request->start_saving_date);
        $end   = \Carbon\Carbon::parse($request->target_date);
        $months = $start->diffInMonths($end) ?: 1;
        $totalSessions      = $months * $frequency;
        $recommended        = $totalSessions > 0
            ? ceil(($targetAmount - $currentAmount) / $totalSessions)
            : 0;

        $goal->goal_name          = $request->goal_name;
        $goal->target_amount      = $targetAmount;
        $goal->current_amount     = $currentAmount;
        $goal->start_saving_date  = $request->start_saving_date;
        $goal->target_date        = $request->target_date;
        $goal->saving_frequency   = $frequency;
        $goal->recommended_saving = $recommended;
        $goal->color              = $request->color;
        $goal->save();

        return redirect()->back()->with('success', 'Target berhasil diupdate!');
    }

    public function destroy($id)
    {
        $goal = Wishlist::where('_id', $id)->where('user_id', Auth::id())->firstOrFail();
        $goal->delete();

        return redirect()->back()->with('success', 'Target berhasil dihapus!');
    }

    public function show($id)
    {
        $goal = Wishlist::where('_id', $id)->where('user_id', Auth::id())->firstOrFail();
        return response()->json($goal);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ItemRutin;
use App\Models\Kategori;

class ItemRutinController extends Controller
{
    public function index()
    {
        $user_id   = Auth::id();
        $items     = ItemRutin::where('user_id', $user_id)->with('kategori')->get();
        $kategori  = Kategori::where('type', 'expense')->get();
        $totalBulanan = $items->where('frequency', 'Monthly')->sum('amount');

        return view('itemrutin.index', compact('items', 'kategori', 'totalBulanan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string',
            'amount'    => 'required|numeric',
            'frequency' => 'required|string',
            'start_date'=> 'required|date',
            'end_date'  => 'required|date',
            'due_day'   => 'required|numeric|min:1|max:31',
            'cat_id'    => 'required|string',
            'icon'      => 'required|string',
            'color'     => 'required|string',
        ]);

        ItemRutin::create([
            'user_id'   => Auth::id(),
            'item_name' => $request->item_name,
            'amount'    => (int) $request->amount,
            'frequency' => $request->frequency,
            'start_date'=> $request->start_date,
            'end_date'  => $request->end_date,
            'due_day'   => (int) $request->due_day,
            'cat_id'    => $request->cat_id,
            'icon'      => $request->icon,
            'color'     => $request->color,
        ]);

        return redirect()->back()->with('success', 'Item rutin berhasil ditambahkan!');
    }

    public function show($id)
    {
        $item = ItemRutin::where('_id', $id)->where('user_id', Auth::id())->firstOrFail();
        return response()->json($item);
    }

    public function update(Request $request, $id)
    {
        $item = ItemRutin::where('_id', $id)->where('user_id', Auth::id())->firstOrFail();

        $item->item_name  = $request->item_name;
        $item->amount     = (int) $request->amount;
        $item->frequency  = $request->frequency;
        $item->start_date = $request->start_date;
        $item->end_date   = $request->end_date;
        $item->due_day    = (int) $request->due_day;
        $item->cat_id     = $request->cat_id;
        $item->icon       = $request->icon;
        $item->color      = $request->color;
        $item->save();

        return redirect()->back()->with('success', 'Item rutin berhasil diupdate!');
    }

    public function destroy($id)
    {
        $item = ItemRutin::where('_id', $id)->where('user_id', Auth::id())->firstOrFail();
        $item->delete();

        return redirect()->back()->with('success', 'Item rutin berhasil dihapus!');
    }
}
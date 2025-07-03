<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockAdjustment;
use App\Models\Barang;

class StockAdjustmentController extends Controller
{
    public function create()
    {
        $barangs = Barang::all();
        return view('penyesuaian.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id'  => 'required|exists:barangs,id',
            'tipe'       => 'required|in:penambahan,pengurangan',
            'jumlah'     => 'required|integer|min:1',
            'keterangan' => 'nullable|string'
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($request->tipe === 'pengurangan' && $request->jumlah > $barang->stok) {
            return back()->with('error', 'Jumlah pengurangan melebihi stok saat ini!');
        }

        // Simpan penyesuaian
        StockAdjustment::create([
            'barang_id'  => $barang->id,
            'tipe'       => $request->tipe,
            'jumlah'     => $request->jumlah,
            'keterangan' => $request->keterangan,
        ]);

        // Update stok barang
        if ($request->tipe === 'penambahan') {
            $barang->increment('stok', $request->jumlah);
        } else {
            $barang->decrement('stok', $request->jumlah);
        }

        return redirect()->route('penyesuaian.index')->with('success', 'Penyesuaian stok berhasil dilakukan.');
    }

    public function index()
    {
        $penyesuaians = StockAdjustment::with('barang')->latest()->get();
        return view('penyesuaian.index', compact('penyesuaians'));
    }

    public function destroy($id)
    {
        $penyesuaian = StockAdjustment::findOrFail($id);

        // Tambahan: Jika kamu ingin mengembalikan stok lama saat penghapusan
        if ($penyesuaian->tipe == 'penambahan') {
            $penyesuaian->barang->decrement('stok', $penyesuaian->jumlah);
        } elseif ($penyesuaian->tipe == 'pengurangan') {
            $penyesuaian->barang->increment('stok', $penyesuaian->jumlah);
        }

        $penyesuaian->delete();

        return redirect()->back()->with('success', 'Data penyesuaian berhasil dihapus.');
    }
}

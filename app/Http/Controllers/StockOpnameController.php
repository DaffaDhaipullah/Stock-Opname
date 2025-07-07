<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\StockOpname;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Validator;

class StockOpnameController extends Controller
{
        public function index()
    {
        $data = StockOpname::latest()->get(); // Tidak perlu eager load barang karena belum ditampilkan
        return view('stock_opname.index', compact('data'));
    }

    public function create()
    {
        return view('stock_opname.create');
    }

        public function show($id)
{
    $so = StockOpname::with('details.barang.merk')->findOrFail($id);
    return view('stock_opname.detail', compact('so'));
}
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barangs,id',
            'items.*.stok_saat_ini' => 'required|integer|min:0'
        ]);

        $opname = StockOpname::create();

        foreach ($request->items as $item) {
            $barang = Barang::findOrFail($item['barang_id']);
            $stokLama = $barang->stok;
            $stokBaru = $item['stok_saat_ini'];
            $selisih = $stokBaru - $stokLama;

            // Update stok di tabel barang
            $barang->update(['stok' => $stokBaru]);

            // Simpan detail opname
            $opname->details()->create([
                'barang_id' => $barang->id,
                'stok_lama' => $stokLama,
                'stok_saat_ini' => $stokBaru,
                'selisih' => $selisih
            ]);
        }

        return redirect()->route('stock_opname.create')->with('success', 'Stock opname berhasil disimpan!');
    }

    public function getDataBarang(Request $request)
    {
        $qrCode = $request->input('result');
        $barang = Barang::where('kd_barang', $qrCode)->first();

        return response()->json([
            'id' => $barang->id ?? null,
            'nm_barang' => $barang->nm_barang ?? null,
            'merk' => $barang->merk->merk ?? null,
            'stok' => $barang->stok ?? null,
        ]);
    }

     // Tambahkan di atas controller

    public function exportPdf($id)
    {
        $so = StockOpname::with(['details.barang.merk'])->findOrFail($id);

        $pdf = PDF::loadView('stock_opname.pdf', compact('so'));
        return $pdf->download('StockOpname-' . $so->created_at->format('Ymd-His') . '.pdf');
    }

}

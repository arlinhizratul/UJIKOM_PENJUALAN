<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Makanan;
use App\Models\DetailPesanan;

class PesananController extends Controller
{
    public function index()
    {
        if (!session()->has('user'));
        $pesanan = pesanan::with('pesanan')->latest()->get();
            return view ('home.user.index',compact('pesanan'));

    }

    public function create()
    {
        $makanan = Makanan::all();
        return view('home.user.create', compact('makanan'));
    }

    public function store(Request $request)
    {
        $validate =$request->validate([
            'id_user' => 'required|exists:user,id',
            'tanggal' => 'required|exists:user,id',
            'total_harga' => 'required|exists:user,id',
            'created_at	' => 'required|exists:user,id',
            'updated_at	' => 'required|exists:user,id',
        ]);
        // Hitung subtotal

        $harga = Makanan::find($request->makanan_id)->harga;
        $subtotal = $harga * $request->jumlah;

        // Hitung diskon
        $diskon = 0;
        if ($subtotal > 50000) {
            $diskon = $subtotal * 0.10; // 10%
        }

        $total = $subtotal - $diskon;

        // Simpan pesanan
        $pesanan = Pesanan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'total' => $total,
            'diskon' => $diskon
        ]);

        // Simpan detail
        DetailPesanan::create([
            'pesanan_id' => $pesanan->id,
            'makanan_id' => $request->makanan_id,
            'jumlah' => $request->jumlah,
            'subtotal' => $subtotal
        ]);

        return redirect('/struk/'.$pesanan->id);
    }
   public function destroy($id)
   {
    pesanan::findOrFail($id)->delete();
    return redirect()
    ->route('pesanan.index')
    ->with('succes','pesanan berhasil diperbarui');
   }
    public function struk($id)
    {
        $pesanan = Pesanan::find($id);
        $detail = DetailPesanan::where('pesanan_id', $id)->get();

        return view('pesanan.struk', compact('pesanan','detail'));
    }
}

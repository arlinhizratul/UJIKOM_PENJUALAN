<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\Menu;
use Illuminate\Http\Request;

class DetailPesananController extends Controller
{
    // ==============================
    // FORM TAMBAH DETAIL PESANAN
    // ==============================
    public function create($pesanan_id)
    {
        $id_pesanan=pesanan::find($id);
        if (!$id_penjualan) {}

        return view('detail_pesanan.create', compact('pesanan', 'menu'));
    }

    // ==============================
    // SIMPAN DETAIL PESANAN
    // ==============================
    public function store(Request $request)
    {
        $request->validate([
            'pesanan_id' => 'required',
            'menu_id'    => 'required',
            'qty'        => 'required|integer|min:1',
        ]);

        // Ambil harga menu otomatis
        $menu = Menu::findOrFail($request->menu_id);

        DetailPesanan::create([
            'pesanan_id' => $request->pesanan_id,
            'menu_id'    => $request->menu_id,
            'qty'        => $request->qty,
            'harga'      => $menu->harga,
        ]);

        return redirect()->route('pesanan.show', $request->pesanan_id)->with('success', 'Detail pesanan berhasil ditambahkan!');
    }

    // ==============================
    // HAPUS DETAIL PESANAN
    // ==============================
    public function destroy($id)
    {
        $detail = DetailPesanan::findOrFail($id);
        $pesanan_id = $detail->pesanan_id;
        $detail->delete();

        return redirect()->route('pesanan.show', $pesanan_id)->with('success', 'Detail pesanan berhasil dihapus!');
    }
}

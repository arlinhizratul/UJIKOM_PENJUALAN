
public function store(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'pelanggan_id' => 'required|exists:pelanggans,id',
        'produk_id' => 'required|exists:produks,id',
        'jumlah' => 'required|integer|min:1'
    ]);

    $produk = Produk::find($request->produk_id);
    $subtotal = $produk->harga * $request->jumlah;

    Penjualan::create([
        'tanggal'      => $request->tanggal,
        'pelanggan_id' => $request->pelanggan_id,
        'produk_id'    => $request->produk_id,
        'jumlah'       => $request->jumlah,
        'subtotal'     => $subtotal
    ]);

    return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil ditambahkan.');
}

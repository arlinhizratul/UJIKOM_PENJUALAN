<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembelian</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body onload="window.print()">

<div class="container mt-5">

    <div class="card p-4 shadow">

        <h3 class="text-center">STRUK PEMBELIAN</h3>
        <p>Tanggal: {{ date('d-m-Y H:i') }}</p>
        <p>Nama Pelanggan: {{ $pesanan->nama_pelanggan }}</p>

        <hr>

        <table class="table">
            <thead>
                <tr>
                    <th>Makanan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($detail as $d)
                <tr>
                    <td>{{ $d->makanan->nama }}</td>
                    <td>{{ $d->jumlah }}</td>
                    <td>Rp {{ number_format($d->subtotal) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <hr>

        <p>Diskon: Rp {{ number_format($pesanan->diskon) }}</p>
        <h4>Total Bayar: Rp {{ number_format($pesanan->total) }}</h4>

        <hr>

        <p class="text-center">Terima kasih sudah membeli! 😊</p>

    </div>

</div>

</body>
</html>

@extends('layouts.app')

@section('content')

<h3>Tambah Pesanan</h3>

<form action="/pesanan/simpan" method="POST">
    @csrf

    <label>Nama Pelanggan</label>
    <input type="text" name="nama_pelanggan" class="form-control" required>

    <label class="mt-3">Pilih Makanan</label>
    <select name="makanan_id" class="form-control" required>
        <option value="">-- Pilih Makanan --</option>
        @foreach($makanan as $m)
        <option value="{{ $m->id }}">{{ $m->nama }} - Rp {{ number_format($m->harga) }}</option>
        @endforeach
    </select>

    <label class="mt-3">Jumlah</label>
    <input type="number" name="jumlah" class="form-control" min="1" required>

    <button class="btn btn-success mt-4 w-100">Simpan Pesanan</button>
</form>

@endsection

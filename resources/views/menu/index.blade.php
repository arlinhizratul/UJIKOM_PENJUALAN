@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h2>Data Menu</h2>

    <a href="{{ route('menu.create') }}" class="btn btn-primary mb-3">+ Tambah Menu</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Menu</th>
                <th>Harga</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($menu as $m)
            <tr>
                <td>{{ $m->nama_menu }}</td>
                <td>{{ number_format($m->harga) }}</td>
                <td>{{ $m->kategori }}</td>
                <td>{{ $m->stok }}</td>
                <td>
                    @if($m->foto)
                        <img src="{{ asset('storage/' . $m->foto) }}" width="60">
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Dashboard Penjualan Donat</h1>

    <div class="row">

        <!-- TOTAL MENU -->
        <div class="col-md-4 mb-4">
            {{-- <a href="{{ route('menu.index') }}" style="text-decoration:none;"> --}}
                <div class="small-box bg-primary text-white" style="cursor:pointer;">
                    <div class="inner">
                        {{-- <h3>{{ $totalMenu }}</h3> --}}
                        <p>Jumlah Menu</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <div class="small-box-footer text-white">
                        Lihat Menu <i class="fas fa-arrow-circle-right"></i>
                    </div>
                </div>
            </a>
        </div>

        <!-- TOTAL PESANAN -->
        <div class="col-md-4 mb-4">
            {{-- <a href="{{ route('pesanan.index') }}" style="text-decoration:none;"> --}}
                <div class="small-box bg-success text-white" style="cursor:pointer;">
                    <div class="inner">
                        {{-- <h3>{{ $totalPesanan }}</h3> --}}
                        <p>Jumlah Pesanan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="small-box-footer text-white">
                        Lihat Pesanan <i class="fas fa-arrow-circle-right"></i>
                    </div>
                </div>
            </a>
        </div>

        <!-- TOTAL PELAYAN -->
        <div class="col-md-4 mb-4">
            {{-- <a href="{{ route('pelayan.index') }}" style="text-decoration:none;"> --}}
                <div class="small-box bg-warning text-dark" style="cursor:pointer;">
                    <div class="inner">
                        {{-- <h3>{{ $totalPelayan }}</h3> --}}
                        <p>Jumlah Pelayan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="small-box-footer text-dark">
                        Lihat Pelayan <i class="fas fa-arrow-circle-right"></i>
                    </div>
                </div>
            </a>
        </div>

    </div>

</div>
@endsection


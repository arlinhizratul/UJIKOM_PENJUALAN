<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\user;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMenu = Menu::count();
        $totaluser = user::count();
        $totalPesanan = Pesanan::count();

        $menuTerbaru = Menu::latest()->take(5)->get();
        $pesananTerbaru = Pesanan::latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalMenu',
            'totaluser',
            'totalPesanan',
            'menuTerbaru',
            'pesananTerbaru'
        ));
    }
}


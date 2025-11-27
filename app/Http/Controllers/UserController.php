<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


class UserController extends Controller
{
    // ============================
    // TAMPILKAN SEMUA USER
    // ============================
    public function index()
    {
        $user = User::All();
        return view('home.user.index', compact('user'));
    }

    // ============================
    // FORM TAMBAH USER
    // ============================
    public function create()
    {
        return view('home.user.create');
    }

    // ============================
    // SIMPAN USER BARU
    // ============================
    public function store(Request $request)
    {
        $request->validate(
            [
            'name'     => 'required|:max45',
            'email'    => 'required',
            'password' => 'required|min:5'
        ]
    );

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan!');
    }

    // ============================
    // FORM EDIT USER
    // ============================
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('home.user.edit', compact('user'));
    }

    // ============================
    // UPDATE USER
    // ============================
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        return view('home.user.edit',compact('user'));


        $request->validate(
            [
            'name'  => 'required',
            'email' => 'required',
            'password'=>'required',
        ]
    );

        $user = user::find($id);
        $user ->update([
            'name'  => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

       return redirect()->route('user.index')->with('succes','user berhasil diupdate.');
    }
        // Jika password diisi, update password
        public function destroy(string $id)
    {
        $user = user::find($id);
        $user->delete();
        return redirect()->route('user.index')->with('succes','user berhasil di hapus.');
    }

    // ============================
    // HAPUS USER
    // ============================
}


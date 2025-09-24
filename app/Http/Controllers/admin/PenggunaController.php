<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    function index()
    {
        $data = [
            'title' => 'Pengguna',
            'pg' => Pengguna::all(),
        ];
        return view('admin.pengguna', compact('data'));
    }

    function create(Request $request)
    {
        $pg = new Pengguna();
        $pg->nama = $request->nama;
        $pg->email = $request->email;
        $pg->nik = $request->nik;
        $pg->password = Hash::make($request->password);
        $pg->save();
        return redirect()->route('pengguna')->with('success', 'Data berhasil ditambah');
    }


    function edit($id)
    {
        $data = [
            'title' => 'Edit Pengguna',
            'pg' => Pengguna::find($id),
        ];
        return view('admin.editpengguna', compact('data'));
    }

    function update(Request $request, $id)
    {
        $pg = Pengguna::find($id);
        $pg->nama = $request->nama;
        $pg->email = $request->email;
        $pg->nik = $request->nik;
        if ($request->password != '') {
            $pg->password = Hash::make($request->password);
        }
        $pg->save();
        return redirect()->route('pengguna')->with('success', 'Data berhasil diubah');
    }

    function hapus($id)
    {
        $pg = Pengguna::find($id);
        $pg->delete();
        return redirect()->route('pengguna')->with('success', 'Data berhasil dihapus');
    }
}
<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriBansos;
use Illuminate\Http\Request;

class KategoriBansosController extends Controller
{
    function index()
    {

        $data = [

            'title' => 'Kategori Bansos',
            'kt' => KategoriBansos::all(),
        ];
        return view('admin/kategori', compact('data'));
    }


    function create(Request $request)
    {
        $kt = new KategoriBansos();
        $kt->kategori = $request->kategori;
        $kt->nominal = $request->nominal;
        $kt->save();
        return redirect()->route('kategori')->with('success', 'Data berhasil ditambah');
    }

    function edit($id)
    {
        $data = [

            'title' => 'Edit Kategori Bansos',
            'kt' => KategoriBansos::find($id),
        ];
        return view('admin/editkategori', compact('data'));
    }


    function update(Request $request, $id)
    {
        $kt = KategoriBansos::find($id);
        $kt->kategori = $request->kategori;
        $kt->nominal = $request->nominal;
        $kt->save();
        return redirect()->route('kategori')->with('success', 'Data berhasil diubah');
    }

    function hapus($id)
    {

        $kt = KategoriBansos::find($id);
        $kt->delete();
        return redirect()->route('kategori')->with('success', 'Data berhasil dihapus');
    }
}
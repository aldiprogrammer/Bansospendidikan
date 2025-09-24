<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Syarat;
use Illuminate\Http\Request;

class SyaratController extends Controller
{

    function index()
    {
        $data = [
            'title' => 'Syarat',
            'sy' => Syarat::all(),
        ];
        return view('admin.syarat', compact('data'));
    }

    function create(Request $request)
    {
        $s = new Syarat();
        $s->syarat = $request->syarat;
        $s->keterangan = $request->keterangan;
        $s->save();
        return redirect()->route('syarat')->with('success', 'Data berhasil ditambah');
    }


    function edit($id)
    {
        $data = [
            'title' => 'Edit Syarat',
            'sy' => Syarat::find($id),
        ];
        return view('admin.editsyarat', compact('data'));
    }

    function update(Request $request, $id)
    {
        $s = Syarat::find($id);
        $s->syarat = $request->syarat;
        $s->keterangan = $request->keterangan;
        $s->update();
        return redirect()->route('syarat')->with('success', 'Data berhasil diubah');
    }

    function hapus($id)
    {

        $lv = Syarat::find($id);
        $lv->delete();
        return redirect()->route('syarat')->with('success', 'Data berhasil dihapus');
    }
}
<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use Illuminate\Http\Request;

class LevelController extends Controller
{

    function index()
    {
        $data = [
            'title' => 'Level',
            'level' => Level::all(),
        ];
        return view('admin.level', compact('data'));
    }

    function create(Request $request)
    {
        $level = new Level();
        $level->level = $request->level;
        $level->save();
        return redirect()->route('level')->with('success', 'Data berhasil ditambah');
    }


    function editlevel($id)
    {
        $data = [
            'title' => 'Edit Level',
            'level' => Level::find($id),
        ];
        return view('admin.editlevel', compact('data'));
    }

    function update(Request $request, $id)
    {
        $lv = Level::find($id);
        $lv->level = $request->level;
        $lv->update();
        return redirect()->route('level')->with('success', 'Data berhasil diubah');
    }

    function hapus($id)
    {
        $lv = Level::find($id);
        $lv->delete();
        return redirect()->route('level')->with('success', 'Data berhasil dihapus');
    }
}
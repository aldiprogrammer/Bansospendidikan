<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    function index()
    {
        $data = [
            'title' => 'Admin',
            'admin' => Admin::with('level')->get(),
            'level' => Level::all(),
        ];
        return view('admin.admin', compact('data'));
    }

    function create(Request $request)
    {
        $admin = new Admin();
        $admin->id_level = $request->level;
        $admin->username = $request->username;
        $admin->password = Hash::make($request->password);
        $admin->save();
        return redirect()->route('admin')->with('success', 'Data berhasil ditambah');
    }


    function editadmin($id)
    {
        $data = [
            'title' => 'Edit Admin',
            'admin' => Admin::with('level')->where('id', $id)->first(),
            'level' => Level::all(),

        ];
        return view('admin.editadmin', compact('data'));
    }

    function update(Request $request, $id)
    {
        $lv = Admin::find($id);
        $lv->username = $request->username;
        $lv->id_level = $request->level;

        if ($request->password != '') {
            $lv->password = Hash::make($request->password);
        }
        $lv->update();
        return redirect()->route('admin')->with('success', 'Data berhasil diubah');
    }

    function hapus($id)
    {
        $lv = Admin::find($id);
        $lv->delete();
        return redirect()->route('admin')->with('success', 'Data berhasil dihapus');
    }
}

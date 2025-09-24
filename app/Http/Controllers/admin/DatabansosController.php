<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanBansos;
use Illuminate\Http\Request;

class DatabansosController extends Controller
{
    function index()
    {
        $data = [
            'title' => 'Data Bansos',
            'bb' => PengajuanBansos::with('kategori')->where('status', 1)->get(),
        ];
        return view('admin.bansos', compact('data'));
    }
}

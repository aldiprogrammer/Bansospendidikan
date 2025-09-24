<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\PengajuanBansos;
use Illuminate\Http\Request;

class DataBansosController extends Controller
{
    function index()
    {

        $data = [
            'title' => 'Data Bansos',
            'bs' => PengajuanBansos::with('kategori')->where('status', 1)->get(),
        ];
        return view('user.databansos', compact('data'));
    }
}

<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\PengajuanBansos;
use App\Models\Pengguna;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    function index()
    {
        $data = [
            'title' => 'Dashboard',
            'pg' => Pengguna::count(),
            'pj' => PengajuanBansos::count(),
            'admin' => Admin::count(),
        ];
        $pengguna = Pengguna::orderBy('id', 'desc')->limit(5)->get();
        $pengajuan = PengajuanBansos::orderBy('id', 'desc')->limit(5)->get();
        return view('admin.index', compact('data', 'pengguna', 'pengajuan'));
    }
}

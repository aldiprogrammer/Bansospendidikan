<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Syarat;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    function index()
    {

        $data = [
            'title' => 'Dashboard',
            'syarat' => Syarat::all(),

        ];
        return view('user.index', compact('data'));
    }
}

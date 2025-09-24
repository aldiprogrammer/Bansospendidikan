<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginAdminController extends Controller
{
    function index()
    {

        return view('auth.loginadmin');
    }

    function auth(Request $request)
    {

        $username = $request->username;
        $pass = $request->password;
        $cek = Admin::where('username', $username)->first();

        if ($cek && Hash::check($pass, $cek->password)) {

            $level = Level::find($cek->id_level);
            session([
                'login' => true,
                'id_user' => $cek->id,
                'username' => $cek->username,
                'level' => $level->level,
            ]);
            return redirect()->intended('/dashboard');
        } else {

            return redirect()->route('loginadmin')->with('error', 'Username atau password anda salah');
        }
    }

    function keluar(Request $request)
    {

        $request->session()->forget(['login', 'username', 'level', 'id_user']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/loginadmin');
    }
}

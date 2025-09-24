<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginUserController extends Controller
{
    function index()
    {
        $data = [
            'title' => 'Login user',
        ];
        return view('auth.loginuser', compact('data'));
    }


    function register()
    {
        $data = [
            'title' => 'Register user',
        ];
        return view('auth.registeruser', compact('data'));
    }

    function create(Request $request)
    {

        $validate = $request->validate([
            'email' => 'email|unique:penggunas,email',
            'nik' => 'unique:penggunas,nik',
        ]);

        $pg = new Pengguna();
        $pg->nama = $request->nama;
        $pg->email = $request->email;
        $pg->nik = $request->nik;
        $pg->password = Hash::make($request->password);
        $pg->save();
        return redirect()->route('registeruser')->with('success', 'Anda berhasil melakukan registrasi');
    }


    function auth(Request $request)
    {
        $email = $request->email;
        $pass = $request->password;
        $cek = Pengguna::where('email', $email)->first();

        if ($cek && Hash::check($pass, $cek->password)) {

            session([
                'login' => true,
                'id_user' => $cek->id,
                'nama' => $cek->nama,
                'level' => 'pengguna',
            ]);
            return redirect()->intended('/user/dashboard');
        } else {

            return redirect()->route('/')->with('error', 'Username atau password anda salah');
        }
    }

    function keluar(Request $request)
    {


        // Auth::guard('pengguna')->logout();

        // Hapus session
        $request->session()->forget(['login', 'nama', 'level']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

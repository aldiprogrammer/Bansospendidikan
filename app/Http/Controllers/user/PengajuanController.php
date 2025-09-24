<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Berkas;
use App\Models\KategoriBansos;
use App\Models\Orangtua;
use App\Models\PengajuanBansos;
use App\Models\Rekening;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    function index()
    {

        $data = [
            'title' => 'Pengajuan',
            'kt' => KategoriBansos::all(),
        ];

        $d1 = PengajuanBansos::with('kategori')->where('id_pengguna', session('id_user'))->first();

        return view('user.pengajuan', compact('data', 'd1'));
    }

    function create(Request $request)
    {
        $pg = new PengajuanBansos();
        $pg->id_pengguna = session('id_user');
        $pg->nama = $request->nama;
        $pg->nik = $request->nik;
        $pg->nisn = $request->nisn;
        $pg->jenis_kelamin = $request->jenis_kelamin;
        $pg->tempat_lahir = $request->tempat_lahir;
        $pg->tgl_lahir = $request->tgl_lahir;
        $pg->alamat = $request->alamat;
        $pg->nama_sekolah = $request->nama_sekolah;
        $pg->alamat_sekolah = $request->alamat_sekolah;
        $pg->id_kategori_bansos = $request->id_kategori_bansos;
        $pg->status = 0;
        $pg->save();
        return redirect()->route('user.pengajuan2')->with('success', 'Data siswa  berhasil diinput');
    }


    function pengajuan2()
    {
        $data = [
            'title' => 'Pengajuan',
        ];

        $d1 = PengajuanBansos::with('kategori')->where('id_pengguna', session('id_user'))->first();
        $d2 = Orangtua::where('id_pengajuan', $d1->id)->first();

        return view('user.pengajuan2', compact('data', 'd2'));
    }


    function create2(Request $request)
    {
        $pp = PengajuanBansos::where('id_pengguna', session('id_user'))->first();
        $ot = new Orangtua();
        $ot->id_pengajuan = $pp->id;
        $ot->nama_ayah = $request->nama_ayah;
        $ot->nama_ibu = $request->nama_ibu;
        $ot->pekerjaan_ayah = $request->pekerjaan_ayah;
        $ot->pekerjaan_ibu = $request->pekerjaan_ibu;
        $ot->penghasilan = $request->penghasilan;
        $ot->save();
        return redirect()->route('user.pengajuan3')->with('success', 'Data orangtua  berhasil input');
    }

    function pengajuan3()
    {
        $data = ['title' => 'Pengajuan-3'];
        $d1 = PengajuanBansos::with('kategori')->where('id_pengguna', session('id_user'))->first();
        $d3 = Berkas::where('id_pengajuan', $d1->id)->first();
        return view('user.pengajuan3', compact('data', 'd3'));
    }

    function create3(Request $request)
    {

        $request->validate([
            'kk' => 'image|mimes:jpg,jpeg,png',
            'ktp_ayah' => 'image|mimes:jpg,jpeg,png',
            'ktp_ibu' => 'image|mimes:jpg,jpeg,png',
            'gambar_rumah' => 'image|mimes:jpg,jpeg,png',
        ]);

        $kkPath = $request->file('kk')->store('uploads', 'public');
        $ktp1Path = $request->file('ktp_ayah')->store('uploads', 'public');
        $ktp2Path = $request->file('ktp_ibu')->store('uploads', 'public');
        $rumahPath = $request->file('foto_rumah')->store('uploads', 'public');

        $pp = PengajuanBansos::where('id_pengguna', session('id_user'))->first();
        $up = new Berkas();
        $up->id_pengajuan = $pp->id;
        $up->kk = $kkPath;
        $up->ktp_ayah = $ktp1Path;
        $up->ktp_ibu = $ktp2Path;
        $up->foto_rumah = $rumahPath;
        $up->save();

        return redirect()->route('user.status')->with('success', 'Data  berkas berhasil diinput');
    }

    function update1(Request $request, $id)
    {
        $pg = PengajuanBansos::find($id);
        $pg->id_pengguna = session('id_user');
        $pg->nama = $request->nama;
        $pg->nik = $request->nik;
        $pg->nisn = $request->nisn;
        $pg->jenis_kelamin = $request->jenis_kelamin;
        $pg->tempat_lahir = $request->tempat_lahir;
        $pg->tgl_lahir = $request->tgl_lahir;
        $pg->alamat = $request->alamat;
        $pg->nama_sekolah = $request->nama_sekolah;
        $pg->alamat_sekolah = $request->alamat_sekolah;
        $pg->id_kategori_bansos = $request->id_kategori_bansos;
        $pg->update();
        return redirect()->route('user.pengajuan')->with('success', 'Data berhasil diubah');
    }

    function update2(Request $request, $id)
    {

        $ot = Orangtua::find($id);
        // $ot->id_pengajuan = $pp->id;
        $ot->nama_ayah = $request->nama_ayah;
        $ot->nama_ibu = $request->nama_ibu;
        $ot->pekerjaan_ayah = $request->pekerjaan_ayah;
        $ot->pekerjaan_ibu = $request->pekerjaan_ibu;
        $ot->penghasilan = $request->penghasilan;
        $ot->update();
        return redirect()->route('user.pengajuan2')->with('success', 'Data berhasil diubah');
    }

    function update3(Request $request, $id)
    {
        $request->validate([
            'kk' => 'image|mimes:jpg,jpeg,png',
            'ktp_ayah' => 'image|mimes:jpg,jpeg,png',
            'ktp_ibu' => 'image|mimes:jpg,jpeg,png',
            'gambar_rumah' => 'image|mimes:jpg,jpeg,png',
        ]);

        $kkPath = $request->file('kk')->store('uploads', 'public');
        $ktp1Path = $request->file('ktp_ayah')->store('uploads', 'public');
        $ktp2Path = $request->file('ktp_ibu')->store('uploads', 'public');
        $rumahPath = $request->file('foto_rumah')->store('uploads', 'public');

        $pp = PengajuanBansos::where('id_pengguna', session('id_user'))->first();
        $up = Berkas::find($id);
        $up->id_pengajuan = $pp->id;
        $up->kk = $kkPath;
        $up->ktp_ayah = $ktp1Path;
        $up->ktp_ibu = $ktp2Path;
        $up->foto_rumah = $rumahPath;
        $up->update();

        return redirect()->route('user.pengajuan3')->with('success', 'Data berhasil diubah');
    }

    function status()
    {
        $data = [
            'title' => 'Status',
        ];

        $p = PengajuanBansos::where('id_pengguna', session('id_user'))->first();
        $rek = Rekening::where('id_pengajuan', $p->id)->first();
        // $p1 = Orangtua::where('id_pengajuan', $p->id)->first();
        // $p2 = Berkas::where('id_pengajuan', $p->id)->first();

        if ($p == true) {
            $pengajuan = true;
        } else {
            $pengajuan = false;
        }
        return view('user.status', compact('data', 'pengajuan', 'p', 'rek'));
    }

    function rekening(Request $request)
    {
        $p = PengajuanBansos::where('id_pengguna', session('id_user'))->first();
        $rk = new Rekening();
        $rk->id_pengajuan = $p->id;
        $rk->nama_bank = $request->nama_bank;
        $rk->nomor_rekening = $request->nomor_rekening;
        $rk->atas_nama = $request->atas_nama;
        $rk->save();
        return redirect()->route('user.status')->with('success', 'Data rekening berhasil ditambah');
    }
}

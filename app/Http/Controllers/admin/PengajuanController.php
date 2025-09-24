<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Berkas;
use App\Models\Orangtua;
use App\Models\PengajuanBansos;
use App\Models\Rekening;
use App\Models\verifikasi;
use App\Models\Verifikasi as ModelsVerifikasi;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{

    function index()
    {
        $data = [
            'title' => 'Pengajuan',
            'pp' => PengajuanBansos::with('kategori')->get(),
        ];
        return view('admin.pengajuan', compact('data'));
    }

    function detail($id)
    {

        $data  = [
            'title' => 'Detail Pengajuan',
            'pp' => PengajuanBansos::find($id),
            'ot' => Orangtua::where('id_pengajuan', $id)->first(),
            'berkas' => Berkas::where('id_pengajuan', $id)->first(),
            'rk' => Rekening::where('id_pengajuan', $id)->first(),
        ];

        return view('admin.detailpengajuan', compact('data'));
    }

    function setujui(Request $request)
    {
        $id = $request->id;
        $pp = PengajuanBansos::find($id);
        if ($pp->status == 0) {
            $status = 1;
            $pp->status = $status;
        } else {
            $status = 0;
            $pp->status = $status;
        }

        $pp->update();

        $vr = ModelsVerifikasi::where('id_pengajuan', $id)->first();
        if ($vr == false) {
            $add = new ModelsVerifikasi();
            $add->id_pengajuan = $id;
            $add->tanggal = date('Y-m-d');
            $add->status = $status;
            $add->save();
        } else {

            $vr->tanggal = date('Y-m-d');
            $vr->status = $status;
            $vr->update();
        }

        return redirect()->route('admin.pengajuan')->with('success', 'Data berhasil diupdate');
    }


    function hapus($id)
    {
        $pp = PengajuanBansos::find($id);
        $pp->delete();

        $ot = Orangtua::where('id_pengajuan', $id)->first();
        if ($ot == true) {
            $ot->delete();
        }


        $bk = Berkas::where('id_pengajuan', $id)->first();
        if ($bk == true) {
            $bk->delete();
        }


        $rk = Rekening::where('id_pengajuan', $id)->first();
        if ($rk == true) {
            $rk->delete();
        }

        return redirect()->route('admin.pengajuan')->with('success', 'Data berhasil dihapus');
    }
}

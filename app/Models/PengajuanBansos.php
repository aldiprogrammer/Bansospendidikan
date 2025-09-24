<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanBansos extends Model
{
    protected $fillable = ['id_pengguna', 'nama', 'nik', 'nisn', 'jenis_kelamin', 'tempat_lahir', 'tgl_lahir', 'alamat', 'nama_sekolah', 'alamat_sekolah', 'id_kategori_bansos'];


    public function kategori()
    {
        return $this->belongsTo(KategoriBansos::class, 'id_kategori_bansos');
    }
}

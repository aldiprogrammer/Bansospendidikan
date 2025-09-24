<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBansos extends Model
{
    protected $fillable = ['kategori', 'nominal'];

    public function pengajuan()
    {
        return $this->hasMany(PengajuanBansos::class, 'id_kategori_bansos');
    }
}

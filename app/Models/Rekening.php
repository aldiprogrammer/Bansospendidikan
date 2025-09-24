<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekening extends Model
{
    protected $fillable = ['id_pengajuan', 'nama_bank', 'nomor_rekening', 'atas_nama'];
}

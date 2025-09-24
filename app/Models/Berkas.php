<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berkas extends Model
{
    protected $fillable = ['id_pengajuan', 'ktp_ayah', 'ktp_ibu', 'kk', 'foto_rumah'];
}

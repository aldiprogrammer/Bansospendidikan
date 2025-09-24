<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    public function admin()
    {
        return $this->hasMany(Admin::class, 'id_level');
    }
}
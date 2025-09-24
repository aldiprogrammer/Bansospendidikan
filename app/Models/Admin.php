<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = ['username', 'id_level', 'password'];


    public function level()
    {
        return $this->belongsTo(Level::class, 'id_level');
    }
}
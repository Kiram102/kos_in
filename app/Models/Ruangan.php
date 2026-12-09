<?php

namespace App\Models;
use App\Models\Penghuni;
use App\Models\Fasilitas;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    public function penghuni(){
        return $this->hasMany(Penghuni::class);
    }

    public function fasilitas(){
        return $this->belongsToMany(Fasilitas::class,'fasilitas_ruangans')->withTimestamps();
    }
}

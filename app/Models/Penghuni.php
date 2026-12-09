<?php

namespace App\Models;
use App\Models\User;
use App\Models\Ruangan;

use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function ruangan(){
        return $this->belongsTo(Ruangan::class);
    }
}

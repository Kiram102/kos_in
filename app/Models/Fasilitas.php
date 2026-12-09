<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fasilitas extends Model
{
    public function user(){
        return $this->BelongsToMany(User::class,'fasilitas_ruangans')->withTimestamps();
    }

    public function ruangan(){
        return $this->belongsToMany(Ruangan::class,'fasilitas_ruangans')->withTimestamps();
    }
}

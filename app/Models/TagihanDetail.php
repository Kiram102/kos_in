<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TagihanDetail extends Model
{
        public function tagihan(){
        return $this->belongsTo(Tagihan::class);
    }

        public function ruangan(){
        return $this->belongsTo(Ruangan::class,'ruangan_id');
    }
}

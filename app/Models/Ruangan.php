<?php

namespace App\Models;
use App\Models\Fasilitas;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['gambar','nomor_ruangan','tier','user_id','harga','staus','ukuran_ruangan','lantar','start','end'])]
class Ruangan extends Model
{

    public function fasilitas(){
        return $this->belongsToMany(Fasilitas::class,'fasilitas_ruangans','ruangan_id','fasilitas_id')->withTimestamps();
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function tagihan_detail(){
        return $this->hasMany(TagihanDetail::class);
    }
}

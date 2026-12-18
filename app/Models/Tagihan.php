<?php

namespace App\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id','bill_number','gross_amount','status'])]
class Tagihan extends Model
{
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function tagihan_detail(){
        return $this->hasMany(TagihanDetail::class,'tagihan_id');
    }

        public function paymant(){
        return $this->hasMany(Paymant::class);
    }
}

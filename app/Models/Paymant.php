<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tagihan_id', 'ruangan_id', 'amount','status','payment_date','snap_token'])]
class Paymant extends Model
{
        public function tagihan(){
        return $this->belongsTo(Tagihan::class);
    }
}

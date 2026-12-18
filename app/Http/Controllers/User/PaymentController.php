<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Paymant;
use App\Models\Pendapatan;
use App\Models\Ruangan;
use App\Models\Tagihan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function handdleCallback(Request $request){
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        $notif = new \Midtrans\Notification();
        $transaction = $notif->transaction_status;
        $fraud = $notif->fraud_status;
        $orderId = $notif->order_id;

        $tagihan = Tagihan::where('bill_number',$orderId)->first();
        if (!$tagihan) {
            return response()->json([
                'error' => 'Order Not Found'
            ],404);
        }
        if ($transaction == 'capture') {
            
            if ($fraud == 'accept') {
            $this->updateTagihanStatus($tagihan,'paid',$notif);
            }
        }
        else if ($transaction == 'cancel') {
            $this->updateTagihanStatus($tagihan,'canceled',$notif);
        }
        else if ($transaction == 'deny') {
           $this->updateTagihanStatus($tagihan,'failed',$notif);
        } 
        else if($transaction == 'settlement'){
            $this->updateTagihanStatus($tagihan,'paid',$notif);
        }
}

    protected function updateTagihanStatus(Tagihan $tagihan, string $status, $notif){
        $ruangan = Ruangan::where('user_id','=',$tagihan->user_id);
        $tagihan->update(['status' => $status]);

        $sekarang = Carbon::now();
        $bulan_depan = Carbon::now();
        $bulan_depan->addMonth();
            
        $ruangan->start = $sekarang;
        $ruangan->end = $bulan_depan;

        $ruangan->update();

        Pendapatan::created([
            'type' => 'masuk',
            'total_uang' => $notif->gross_amount,
            'alasan' => 'Pembayaran Uang Sewa '. $tagihan->user->name
        ]);

        Paymant::updateOrCreate([
            'tagihan_id' => $tagihan->id
        ],[
            'amount' => $notif->gross_amount,
            'status' => $status,
            'payment_date' => in_array($status,['paid','settlement'])? now() : null 
        ]);
    }
}
<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Paymant;
use App\Models\Tagihan;
use App\Models\TagihanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\select;

class TagihanController extends Controller
{
    public function index(){
        $tagihan = DB::table('tagihans')
                    ->where('tagihans.user_id','=',Auth::user()->id)
                    ->get();
        // $snap_token = '';
        // if ($tagihan->status_pembayaran == 'pending') {

        //     \Midtrans\Config::$serverKey = 'SB-Mid-server-n.P.Y0GNJvDqktdl-vL9nVUh';
          
        //     \Midtrans\Config::$isProduction = false;
   
        //     \Midtrans\Config::$isSanitized = true;
         
        //     \Midtrans\Config::$is3ds = true;

        //     $transaction_details = array(
        //         'order_id' => $tagihan->id,
        //         'gross_amount' => $tagihan->total_bayar
        //     );

        //     $customer_details = array(
        //         'first_name' => $tagihan->user->name,
        //         'last_name' => '',
        //         'email' => $tagihan->user->email,
        //         'phone' => ''
        //     );

        //     $transaction = array(
        //         'transaction_details' => $transaction_details,
        //         'customer_details' => $customer_details
        //     );

        //     print($transaction);
        // }
        return view('user.tagihan.index',compact('tagihan'));
    }

    public function show(Tagihan $tagihan){
        $paymant = $tagihan->paymant->last();
        $snap_token = '';
        $client_key =  config('midtrans.server_key');
        if ($paymant == null || $paymant->status != 'paid') {

            \Midtrans\Config::$serverKey = config('midtrans.server_key');

          
            \Midtrans\Config::$isProduction = config('midtrans.is_production');
   
         
            \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

            $transaction_details = array(
                'order_id' => $tagihan->bill_number,
                'gross_amount' => $tagihan->gross_amount
            );

            $customer_details = array(
                'first_name' => $tagihan->user->name,
                'last_name' => '',
                'email' => $tagihan->user->email,
                'phone' => ''
            );

            $item_details = [];
            foreach($tagihan->tagihan_detail as $t){
                $item_details[] = [
                    'id' => $t->ruangan_id,
                    'price' => $t->harga,
                    'quantity' => '1',
                    'name' => $t->ruangan->nomor_ruangan
                ];
            }
            $transaction = array(
                'transaction_details' => $transaction_details,
                'customer_details' => $customer_details,
                'item_details' => $item_details,
                'enabled_payments' => [
                    'qris',
                    'gopay',
                    'shopeepay'
                ],
            );

            try {
                $snap_token = \Midtrans\Snap::getSnapToken($transaction);
                Paymant::updateOrCreate(
                    ['tagihan_id' => $tagihan->id],
                    [
                        'amount' => $tagihan->gross_amount,
                        'status' => 'pending',
                        'snap_token' => $snap_token
                    ]
                    );
            } catch (\Throwable $th) {
                echo $th->getMessage();
            }
     
           
        }
        return view('user.tagihan.tagihan_detail',compact('tagihan','snap_token','client_key'));
    }
}

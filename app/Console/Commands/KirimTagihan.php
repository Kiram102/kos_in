<?php

namespace App\Console\Commands;

use App\Models\Ruangan;
use App\Models\Tagihan;
use App\Models\TagihanDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Config;

#[Signature('app:kirim-tagihan')]
#[Description('Command description')]
class KirimTagihan extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $ruangan = Ruangan::all();
        
        $sekarang = Carbon::today()->toDateString();
        foreach($ruangan as $key => $ruangan){

            if ($ruangan->end == $sekarang) {     
                $tagihan = new Tagihan();
                $tagihan->user_id = $ruangan->user->id;
                
                $tagihan->bill_number = 'BILL-'.rand(1,10000).'-'. $ruangan->id;
                $tagihan->gross_amount = $ruangan->harga;
                $tagihan->status = 'pending';
                $tagihan->save();

                $tagihan_detail = new TagihanDetail();
                $tagihan_detail->tagihan_id = $tagihan->id;
                $tagihan_detail->ruangan_id = $ruangan->id;
                $tagihan_detail->harga = $ruangan->harga; 
                $tagihan_detail->save();


                $message = "NOTIFIKASI BAYARAN KONTRAKAN\n"
                . "--------------------------\n"
                . "Nama : {$tagihan->user->name}\n"
                . "Nomor WhatsApp: {$tagihan->user->telepon}\n"
                . "Ruangan : {$ruangan->nomor_ruangan}\n"
                . "Tagihan : Rp " . number_format($tagihan->gross_amount, 0, ',', '.') . "\n"
                . "Status : Belum Bayar\n"
                . "--------------------------\n";


               
                $response = Http::withHeaders([
                    'Authorization' => Config('services.fonnte.token'),
                ])->post('https://api.fonnte.com/send',[
                    'target' => $tagihan->user->telepon,
                    'message' => $message
                ]);



            }
            
        }
        
    }
}

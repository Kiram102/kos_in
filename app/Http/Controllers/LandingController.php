<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\FasilitasRuangan;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    public function index(){
       
        $data = [
           'jumbo' => Ruangan::take(2)->get(),
           'roomb' => Ruangan::with('fasilitas')->where('tier', '=', 'basic')->first(),
           'roomp' => Ruangan::with('fasilitas')->where('tier', '=', 'premium')->first(),
           'roomu' => Ruangan::with('fasilitas')->where('tier', '=', 'ultra')->first(),

        ];
        return view('welcome',compact('data'));
    }
}

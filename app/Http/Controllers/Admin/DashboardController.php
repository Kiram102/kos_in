<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class DashboardController extends Controller
{

    
    
    public function index(){

         $data = [
          
           'masukB' => Pendapatan::where('type','masuk')->whereMonth('created_at',now())->sum('total_uang'),
           'masukT' => Pendapatan::where('type','masuk')->whereYear('created_at',now())->sum('total_uang'),
         
           'keluarB' => Pendapatan::where('type','keluar')->whereMonth('created_at',now())->sum('total_uang'),
           'keluarT' => Pendapatan::where('type','keluar')->whereYear('created_at',now())->sum('total_uang'),
        ];
        return view('admin.index', compact('data'));
    }
}

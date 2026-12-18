<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use Illuminate\Http\Request;

class PendapatanController extends Controller
{
    public function index(){
        $pendapatan = Pendapatan::all();
        return view('admin.pendapatan.index',compact('pendapatan'));
    }

    public function create(){
        return view('admin.pendapatan.create');
    }

    public function store(Request $request){
        $request->validate([
            'alasan' => 'required',
            'type' => 'required',
            'total_uang' => 'numeric|required|min:500'
        ]);

        $pendapatan = new Pendapatan();
        $pendapatan->alasan = $request->alasan;
        $pendapatan->type = $request->type;
        $pendapatan->total_uang = $request->total_uang;
        $pendapatan->save();

        return redirect()->route('pendapatan')->with('success','Catatan Keuangan Berhasil Ditambahkan');
    }

    public function edit($id){
        $pendapatan = Pendapatan::find($id);
        return view('admin.pendapatan.edit', compact('pendapatan'));
    }

    public function update(Request $request,$id){
        $pendapatan = Pendapatan::find($id);
                $request->validate([
            'alasan' => 'required',
            'type' => 'required',
            'total_uang' => 'numeric|required|min:500'
        ]);

        $pendapatan->alasan = $request->alasan;
        $pendapatan->type = $request->type;
        $pendapatan->total_uang = $request->total_uang;
        $pendapatan->update();

        return redirect()->route('pendapatan')->with('success','Catatan Keuangan Berhasil Diubah');
    }

    public function destroy($id){
        $pendapatan = Pendapatan::find($id);
        $pendapatan->delete();
        return back()->with('success','Catatan Keuangan Berhasil Dihapus');
    }

    public function allpdf(){
        $pendapatan = Pendapatan::all();
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML(view('admin.pendapatan.pdf',compact('pendapatan'))->render());
        return $mpdf->Output('pendapatan.pdf', 'D');
    }
}

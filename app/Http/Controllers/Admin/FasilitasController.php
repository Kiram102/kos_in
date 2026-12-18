<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FasilitasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fasilitas = DB::table('fasilitas')->paginate(10);
        return view('admin.fasilitas.index', compact('fasilitas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ruangan = DB::table('ruangans')->get();
        return view('admin.fasilitas.create', compact('ruangan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required',
            'nama_fasilitas' => 'required'
        ]);

        $img = '';
        if ($request->hasFile('gambar')) {
            $img = $request->file('gambar')->store('fasilitas','public');
        }

        $fasilitas = new Fasilitas();
        
      
        $ruangan = $request->ruangan;

        

        $fasilitas->nama_fasilitas = $request->nama_fasilitas;

        $fasilitas->icon = $img;

        $fasilitas->save();

        $fasilitas_id = Fasilitas::find($fasilitas->id);
        $fasilitas_id->ruangan()->attach($ruangan);

        return redirect()->route('fasilitas')->with('success','Fasilitas Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $fasilitas = Fasilitas::with('ruangan')->findOrFail($id);
        return view('admin.fasilitas.show',compact('fasilitas'));
    }

    public function detach( string $fasilitasid, string $ruanganid){
        $fasilitas = Fasilitas::findOrFail($fasilitasid);
        $fasilitas->ruangan()->detach($ruanganid);
        return back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $fasilitas = Fasilitas::find($id);
        $ruangan = DB::table('ruangans')->get();
        return view('admin.fasilitas.edit',compact('fasilitas', 'ruangan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $fasilitas = Fasilitas::find($id);
        $request->validate([
            'gambar' => 'required',
            'nama_fasilitas' => 'required'
        ]);

        $img = $fasilitas->icon;
        if ($request->hasFile('gambar')) {
            if ($fasilitas->icon) {
                Storage::disk('public')->delete($fasilitas->icon);
            }
            $img = $request->file('gambar')->store('fasilitas','public');
        }

     
        
      
        $ruangan = $request->ruangan;

        $fasilitas->ruangan()->sync($ruangan);

        $fasilitas->nama_fasilitas = $request->nama_fasilitas;

        $fasilitas->icon = $img;

        $fasilitas->update();



        return redirect()->route('fasilitas')->with('success','Fasilitas Berhasil Diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $fasilitas = Fasilitas::find($id);
        if ($fasilitas->icon) {
            Storage::disk('public')->delete($fasilitas->icon);
        }
        $fasilitas->ruangan()->detach();
        $fasilitas->delete();

        return back()->with('success','Fasilitas Berhasil Dihapus');
    }
}

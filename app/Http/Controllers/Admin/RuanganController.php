<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use App\Models\User;
use Carbon\Carbon;
use DateInterval;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RuanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ruangan = DB::table('ruangans')->paginate(10);
        return view('admin.ruangan.index', compact('ruangan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = DB::table('users')->where('role','=','penghuni')->get();
        return view('admin.ruangan.create',compact('user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tier' => 'required',
            'harga' => 'numeric|required',
            'status' => 'required',
            'lantai' => 'required|string',
            'ukuran_ruangan' => 'required|string',
            'nomor_ruangan' => 'required',
            'gambar' => 'required',
            'penghuni' => 'nullable|unique:ruangans,user_id|exists:users,id'
        ]);



        $img = '';
        if ($request->hasFile('gambar')) {
            $img = $request->file('gambar')->store('ruangan','public');
        }

        $ruangan = new Ruangan();
        $ruangan->tier = $request->tier;
        $ruangan->harga = $request->harga;
        $ruangan->status = $request->status;
        $ruangan->lantai = $request->lantai;
        $ruangan->nomor_ruangan = $request->nomor_ruangan;
        $ruangan->ukuran_ruangan = $request->ukuran_ruangan;
        $ruangan->gambar = $img;
        if (!empty($request->penghuni)) {
            $ruangan->user_id = $request->penghuni;
            $sekarang = Carbon::now();
            $bulan_depan = Carbon::now();
            $bulan_depan->addMonth();
            
            $ruangan->start = $sekarang;
            $ruangan->end = $bulan_depan;
        }
        $ruangan->save();






        return redirect()->route('ruangan')->with('success','Ruangan Berhasil Ditambahkan');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $ruangan = Ruangan::find($id);
        $user = DB::table('users')->where('role','=','penghuni')->get();
        return view('admin.ruangan.edit', compact('ruangan','user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $ruangan = Ruangan::find($id);

        $request->validate([
            'tier' => 'required',
            'harga' => 'numeric|required',
            'status' => 'required',
            'lantai' => 'required|string',
            'ukuran_ruangan' => 'required|string',
            'nomor_ruangan' => 'required',
            'gambar' => 'nullable',
            'penghuni' => 'nullable|exists:users,id|unique:ruangans,user_id,' . $id,
        ]);

        $img = $ruangan->gambar;
        if ($request->hasFile('gambar')) {
            if ($ruangan->gambar) {
                Storage::disk('public')->delete($ruangan->gambar);
            }

            $img = $request->file('gambar')->store('ruangan','public');
        }

        $ruangan->tier = $request->tier;
        $ruangan->harga = $request->harga;
        $ruangan->status = $request->status;
        $ruangan->lantai = $request->lantai;
        $ruangan->nomor_ruangan = $request->nomor_ruangan;
        $ruangan->ukuran_ruangan = $request->ukuran_ruangan;
        $ruangan->gambar = $img;
        if (!empty($request->penghuni)) {
            $ruangan->user_id = $request->penghuni;
            $sekarang = $request->start;
            $bulan_depan = Carbon::createFromDate($sekarang);
            $bulan_depan->addMonth();
            
            $ruangan->start = $sekarang;
            $ruangan->end = $bulan_depan;
        }
        $ruangan->update();

        return redirect()->route('ruangan')->with('success','Ruangan Berhasil Diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ruangan = Ruangan::find($id);
        
        if ($ruangan->gambar) {
            Storage::disk('public')->delete($ruangan->gambar);
        }

        $ruangan->delete();
        return back()->with('success','Ruangan Berhasil Dihapus');
    }
}

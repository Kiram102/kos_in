<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $user = DB::table('users')->where('role', '=', 'penghuni')->paginate(10);
        return view('admin.user.index', compact('user'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'nama' => 'required',
            'password' => 'required',
            'telepon' => 'required|numeric'
        ]);

        $password = $request->password;

        $user = new User();
        $user->name = $request->nama;
        $user->email = $request->email;
        $user->telepon = $request->telepon;
        $user->password = bcrypt($password);
        $user->save();

        return redirect()->route('user')->with('success', 'User Berhasil Dibuat');
    }

    public function destroy($id)
    {
        $user = User::find($id);
        $user->delete();
        return back()->with('success', 'Data Berhasil Dihapus');
    }

    public function edit($id){
        $user = User::find($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request,$id){

    $user = User::find($id);
        $request->validate([
            'email' => 'required|email',
            'nama' => 'required',
            'password' => 'required',
            'telepon' => 'required|numeric'
        ]);

        $password = $request->password;
        $user->name = $request->nama;
        $user->email = $request->email;
        $user->telepon = $request->telepon;
        $user->password = bcrypt($password);
        $user->update();

        return redirect()->route('user')->with('success', 'User Berhasil Diubah');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\ModelPenyewa;

class ControllerAuthPenyewa extends Controller
{
    public function login(Request $request)
    {
        $penyewa = ModelPenyewa::where('username', $request->username)->first();

        if ($penyewa && Hash::check($request->password, $penyewa->password)) {

            Session::put('login', true);
            Session::put('id', $penyewa->id);
            Session::put('nama', $penyewa->nama);
            Session::put('role', 'penyewa');

            return redirect('/dashboard-penyewa');
        }

        return back()->with('error', 'Login gagal');
    }

    public function register(Request $request)
    {
        ModelPenyewa::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'nohp' => $request->nohp,
            'alamat' => $request->alamat,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login-penyewa')->with('success', 'Registrasi berhasil');
    }
}
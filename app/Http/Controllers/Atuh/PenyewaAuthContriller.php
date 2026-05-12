<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class PenyewaAuthController extends Controller
{
    public function login(Request $request)
    {
        // 🔥 Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // 🔥 Ambil user
        $user = User::where('username', $request->username)->first();

        // 🔥 Cek login
        if ($user && Hash::check($request->password, $user->password)) {

            Session::put('login', true);
            Session::put('id', $user->id);
            Session::put('nama', $user->nama);
            Session::put('role', $user->role);

            // 🔥 Redirect sesuai role
            if ($user->role == 'admin') {
                return redirect('/dashboard-admin');
            } else {
                return redirect('/dashboard-penyewa');
            }
        }

        // 🔥 Jika gagal
        return back()->with('error', 'Username atau password salah');
    }
}
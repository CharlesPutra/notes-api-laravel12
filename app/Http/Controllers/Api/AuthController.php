<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        //bikin token
        $token = $user->createToken('token')->plainTextToken;
        //menampilkan user serta tokennya
        return response()->json(['user' => $user, 'token' => $token], 201);
    }

    public function login(Request $request)
    {
        //mencari request email
        $user = User::where('email', $request->email)->first(); //ambil satu data pertama yang cocok. Kalau tidak ada, hasilnya null.
        // filtering atau validasi password ketika user atau password tidak ada data 
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['massage' => 'Invalid credentials'], 401);
        }
        //bikin token 
        $token = $user->createToken('token')->plainTextToken;
        //menapilkan response
        return response()->json(['user' => $user, 'token' => $token]);
    }

    public function logout(Request $request) {
        //hapus token
        $request->user()->tokens()->delete();
        //response
        return response()->json(['massage' => 'telah logout']);
    }
}

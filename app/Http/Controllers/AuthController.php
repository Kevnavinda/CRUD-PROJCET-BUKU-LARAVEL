<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    //
    public function showLogin(){
        return view('auth.login');
    }
    public function showRegistrasi(){
        return view('auth.registrasi');
    }
    public function login(Request $request){
        $credetials = $request->validate([
            'email'=> 'required|email',
            'password'=> 'required|min:8'
        ]);

        if(Auth::attempt($credetials)){
            $request->session()->regenerate();
            return redirect()->route('barang.index');
        }
        throw ValidationException::withMessages([
            'email'=>'Email atau Password salah'
        ]);
    }
    public function registrasi(Request $request){
        $validated = $request->validate([
            'email'=> 'required|email|unique:users',
            'name'=> 'required|max:255|string',
            'password'=> 'required|min:8|confirmed'
        ]);

        $user = User::create($validated);

        Auth::login($user);
        return redirect()->route('barang.index');
    }
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.login');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class BukuController extends Controller
{
    public function login(){
        return view('login');
    }
    public function register(){
        return view('register');
    }
    public function index(){
        $data = Buku::all();
        return view('index', compact('data'));
    }

    public function tabel(){
        $data = Buku::all();
        return view('tabel', compact('data'));
    }

    public function simpanBuku(Request $request){

        $buku = $request->validate([
            'idBuku' => 'required|unique:buku,idBuku',
            'NamaBuku' => 'required',
            'NamaPengarang' => 'required',
            'qty' => 'required|integer',
            'Kategori' => 'required',
            'Cover' => 'image|mimes:jpeg,png,jpg,gif,svg'
            ]);

        $path = $request->file('Cover')->store('covers', 'public');

        $buku['Cover'] = $path;
        // dd($buku);
        Buku::create($buku);
        return redirect('/');
    }

    public function edit($id){
        $buku = Buku::find($id);
        return view('edit', compact('buku'));
    }

    public function updateBuku(Request $request, $id){
        $buku = $request->validate([
            'NamaBuku' => 'required',
            'NamaPengarang' => 'required',
            'qty' => 'required|integer',
            'Kategori' => 'required'
        ]);
        Buku::where('idBuku', $id)->update($buku);
        return redirect('/');
    }

    public function deleteBuku($id){
        Buku::destroy($id);
        return redirect('/');
    }

    public function searchBuku(Request $request){
        $search = $request->input('search');
        $data = Buku::where('idBuku', 'like', '%' . $search . '%')
                    ->orWhere('NamaBuku', 'like', '%' . $search . '%')
                    ->get();

        return view('tabel', compact('data'));
    }

    public function simpanDaftar(Request $request)
    {
        $validatedData = $request->validate([
            'username' => 'required|unique:users,username|min:4',
            'password' => 'required|min:8',
            'email' => 'required|email|unique:users,email',
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);

        User::create($validatedData);
        return redirect('/login')->with('success', 'Registrasi Berhasil! Silakan login.');
    }

    public function simpanLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success', 'Login Berhasil!');
        }

    return back()->with('error', 'Username atau password salah!')->withInput();

    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}

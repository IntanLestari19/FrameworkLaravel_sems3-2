<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function index()
    {
        return view('login-form-admin');
    }
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required|min:3',
        ]);

        $username = $request->username;
        $password = $request->password;

        // login admin
        if ($username === 'intan lestari' && $password === 'admin123') {
            // Simpan username ke session
            session(['username' => $username]);

            // redirect ke dashboard admin
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function showRegisterForm()
    {
        return view('register-admin');
    }

    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama'             => ['required', 'regex:/^[^\d]+$/'], // tidak boleh ada angka
            'alamat'           => 'required|max:300',
            'tanggal_lahir'    => 'required|date',
            'username'         => 'required|min:4',
            'password'         => [
                'required',
                'min:6',
                'regex:/[A-Z]/', // Harus ada huruf kapital
                'regex:/[0-9]/', // Harus ada angka
            ],
            'confirm_password' => 'required',
        ]);

        // Cek password dan confirm password
        if ($request->password !== $request->confirm_password) {
            return back()->withInput()->with('error', 'Confirm Password tidak sesuai');
        }

        // Redirect ke halaman login dengan flash message sukses
        return redirect()->route('login.form')->with('success', 'Registrasi berhasil! Silahkan Login');
    }

    public function logout()
    {
        session()->flush(); // hapus semua session
        return redirect()->route('login.form');
    }

}

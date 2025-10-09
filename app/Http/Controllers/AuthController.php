<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function index()
    {
        return view('login-form');
    }
    public function login(Request $request)
    {
        // cek isset sesuai soal
        if (!isset($request->username) || !isset($request->password)) {
            return back()->with('error', 'Username dan Password harus diisi!');
        }
        // Validasi isi (boleh pakai validate Laravel juga)
        $validated = $request->validate([
            'username' => 'required',
            'password' => ['required', 'min:3', 'regex:/[A-Z]/'],
        ]);
        $username = $validated['username'];
        $password = $validated['password'];

        // ✅ Masukkan NIM kamu di sini
        $nim = 'I2455301223';

        // --- LOGIKA LOGIN ---
        if ($username == $nim && $password == $nim) {
            // kalau username dan password sesuai NIM
            return back()->with('success', 'Login berhasil!');
        } else {
            return back()->with('error', 'Username atau password salah!');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
